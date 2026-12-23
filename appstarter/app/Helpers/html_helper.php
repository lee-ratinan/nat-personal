<?php
/**
 * Convert a date to its Japanese era year, e.g. 令和元年
 * With only a year, the era at the end of that year is used (2019 = 令和元年).
 * @param int $year
 * @param int $month
 * @param int $day
 * @return string empty before the Showa era
 */
function japanese_year_converter (int $year, int $month = 12, int $day = 31): string
{
    $eras = ['令和' => '2019-05-01', '平成' => '1989-01-08', '昭和' => '1926-12-25'];
    $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
    foreach ($eras as $era => $start) {
        if ($date >= $start) {
            $era_year = $year - (int) $start + 1;
            return $era . (1 == $era_year ? '元' : $era_year) . '年';
        }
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
 * @param string[] $dates array of dates in YYYY-MM-DD, or YYYY-MM-00 / YYYY-00-00 when the day / month is not known
 * @param string $locale accept all acceptable locales in this system
 * @param string $separator ', ' for a list or ' - ' for a range; a range within one year shows the year once
 * @return string
 */
function format_date (array $dates, string $locale, string $separator = ', '): string
{
    $months     = [
        'en'      => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        'en-Shaw' => ['𐑡𐑨𐑯', '𐑓𐑧𐑚', '𐑥𐑸𐑗', '𐑱𐑐𐑮', '𐑥𐑱', '𐑡𐑵𐑯', '𐑡𐑩𐑤', '𐑷𐑜𐑩', '𐑕𐑧𐑐', '𐑪𐑒𐑑', '𐑯𐑴𐑝', '𐑛𐑦𐑕'],
        'th'      => ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.']
    ];
    $year_first = in_array($locale, ['zh-TW', 'ja']);
    $years      = [];
    $days       = []; // month and day
    foreach ($dates as $date) {
        [$year, $month, $day] = array_map('intval', explode('-', $date)) + [0, 0, 0];
        if (0 == $month) {
            $years[] = calculate_years([$year], $locale);
            $days[]  = '';
            continue;
        }
        $years[] = match ($locale) {
            'ja'    => japanese_year_converter($year, $month, $day ?: 31) ?: $year . '年',
            'zh-TW' => ($year - 1911) . '年',
            'th'    => ' ' . ($year + 543),
            'en'    => ($day ? ', ' : ' ') . $year,
            default => ' ' . $year,
        };
        if ($year_first) {
            $days[] = $month . '月' . ($day ? $day . '日' : '');
        } else {
            $name   = $months[$locale][$month - 1];
            $days[] = $day ? ('en' == $locale ? "$name $day" : "$day $name") : $name;
        }
    }
    // 令和8年8月2日〜8月5日, Aug 2 - Aug 5, 2026
    if (' - ' == $separator && 2 == count($dates) && $years[0] === $years[1] && !in_array('', $days)) {
        $years[$year_first ? 1 : 0] = '';
    }
    if ($year_first) {
        $separator = [', ' => '、', ' - ' => '〜'][$separator] ?? $separator;
    }
    return implode($separator, array_map(fn($y, $d) => $year_first ? $y . $d : $d . $y, $years, $days));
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

if (!function_exists('get_name_for_header')) {
    function get_name_for_header(string $locale): string
    {
        switch ($locale) {
            case 'ja':
                return '<span style="color:#cc4444">力川</span>栄欽';
            case 'zh-TW':
                return '<span style="color:#008800">李</span>榮欽';
            case 'th':
                return 'รตินันท์<span style="color:#ff8800">ลี</span>';
            case 'en-Shaw':
                return '·𐑮𐑳𐑑𐑦𐑯𐑳𐑯<span style="color:#4444ee">𐑤𐑰</span>';
            default:
                return 'RATINAN<span style="color:#00cc00">LEE</span>';
        }
    }
}

if (!function_exists('get_season')) {
    /**
     * Northern Hemisphere season, used as the suffix of seasonal images
     * @param int|null $month 1-12, default to the current month
     * @return string winter (Dec-Feb), spring (Mar-May), summer (Jun-Aug) or fall (Sep-Nov)
     */
    function get_season(?int $month = null): string
    {
        $month ??= (int) date('n');
        return ['winter', 'spring', 'summer', 'fall'][intdiv($month % 12, 3)];
    }
}

if (!function_exists('get_emoji_of_the_month')) {
    /**
     * @return string
     */
    function get_emoji_of_the_month(): string
    {
        $array = [
            '❄️', // Jan
            '💖', // Feb
            '🍀', // Mar
            '🌸', // Apr
            '☀️', // May
            '🏖️', // Jun
            '🪄', // Jul
            '🌻️', // Aug
            '🍂', // Sep
            '🎃', // Oct
            '🎂', // Nov
            '🎄'  // Dec
        ];
        $month = date('n') - 1;
        return $array[$month] ?? '👋🏻';
    }
}