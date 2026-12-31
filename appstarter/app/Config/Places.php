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
        'bangkok'           => [13.7563, 100.5018],
        'cha-am'            => [12.7990, 99.9680],
        'hua-hin'           => [12.5684, 99.9577],
        'kanchanaburi'      => [14.0228, 99.5328],
        'krabi'             => [8.0863, 98.9063],
        'pattaya'           => [12.9236, 100.8825],
        'phang-nga'         => [8.4509, 98.5255],
        'phuket'            => [7.8804, 98.3923],
        'phi-phi-islands'   => [7.7527, 98.73282],
        'wa-ko'             => [11.714, 99.74453],
        'ao-manao'          => [11.774, 99.7952],
        'pran-buri'         => [12.3731, 99.9031],
        'kaeng-krachan'     => [12.9139, 99.6097],
        'nakhon-pathom'     => [13.8134, 100.0332],
        'damnoen-saduak'    => [13.5280, 99.9531],
        'tak'               => [17.2543, 98.9226],
        'chiang-mai'        => [18.7943, 98.8739],
        'doi-inthanon'      => [18.5880, 98.4767],
        'rayong'            => [12.6829, 101.1663],
        'ko-samet'          => [12.5670, 101.4500],
        'chanthaburi'       => [12.6018, 102.0711],
        'chachoengsao'      => [13.5780, 101.0889],
        'prachin-buri'      => [14.0228, 101.3016],
        'nakhon-ratchasima' => [14.9674, 102.0444],
        'pakchong'          => [14.7263, 101.2726],
        'phimai'            => [15.1911, 102.1418],
        'lop-buri'          => [14.8574, 100.5192],
        'saraburi'          => [14.5264, 100.8981],
        'ayutthaya'         => [14.3485, 100.5507],
        // MALAYSIA
        'bandar-utama'      => [3.1503, 101.6154],
        'desaru'            => [1.5443, 104.2620],
        'george-town'       => [5.4141, 100.3288],
        'ipoh'              => [4.5975, 101.0901],
        'johor-bahru'       => [1.4927, 103.7414],
        'kuala-lumpur'      => [3.1390, 101.6869],
        'langkawi'          => [6.3500, 99.8000],
        // INDONESIA
        'bali'              => [-8.6500, 115.2167],
        'batam'             => [1.1301, 104.0529],
        'bintan'            => [1.1368, 104.4250],
        'jakarta'           => [-6.2088, 106.8456],
        'karawaci'          => [-6.2270, 106.6090],
        // TAIWAN
        'beitou'            => [25.1321, 121.4987],
        'chiayi'            => [23.4801, 120.4491],
        'hualien'           => [23.9911, 121.6112],
        'jiufen'            => [25.1099, 121.8452],
        'kaohsiung'         => [22.6273, 120.3014],
        'taichung'          => [24.1477, 120.6736],
        'tainan'            => [22.9997, 120.2270],
        'taipei'            => [25.0330, 121.5654],
        'taoyuan'           => [24.9936, 121.3010],
        'tamsui'            => [25.1696, 121.4409],
        'wulai'             => [24.8656, 121.5506],
        'yangmingshan'      => [25.1560, 121.5470],
        // JAPAN
        'japan'             => null,
        'arimaonsen'        => [34.7975, 135.2477],
        'beppu'             => [33.2846, 131.4914],
        'fujisan'           => [35.3606, 138.7274],
        'fujisawa'          => [35.3388, 139.4900],
        'hakodate'          => [41.7687, 140.7288],
        'himeji'            => [34.8151, 134.6853],
        'hokuei'            => [35.4900, 133.7600],
        'kamakura'          => [35.3192, 139.5467],
        'kinosakionsen'     => [35.6265, 134.8133],
        'kobe'              => [34.6901, 135.1955],
        'kyoto'             => [35.0116, 135.7681],
        'nagano'            => [36.6486, 138.1948],
        'nara'              => [34.6851, 135.8048],
        'okinawa'           => [26.2124, 127.6809],
        'osaka'             => [34.6937, 135.5023],
        'sapporo'           => [43.0618, 141.3545],
        'tokyo'             => [35.6762, 139.6503],
        'tottori'           => [35.5011, 134.2351],
        'uji'               => [34.8844, 135.7997],
        'yokohama'          => [35.4437, 139.6380],
        // AUSTRALIA
        'blue-mountains'    => [-33.7042, 150.2581], // katoomba
        'melbourne'         => [-37.8136, 144.9631],
        'phillip-island'    => [-38.5070, 145.1576],
        'sydney'            => [-33.8688, 151.2093],
        // PHILIPPINES
        'alegria'           => [9.7260, 123.3430],
        'cebu'              => [10.3157, 123.8854],
        'mactan'            => [10.2920, 123.9670],
        'oslob'             => [9.5213, 123.4315],
        // VIETNAM
        'ho-chi-minh-city'  => [10.7769, 106.7009],
        // USA
        'california'        => null,
        'chicago'           => [41.8781, -87.6298],
        'cincinnati'        => [39.1031, -84.5120],
        'covington'         => [39.0837, -84.5086],
        'newport'           => [39.0914, -84.4958],
        'honolulu'          => [21.3069, -157.8583],
        'las-vegas'         => [36.1716, -115.1391],
        'los-angeles'       => [34.0522, -118.2437],
        'miami'             => [25.7617, -80.1918],
        'new-york-city'     => [40.7128, -74.0060],
        'san-francisco'     => [37.7749, -122.4194],
        'seattle'           => [47.6062, -122.3321],
        'washington-dc'     => [38.9072, -77.0369],
        // Canada
        'toronto'           => [43.6532, -79.3832],
        // SG
        'singapore'         => [1.3521, 103.8198],
        // Europe
        'barcelona'         => [41.3874, 2.1686],
        'bilbao'            => [43.2630, -2.9350],
        'florence'          => [43.7696, 11.2558],
        'istanbul'          => [41.0082, 28.9784],
        'madrid'            => [40.4168, -3.7038],
        'london'            => [51.5074, -0.1278],
        'paris'             => [48.8566, 2.3522],
        'prague'            => [50.0755, 14.4378],
        'rome'              => [41.9028, 12.4964],
        'roslin-scotland'   => [55.8560, -3.1650],
        'vatican-city'      => [41.9029, 12.4534],
        'venice'            => [45.4408, 12.3155],
        // NZ
        'new-zealand'       => null,
        'auckland'          => [-36.8509, 174.7645],
        // SK
        'south-korea'       => null,
        'busan'             => [35.1796, 129.0756],
        'seoul'             => [37.5665, 126.9780],
        // Other
        'high-sea'          => null,
        'unknown'           => null,
    ];

    public array $otherVisitedCities = [
        // Australia
        'blue-mountains',
        'phillip-island',
        // Thailand
        'phi-phi-islands',
        'wa-ko',
        'ao-manao',
        'pran-buri',
        'kaeng-krachan',
        'nakhon-pathom',
        'damnoen-saduak',
        'tak',
        'chiang-mai',
        'doi-inthanon',
        'rayong',
        'ko-samet',
        'chanthaburi',
        'chachoengsao',
        'prachin-buri',
        'nakhon-ratchasima',
        'lop-buri',
        'saraburi',
        'ayutthaya',
        'pakchong',
        'phimai',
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
     * High-speed railways, for drawing the trips on the travel map along the track instead of straight.
     * Each is every [latitude, longitude] from one end of the line to the other: the stations, and a bend where the track needs one.
     * A trip between two stations that are not on the same line here is drawn straight.
     */
    public array $railways = [
        'taiwan-hsr'    => [
            [25.05328, 121.60433], // Nangang
            [25.04882, 121.50888], // Taipei
            [25.01457, 121.46099], // Banqiao
            [25.01356, 121.21396], // Taoyuan
            [24.80816, 121.03767], // Hsinchu
            [24.60577, 120.82280], // Miaoli
            [24.11110, 120.61259], // Taichung
            [23.87424, 120.57196], // Changhua
            [23.73630, 120.41393], // Yunlin
            [23.45925, 120.32025], // Chiayi
            [22.92464, 120.28309], // Tainan
            [22.68744, 120.30482], // Zuoying
        ],
        'tokaido-sanyo' => [
            [35.68124, 139.76712], // Tokyo
            [35.62861, 139.73917], // Shinagawa
            [35.50750, 139.61750], // Shin-Yokohama
            [35.25639, 139.15500], // Odawara
            [35.10333, 139.07778], // Atami
            [35.12722, 138.91056], // Mishima
            [35.14237, 138.66320], // Shin-Fuji
            [34.97167, 138.38889], // Shizuoka
            [34.76972, 138.01500], // Kakegawa
            [34.70361, 137.73444], // Hamamatsu
            [34.76278, 137.38167], // Toyohashi
            [34.96897, 137.06067], // Mikawa-Anjo
            [35.17077, 136.88160], // Nagoya
            [35.31583, 136.68556], // Gifu-Hashima
            [35.31418, 136.29049], // Maibara
            [35.14000, 136.13500], // bend: around Lake Biwa
            [35.02500, 135.99500], // bend: around Lake Biwa
            [34.98585, 135.75877], // Kyoto
            [34.73361, 135.50000], // Shin-Osaka
            [34.70629, 135.19289], // Shin-Kobe
            [34.66685, 134.96054], // Nishi-Akashi
            [34.82680, 134.68796], // Himeji
        ],
        'klia-ekspres'  => [
            [3.13364, 101.68401], // KL Sentral
            [3.07611, 101.71056], // Bandar Tasik Selatan
            [2.93153, 101.67094], // Putrajaya Sentral
            [2.82558, 101.71306], // Salak Tinggi
            [2.75497, 101.70490], // KLIA T1
            [2.74461, 101.68519], // KLIA T2
        ],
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
            'conan'        => [
                'conan-town', 'lost-ship-in-the-sky', 'crossroad-in-the-ancient-capital', 'one-eyed-flashback',
                'the-million-dollar-pentagram'
            ],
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
