<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * The one list of pages and languages behind every menu, in both templates.
 * Group names are in Language/{locale}/Home.php under system.groups.
 */
class SiteMenu extends BaseConfig
{
    /** Page => language key of its name */
    public array $pages = [
        'portfolio'      => 'Home.sections.portfolio.title',
        'certifications' => 'Certifications.title',
        'business-card'  => 'BusinessCard.title',
        'calendar'       => 'Home.calendar',
        'personal-life'  => 'Home.system.pages.personal-life',
        'bucket-list'    => 'Home.system.pages.bucket-list',
        'blog'           => 'Home.system.pages.blog',
        'game'           => 'Home.game',
    ];

    /** Footer columns */
    public array $groups = [
        'work'    => ['portfolio', 'certifications'],
        'contact' => ['business-card', 'calendar'],
        'life'    => ['personal-life', 'bucket-list', 'blog', 'game'],
    ];

    /** Top bar, in order. A group name links to the first page of that group. */
    public array $topBar = ['portfolio', 'certifications', 'personal-life', 'blog', 'contact'];

    /** Locale => [name, note] */
    public array $languages = [
        'en'      => ['English', ''],
        'th'      => ['ภาษาไทย', ''],
        'zh-TW'   => ['國語', 'AI 翻譯'],
        'ja'      => ['日本語', 'AI 翻訳'],
        'en-Shaw' => ['𐑖𐑱𐑝𐑾𐑯', ''],
    ];
}
