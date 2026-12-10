<?php

/**
 * Section: Start page card grid with the product categories (hard-coded content).
 * Uses the shared card grid component: views/components/bramidan/card-grid.php (design "4a Kortgrid").
 */

$img = get_template_directory_uri() . '/build/images/cards/';

$cards = [
    [
        'image' => $img . 'vertical-balers.jpg',
        'url' => 'https://www.bramidanusa.com/vertical-balers/',
        'alt' => __('Bramidan X6030 vertical baler with cardboard bales', 'pigment'),
        'label' => __('Balers', 'pigment'),
        'title' => __('Vertical balers', 'pigment'),
        'link' => __('Explore vertical balers', 'pigment'),
        'text' => __('A space-saving and efficient solution for companies with limited space. Our quality vertical balers compress waste into compact, easy-to-store bales.', 'pigment'),
    ],
    [
        'image' => $img . 'horizontal-balers.jpg',
        'url' => 'https://www.bramidanusa.com/horizontal-balers/',
        'alt' => __('Blue Bramidan horizontal baler in a warehouse', 'pigment'),
        'label' => __('Balers', 'pigment'),
        'title' => __('Horizontal balers', 'pigment'),
        'link' => __('Explore horizontal balers', 'pigment'),
        'text' => __('The ideal choice for larger volumes of waste. Our horizontal balers integrate easily into operations and produce compact bales with automatic tying and ejection.', 'pigment'),
    ],
    [
        'image' => $img . 'compactors.jpg',
        'url' => 'https://www.bramidanusa.com/compactors/',
        'alt' => __('Bramidan compactor outside a building', 'pigment'),
        'label' => __('Compactors', 'pigment'),
        'title' => __('Compactors', 'pigment'),
        'link' => __('Explore compactors', 'pigment'),
        'text' => __('A Bramidan compactor is perfect for companies handling large and continuous volumes of waste. Available in both stationary and self-contained models.', 'pigment'),
    ],
];

get_template_part('views/components/bramidan/card-grid', null, [
    'id' => 'home-cards',
    'panel_label' => __('Card grid', 'pigment'),
    'heading' => __('Find the right waste solution for your business', 'pigment'),
    'intro' => __('For over 50 years we have helped businesses cut waste volume by up to 90%, depending on waste type and setup.', 'pigment'),
    'all_link' => ['text' => __('All products', 'pigment'), 'url' => '#'],
    'linked' => true,
    'defaults' => ['image_ratio' => '4-3', 'card_labels' => 'off', 'card_links' => 'on'],
    'cards' => $cards,
]);
