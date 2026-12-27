<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Where the places are, for the globes on the bucket list and personal life pages.
 * The keys are the ones under 'locations' in Language/{locale}/PersonalLife.php; add a new place to both.
 */
class Places extends BaseConfig
{
    /** Key => [latitude, longitude] of the city center, or null for something too big for a dot: it stays off the map */
    public array $coordinates = [
        // THAILAND
        'bangkok'          => [13.7563, 100.5018],
        'cha-am'           => [12.7990, 99.9680],
        'hua-hin'          => [12.5684, 99.9577],
        'kanchanaburi'     => [14.0228, 99.5328],
        'krabi'            => [8.0863, 98.9063],
        'pattaya'          => [12.9236, 100.8825],
        'phang-nga'        => [8.4509, 98.5255],
        'phuket'           => [7.8804, 98.3923],
        // MALAYSIA
        'bandar-utama'     => [3.1503, 101.6154],
        'desaru'           => [1.5443, 104.2620],
        'george-town'      => [5.4141, 100.3288],
        'ipoh'             => [4.5975, 101.0901],
        'johor-bahru'      => [1.4927, 103.7414],
        'kuala-lumpur'     => [3.1390, 101.6869],
        'langkawi'         => [6.3500, 99.8000],
        // INDONESIA
        'bali'             => [-8.6500, 115.2167],
        'batam'            => [1.1301, 104.0529],
        'bintang'          => [1.1368, 104.4250],
        'jakarta'          => [-6.2088, 106.8456],
        'karawaci'         => [-6.2270, 106.6090],
        // TAIWAN
        'beitou'           => [25.1321, 121.4987],
        'chiayi'           => [23.4801, 120.4491],
        'hualien'          => [23.9911, 121.6112],
        'jiufen'           => [25.1099, 121.8452],
        'kaohsiung'        => [22.6273, 120.3014],
        'taichung'         => [24.1477, 120.6736],
        'tainan'           => [22.9997, 120.2270],
        'taipei'           => [25.0330, 121.5654],
        'taoyuan'          => [24.9936, 121.3010],
        'tamsui'           => [25.1696, 121.4409],
        'wulai'            => [24.8656, 121.5506],
        'yangmingshan'     => [25.1560, 121.5470],
        // JAPAN
        'japan'            => null,
        'arimaonsen'       => [34.7975, 135.2477],
        'beppu'            => [33.2846, 131.4914],
        'fujisan'          => [35.3606, 138.7274],
        'fujisawa'         => [35.3388, 139.4900],
        'hakodate'         => [41.7687, 140.7288],
        'himeji'           => [34.8151, 134.6853],
        'hokuei'           => [35.4900, 133.7600],
        'kamakura'         => [35.3192, 139.5467],
        'kinosakionsen'    => [35.6265, 134.8133],
        'kobe'             => [34.6901, 135.1955],
        'kyoto'            => [35.0116, 135.7681],
        'nagano'           => [36.6486, 138.1948],
        'nara'             => [34.6851, 135.8048],
        'okinawa'          => [26.2124, 127.6809],
        'osaka'            => [34.6937, 135.5023],
        'sapporo'          => [43.0618, 141.3545],
        'tokyo'            => [35.6762, 139.6503],
        'tottori'          => [35.5011, 134.2351],
        'uji'              => [34.8844, 135.7997],
        'yokohama'         => [35.4437, 139.6380],
        // AUSTRALIA
        'melbourne'        => [-37.8136, 144.9631],
        'sydney'           => [-33.8688, 151.2093],
        // PHILIPPINES
        'alegria'          => [9.7260, 123.3430],
        'cebu'             => [10.3157, 123.8854],
        'mactan'           => [10.2920, 123.9670],
        'oslob'            => [9.5213, 123.4315],
        // VIETNAM
        'ho-chi-minh-city' => [10.7769, 106.7009],
        // USA
        'california'       => null,
        'chicago'          => [41.8781, -87.6298],
        'cincinnati'       => [39.1031, -84.5120],
        'covington'        => [39.0837, -84.5086],
        'newport'          => [39.0914, -84.4958],
        'honolulu'         => [21.3069, -157.8583],
        'las-vegas'        => [36.1716, -115.1391],
        'los-angeles'      => [34.0522, -118.2437],
        'miami'            => [25.7617, -80.1918],
        'new-york-city'    => [40.7128, -74.0060],
        'san-francisco'    => [37.7749, -122.4194],
        'seattle'          => [47.6062, -122.3321],
        'washington-dc'    => [38.9072, -77.0369],
        // Canada
        'toronto'          => [43.6532, -79.3832],
        // SG
        'singapore'        => [1.3521, 103.8198],
        // Europe
        'barcelona'        => [41.3874, 2.1686],
        'bilbao'           => [43.2630, -2.9350],
        'florence'         => [43.7696, 11.2558],
        'istanbul'         => [41.0082, 28.9784],
        'madrid'           => [40.4168, -3.7038],
        'london'           => [51.5074, -0.1278],
        'paris'            => [48.8566, 2.3522],
        'prague'           => [50.0755, 14.4378],
        'rome'             => [41.9028, 12.4964],
        'roslin-scotland'  => [55.8560, -3.1650],
        'vatican-city'     => [41.9029, 12.4534],
        'venice'           => [45.4408, 12.3155],
        // NZ
        'new-zealand'      => null,
        'auckland'         => [-36.8509, 174.7645],
        // SK
        'south-korea'      => null,
        'busan'            => [35.1796, 129.0756],
        'seoul'            => [37.5665, 126.9780],
        // Other
        'high-sea'         => null,
        'unknown'          => null,
    ];

    /** The wishlist on the travel map: codes under 'country' in the language files. Once visited, a country turns green by itself */
    public array $wishCountries = ['CA', 'KR', 'NZ', 'FR', 'GB', 'IT', 'ES', 'TR', 'NO'];

    /** The wishlist on the travel map: keys of $coordinates */
    public array $wishCities = [
        'toronto', 'seoul', 'busan',
        'seattle', 'los-angeles', 'san-francisco', 'las-vegas', 'miami', 'washington-dc', 'honolulu',
        'hakodate', 'sapporo', 'nagano', 'beppu', 'okinawa',
        'london', 'paris', 'rome', 'vatican-city', 'venice', 'florence', 'madrid', 'barcelona', 'istanbul',
    ];

    /**
     * What is on the bucket list globe: category => icon => activity codes in trip_bucket_list.
     * The categories here are only for the globe, and may differ from the item's own (the trains are in "others").
     * With '*' it is every item of that category in one, called what the category is called: a city has one dot, however many it has.
     * The icons are in Views/_bucket_map.php. Something not done yet appears once it has a log record.
     */
    public array $bucketMap = [
        'observatory' => ['observatory' => '*'],
        'adventure'   => [
            'bungee'      => ['bungee-jumping'],
            'skydiving'   => ['indoor-skydiving'],
            'archery'     => ['archery'],
            'surfing'     => ['surfing', 'surfing-flowrider'],
            'scuba'       => ['scuba-diving'],
            'parasailing' => ['parasailing'],
            'snorkeling'  => ['snorkeling'],
            'climbing'    => ['indoor-rock-climbing'],
        ],
        'pilgrimage'  => [
            'bl'           => ['wishing-upon-the-shooting-stars', 'first-note-of-love', 'the-only-one'],
            'conan'        => ['conan-town', 'lost-ship-in-the-sky', 'crossroad-in-the-ancient-capital', 'one-eyed-flashback', 'the-million-dollar-pentagram'],
            'shinkai'      => ['your-name'],
            'harry-potter' => ['harry-potter'],
        ],
        'cultural'    => [
            'pride'  => ['pride-parade'],
            'resort' => ['naturist-resort'],
            'beach'  => ['nude-beach'],
            'onsen'  => ['onsen'],
            'train'  => ['taiwan-hsr', 'shinkansen'],
        ],
    ];
}
