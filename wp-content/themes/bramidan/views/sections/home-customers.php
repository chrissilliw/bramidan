<?php

/**
 * Section: Start page customer cases (hard-coded content), "Card grid (Customers)" in the design panel.
 * Uses the shared card grid component: views/components/bramidan/card-grid.php (design "4a Kortgrid").
 */

// Photos are not in the theme yet and load from bramidanusa.com
$remote = 'https://www.bramidanusa.com/wp-content/uploads/';

$cards = [
    [
        'image' => $remote . '2025/03/Deloitte_CaseCaro02_99_GB_foto-800x450.webp',
        'alt' => __('Deloitte office', 'pigment'),
        'label' => __('Deloitte', 'pigment'),
        'title' => __('Deloitte reduces waste pick-ups with X10 HD baler', 'pigment'),
        'text' => __('Deloitte, an international auditing firm, replaces two 290-gallon waste containers with a single X10 HD baler. Waste pick-ups plummet to once every six weeks.', 'pigment'),
        'link' => __('Read the Deloitte case', 'pigment'),
        'url' => 'https://www.bramidanusa.com/references/deloitte/',
    ],
    [
        'image' => $remote . '2025/09/web-case-salling-group-800x450.webp',
        'alt' => __('Salling Group store', 'pigment'),
        'label' => __('Salling Group', 'pigment'),
        'title' => __('BRA-IN Optimize uncovers unseen potential at Salling Group', 'pigment'),
        'text' => __('With real-time data on fill levels, BRA-IN Optimize helped Salling Group cut costs, optimize emptying, and reduce CO₂. What started as a pilot quickly became a full rollout.', 'pigment'),
        'link' => __('Read the Salling Group case', 'pigment'),
        'url' => 'https://www.bramidanusa.com/references/salling-group/',
    ],
    [
        'image' => $remote . '2025/03/web-case-facotry-worker-smiling-iStock-1281934952-2121x1414px-800x533.webp',
        'alt' => __('Smiling factory worker', 'pigment'),
        'label' => __('Nitta', 'pigment'),
        'title' => __('Nitta overcomes PVC dust in the factory with B5 Wide baler', 'pigment'),
        'text' => __('Recycling large bags of PVC powder creates a lot of dust – a stressful task for employees. A B5 Wide baler compresses the bags into dust-free 225 lbs bales.', 'pigment'),
        'link' => __('Read the Nitta case', 'pigment'),
        'url' => 'https://www.bramidanusa.com/references/nitta/',
    ],
];

get_template_part('views/components/bramidan/card-grid', null, [
    'id' => 'home-customers',
    'panel_label' => __('Card grid (Customers)', 'pigment'),
    'heading' => __('Read about our customers', 'pigment'),
    'intro' => __('Discover how we’ve helped businesses optimize their waste handling.', 'pigment'),
    'all_link' => ['text' => __('All customer cases', 'pigment'), 'url' => 'https://www.bramidanusa.com/references/'],
    'linked' => true,
    'defaults' => ['image_ratio' => '16-9', 'card_labels' => 'on', 'card_links' => 'on', 'background' => 'surface'],
    'cards' => $cards,
]);
