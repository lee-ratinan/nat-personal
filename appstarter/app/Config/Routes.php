<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->useSupportedLocalesOnly(true); // or {locale} matches any word, and /anything shows the home page instead of a 404
$routes->get('sitemap.xml', 'Home::sitemap');
$routes->get('whatsapp', 'Home::whatsapp');
$routes->get('personal-life', 'Home::personal_life');
$routes->get('bucket-list', 'Home::bucket_list');
$routes->get('portfolio', 'Home::portfolio');
$routes->get('certifications', 'Home::certifications');
//$routes->get('writing', 'Home::writing');
$routes->get('business-card', 'Home::business_card');
$routes->get('calendar', 'Home::calendar');
//$routes->get('trip', 'Home::trip');
//$routes->get('trip/(:any)', 'Home::trip_data/$1');
$routes->get('blog', 'Home::blog');
$routes->get('blog-post/([0-9]{1,18})/(:any)', 'Home::blog_post/$1/$2');
// game
$routes->get('game', 'Game::index');
$routes->get('game/scrum', 'Game::scrum');
$routes->get('game/nihongo', 'Game::nihongoHome');
$routes->get('game/nihongo/(:any)', 'Game::nihongoGame/$1');
$routes->get('game/japanese', 'Game::nihongoHome'); // redirect to new game
$routes->get('game/japanese/(:any)', 'Game::nihongoHome'); // redirect to new game
$routes->get('game/japanese/(:any)/(:any)/(:any)', 'Game::nihongoHome'); // redirect to new game
$routes->get('game/shavian', 'Game::shavianGame');
// locale
$routes->get('{locale}/personal-life', 'Home::personal_life');
$routes->get('{locale}/bucket-list', 'Home::bucket_list');
$routes->get('{locale}/portfolio', 'Home::portfolio');
$routes->get('{locale}/certifications', 'Home::certifications');
//$routes->get('{locale}/writing', 'Home::writing');
$routes->get('{locale}/business-card', 'Home::business_card');
$routes->get('{locale}/calendar', 'Home::calendar');
//$routes->get('{locale}/trip', 'Home::trip');
//$routes->get('{locale}/trip/(:any)', 'Home::trip_data/$1');
$routes->get('{locale}/blog', 'Home::blog');
$routes->get('{locale}/blog-post/([0-9]{1,18})/(:any)', 'Home::blog_post/$1/$2');
$routes->get('{locale}/', 'Home::index');
$routes->get('/', 'Home::index');