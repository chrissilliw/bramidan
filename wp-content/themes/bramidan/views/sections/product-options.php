<?php

/**
 * Section: Product options (hard-coded, Baler B3). Text from the live site, mapping file section 6.1.
 * Uses the shared card grid component: views/components/bramidan/card-grid.php (design "4a Kortgrid").
 */

$img = get_template_directory_uri() . '/build/images/product/';
$quote_url = '#sp-contact-on-product';

$cards = [
    [
        'image' => $img . 'VG-B3_Optimage01_10_GB_BRA-IN.webp',
        'url' => $quote_url,
        'alt' => __('BRA-IN fleet monitoring on a phone next to a Bramidan baler', 'pigment'),
        'label' => __('Vertical baler B3', 'pigment'),
        'title' => __('BRA-IN, monitor your balers intelligently', 'pigment'),
        'link' => __('Ask for quote', 'pigment'),
        'text' => __('Gain remote access to your baler with our intelligent fleet monitoring system, BRA-IN. You see balers full, service status, number of collections etc. and optimize your Total Cost of Ownership.', 'pigment'),
    ],
    [
        'image' => $img . 'VG-B3_Optimage02_20_GB_Powder-Coating-durable-finish-in-many-RAL-colors.webp',
        'url' => $quote_url,
        'alt' => __('Bramidan balers powder coated in different RAL colours', 'pigment'),
        'label' => __('Vertical baler B3', 'pigment'),
        'title' => __('Custom coloured baler', 'pigment'),
        'link' => __('Ask for quote', 'pigment'),
        'text' => __('Receive your baler in a custom colour. Available in any RAL colour. Top and side cover, press plate, and spindle stay our standard grey.', 'pigment'),
    ],
    [
        'image' => $img . 'VG-B3_Optimage03_30_GB_Digital-autolock-restrict-access.webp',
        'url' => $quote_url,
        'alt' => __('Digital auto lock with PIN code on a Bramidan baler', 'pigment'),
        'label' => __('Vertical baler B3', 'pigment'),
        'title' => __('Auto lock limits access to your baler', 'pigment'),
        'link' => __('Ask for quote', 'pigment'),
        'text' => __('Limit access to operate the baler with an automatic lock. You unlock the baler by using a PIN code or a magnetic key tag.', 'pigment'),
    ],
];

get_template_part('views/components/bramidan/card-grid', null, [
    'id' => 'product-options',
    'panel_label' => __('Product options', 'pigment'),
    'heading' => __('Product options', 'pigment'),
    'intro' => __('Customize your machine with the perfect product options for your needs', 'pigment'),
    'linked' => false,
    'defaults' => [
        'cardstyle' => 'plain',
        'image_ratio' => '1-1',
        'card_labels' => 'off',
        'card_links' => 'on',
        'link_style' => 'dark',
        'background' => 'surface',
    ],
    'cards' => $cards,
]);
