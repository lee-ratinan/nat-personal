<?php
/**
 * Convert year to Japanese Era
 * @param int $year
 * @return string
 */
function japanese_year_converter (int $year): string
{
    // 1. Reiwa Era (May 1, 2019 - Present)
    if ($year >= 2019) {
        $eraYear = $year - 2018;
        $eraYear = ($eraYear == 1 ? "元" : $eraYear);
        return "令和{$eraYear}年";
    }
    // 2. Heisei Era (Jan 8, 1989 - Apr 30, 2019)
    if ($year >= 1989) {
        $eraYear = $year - 1988;
        $eraYear = ($eraYear == 1 ? "元" : $eraYear);
        return "平成{$eraYear}年";
    }
    if ($year >= 1926) {
        $eraYear = $year - 1925;
        $eraYear = ($eraYear == 1 ? "元" : $eraYear);
        return "昭和{$eraYear}年";
    }
    return '';
}

/**
 * Format years
 * @param int[] $input_years array of int, use 0 for 'present'
 * @param string $locale accept all acceptable locales in this system
 * @param string $separator mainly accept ', ' and ' - ', the rest will not get fixed by the locale
 * @return string
 */
function calculate_years (array $input_years, string $locale, string $separator = ', '): string
{
    $adjustment = 0;
    $format     = "X";
    $now        = 'Present';
    // most settings
    if ('th' == $locale) {
        $adjustment = 543;
        $format     = "ปี X";
        $now        = 'ปัจจุบัน';
    } else if ('zh-TW' == $locale) {
        $adjustment = -1911;
        $format     = "X年";
        $now        = '現在';
    } else if ('ja' == $locale) {
        $now        = '現在';
    } else if ('en-Shaw' == $locale) {
        $now        = '𐑐𐑮𐑧𐑟𐑩𐑯𐑑';
    }
    // fix separators
    if (', ' == $separator && in_array($locale, ['zh-TW', 'ja'])) {
        $separator = '、';
    } else if (' - ' == $separator && in_array($locale, ['zh-TW', 'ja'])) {
        $separator = '〜';
    }
    $output_years = [];
    foreach ($input_years as $year) {
        if (0 == $year) {
            $output_years[] = $now;
        } else {
            if ('ja' == $locale) {
                $output_years[] = japanese_year_converter($year);
            } else {
                $year           = $year + $adjustment;
                $output_years[] = str_replace('X', $year, $format);
            }
        }
    }
    // collapse a pair of real years: 令和1〜3年, 101〜103年, ปี 2555 - 2557
    if (2 == count($output_years) && !in_array(0, $input_years)) {
        [$first, $second] = $output_years;
        if ('ja' == $locale && '' !== $first && mb_substr($first, 0, 2) == mb_substr($second, 0, 2)) {
            return mb_substr($first, 0, -1) . $separator . mb_substr($second, 2); // every era name is 2 chars
        }
        if ('zh-TW' == $locale) {
            return mb_substr($first, 0, -1) . $separator . $second;
        }
        if ('th' == $locale) {
            return $first . $separator . str_replace('ปี ', '', $second);
        }
    }
    return implode($separator, $output_years);
}

/**
 * Format dates
 * @param string[] $dates array of dates in YYYY-MM-DD or YYYY-MM-00 format
 * @param string $locale accept all acceptable locales in this system
 * @param string $separator mainly accept ', ' and ' - ', the rest will not get fixed by the locale
 * @return string
 */
function format_date (array $dates, string $locale, string $separator = ', '): string
{
    $months = [
        'en'      => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        'en-Shaw' => ['𐑡𐑨𐑯', '𐑓𐑧𐑚', '𐑥𐑸𐑗', '𐑱𐑐𐑮', '𐑥𐑱', '𐑡𐑵𐑯', '𐑡𐑩𐑤', '𐑷𐑜𐑩', '𐑕𐑧𐑐', '𐑪𐑒𐑑', '𐑯𐑴𐑝', '𐑛𐑦𐑕'],
        'th'      => ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.']
    ];
    $year_adj = [
        'en'      => 0,
        'ja'      => 0,
        'th'      => 543,
        'zh-TW'   => -1911,
        'en-Shaw' => 0
    ];
    $formats = [
        'en'      => 'MMMM d, YYYY',
        'en-Shaw' => 'd MMMM YYYY',
        'th'      => 'd MMMM YYYY',
        'zh-TW'   => 'YYYY年m月d日',
        'ja'      => 'YYYY年m月d日',
    ];
    $ym_formats = [
        'en'      => 'MMMM YYYY',
        'en-Shaw' => 'MMMM YYYY',
        'th'      => 'MMMM YYYY',
        'zh-TW'   => 'YYYY年m月',
        'ja'      => 'YYYY年m月',
    ];
    // fix separators
    if (', ' == $separator && in_array($locale, ['zh-TW', 'ja'])) {
        $separator = '、';
    } else if (' - ' == $separator && 'ja' == $locale) {
        $separator = '〜';
    }
    $outputs = [];
    foreach ($dates as $date) {
        $explode = explode('-', $date);
        $yyyy    = intval($explode[0]) + $year_adj[$locale];
        $mm      = intval($explode[1]);
        if (0 == $mm) {
            $outputs[] = calculate_years([$yyyy], $locale);
            continue;
        }
        $mm_ind  = $mm-1;
        $dd      = intval($explode[2]);
        if (0 == $dd) {
            $dd  = ''; // allow the situation when date is not set
        }
        if (in_array($locale, ['zh-TW', 'ja'])) {
            if (0 < $dd) {
                $dt = str_replace('YYYY', $yyyy, $formats[$locale]);
                $dt = str_replace('m', $mm, $dt);
                $outputs[] = str_replace('d', $dd, $dt);
            } else {
                $dt = str_replace('YYYY', $yyyy, $ym_formats[$locale]);
                $outputs[] = str_replace('m', $mm, $dt);
            }
        } else {
            if (0 < $dd) {
                $dt = str_replace('YYYY', $yyyy, $formats[$locale]);
                $dt = str_replace('MMMM', $months[$locale][$mm_ind], $dt);
                $outputs[] = str_replace('d', $dd, $dt);
            } else {
                $dt = str_replace('YYYY', $yyyy, $ym_formats[$locale]);
                $outputs[] = str_replace('MMMM', $months[$locale][$mm_ind], $dt);
            }
        }
    }
    return implode($separator, $outputs);
}

/**
 * Get comma by locale
 * @param string $locale
 * @return string
 */
function get_comma (string $locale): string
{
    if (in_array($locale, ['zh-TW', 'ja'])) {
        return '、';
    }
    return ', ';
}

/**
 * @param float $amount
 * @param string $currency
 * @return string
 */
function format_money (float $amount, string $currency): string
{
    $decimals            = 2;
    $thousands_separator = ',';
    $decimal_point       = '.';
    if (in_array($currency, ['JPY', 'IDR', 'KRW'])) {
        $decimals = 0;
    }
    if ('IDR' == $currency) {
        $thousands_separator = '.';
        $decimal_point       = ',';
    }
    $str_amount = number_format($amount, $decimals, $decimal_point, $thousands_separator);
    $formats    = [
        'AUD' => 'A$ ###',
        'IDR' => 'Rp ###',
        'JPY' => '###円',
        'MYR' => '<small>RM</small> ###',
        'PHP' => '₱ ###',
        'SGD' => 'S$ ###',
        'THB' => '฿ ###',
        'TWD' => 'NT$ ###',
        'USD' => 'US$ ###',
        'VND' => '###₫',
    ];
    return str_replace('###', $str_amount, $formats[$currency]);
}

/**
 * All certifications from Config/Certifications.php, with titles and institution names in the current locale
 * @param string|null $page only those featured on this page: 'home', 'card' or 'portfolio'
 * @return array[] keyed by certification ID
 */
function certification_rows(?string $page = null): array
{
    $config = config('Certifications');
    $rows   = [];
    foreach ($config->items as $id => $item) {
        if (null !== $page && !in_array($page, $item['on'] ?? [])) {
            continue;
        }
        $institution = $config->institutions[$item['institution']];
        $name        = lang('Certifications.institutions.' . $item['institution']);
        if (($institution['institution_native_name'] ?? '') === $name) {
            unset($institution['institution_native_name']); // the locale already uses the native name
        }
        $rows[$id] = $item + $institution + [
            'certification_title' => lang('Certifications.titles.' . $id),
            'institution_name'    => $name,
            'institution_code'    => lang('Certifications.institution-codes.' . $item['institution']),
        ];
    }
    return $rows;
}

/**
 * A link to one page or group in Config/SiteMenu.php
 * @param string $item page, or a group name (links to its first page)
 * @param string $locale
 * @param string $slug the page being viewed
 * @return string the <a> tag
 */
function menu_link(string $item, string $locale, string $slug): string
{
    $menu    = config('SiteMenu');
    $group   = $menu->groups[$item] ?? null;
    $page    = $group[0] ?? $item;
    $label   = lang($group ? 'Home.system.groups.' . $item : $menu->pages[$item]);
    $url     = base_url('game' === $page ? 'game' : $locale . '/' . $page); // the game has no locale
    $current = '';
    if ($slug === $page) {
        $current = ' aria-current="page"';
    } elseif (in_array($slug, $group ?? []) || 'blog-post' === $slug && 'blog' === $page) {
        $current = ' aria-current="true"'; // inside this section, but not this page
    }
    return '<a href="' . $url . '"' . $current . '>' . $label . '</a>';
}
