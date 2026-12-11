<?php

/**
 * Menu content for the desktop mega menu (mega-menu.php) and the mobile menu (mobile-menu.php).
 * Content from the "Bramidan mega menu concept" design canvas. Hard-coded for the concept; plain strings,
 * so the static Light Refresh copy can reuse it.
 *
 * Per menu: label, mobile_more (accent link at the end of the mobile list, optional), columns (heading, links as [title, description], optional 'more' link and 'split'),
 * and the image card shown on the right of the desktop panel.
 */

// Language preview (Design panel → Language): Polish menus, same structure.
// $bd_menu_english is set by bd_light_refresh_pl_map() to read the English menus.
if (empty($bd_menu_english) && function_exists('bd_preview_lang') && bd_preview_lang() === 'pl') {
    return require __DIR__ . '/menu-data-pl.php';
}

return [
    'products' => [
        'label' => 'Products',
        'mobile_more' => 'View all products',
        'columns' => [
            ['heading' => 'Balers', 'links' => [
                ['Vertical balers', 'B-series and X-series, small to large'],
                ['Horizontal balers', 'High-volume, continuous baling'],
                ['Cardboard balers', 'The most common fraction, sorted for you'],
                ['Used balers', 'Refurbished machines'],
                ['Consumables', 'Baling wire and strapping'], // client feedback 10/12
            ]],
            ['heading' => 'Compactors', 'links' => [
                ['Mobile compactors', 'Liquid-tight, for wet and dry waste'],
                ['Stationary compactors', 'Detachable container, for dry waste'],
                ['All compactors', 'Compare types and sizes'],
            ]],
            ['heading' => 'Equipment', 'links' => [
                ['Drum Press DP16', 'Cuts drum volume by up to 90%'],
                ['EPS Granulator', 'Reduces EPS volume 3:1'],
                ['Tipping system CT', 'Easier, safer loading'],
            ]],
            ['heading' => 'Digital & training', 'links' => [
                ['BRA-IN monitoring', 'Machine status, alerts and remote service'],
                ['Bramidan Certify', 'Online operator training'],
            ]],
        ],
        'card' => [
            'image' => 'products.jpg',
            'alt' => 'Bramidan B50 XL baler in a warehouse',
            'title' => 'Not sure which machine? Start from your waste',
            'link' => 'Browse by waste type',
        ],
    ],
    'solutions' => [
        'label' => 'Solutions',
        'mobile_more' => 'Which waste can you bale?',
        'columns' => [
            ['heading' => 'By waste type', 'split' => true, 'links' => [
                ['Cardboard', 'Boxes and packaging'],
                ['Paper', 'Office and print waste'],
                ['Plastic', 'Soft film and hard plastics'],
                ['EPS / foam', 'Bale or granulate polystyrene'],
                ['Metal', 'Aluminium cans and drums'],
                ['Textile', 'Clothing and textiles'],
            ], 'more' => 'Which waste fractions can you bale?'],
            ['heading' => 'By industry', 'split' => true, 'links' => [
                ['Retail', 'Stores and supermarkets'],
                ['Manufacturing & distribution', 'Factories and warehouses'],
                ['Hotels & restaurants', 'Hospitality and food service'],
                ['Public sector', 'Municipal and institutional sites'],
                ['Small & medium businesses', 'Compact machines, simple setup'],
                ['Waste management & recycling', 'High-volume operators'],
            ], 'more' => 'All industries'],
        ],
        'card' => [
            'image' => 'solutions.jpg',
            'alt' => 'Close-up of a yellow Bramidan baler door',
            'title' => 'See how businesses like yours handle their waste',
            'link' => 'Read customer stories',
        ],
    ],
    'service' => [
        'label' => 'Service & support',
        'mobile_more' => 'Book a service visit',
        'columns' => [
            ['heading' => 'Keep your machine running', 'links' => [
                ['Service & maintenance', 'Delivered by authorised local partners'],
                ['Service agreements', 'From annual safety check to all-inclusive'],
                ['Spare parts', 'Urgent orders before 12 pm often ship next day'],
            ]],
            ['heading' => 'Digital & training', 'links' => [
                ['BRA-IN remote support', 'Alerts and troubleshooting without a visit'],
                ['Bramidan Certify', 'Operator training online'],
                ['Safety standards', 'What applies to your machine'],
            ]],
            ['heading' => 'Get answers', 'links' => [
                ['FAQ', 'Breakers, maintenance, response times'],
                ['Headquarters', 'Contact Bramidan directly'],
            ]],
        ],
        'card' => [
            'image' => 'service.jpg',
            'alt' => 'Warehouse worker carrying a cardboard box',
            'title' => 'Need help now? Find your nearest authorised partner',
            'link' => 'Find a partner',
        ],
    ],
    'insights' => [
        'label' => 'Insights',
        'mobile_more' => 'Browse all articles',
        'columns' => [
            ['heading' => 'Guides & knowledge', 'links' => [
                ['News & articles', 'Practical guides by industry and waste type'],
                ['FAQ', 'Common questions about balers and compactors'],
                ['Safety standards', 'How our machines meet the regulations'],
                ['Which waste can you bale?', 'A guide to waste fractions'],
            ]],
            ['heading' => 'Proof & responsibility', 'links' => [
                ['Customer references', 'Stories from businesses that use Bramidan'],
                ['Responsible waste handling', 'Our approach to sustainability'],
                ['Certifications', 'ISO 9001 and ISO 14001'],
            ]],
        ],
        'card' => [
            'image' => 'insights.jpg',
            'alt' => 'Warehouse employee checking a tablet',
            'title' => 'Balers in gastronomy: meeting the waste challenge',
            'link' => 'Read the article',
        ],
    ],
    'about' => [
        'label' => 'About us',
        'columns' => [
            ['heading' => 'Company', 'links' => [
                ['Bramidan Group', 'Who we are and our story since 1975'],
                ['Made in Denmark', 'Danish headquarters and production'],
                ['Quality & certifications', 'ISO 9001 and ISO 14001'],
            ]],
            ['heading' => 'Find us & work with us', 'links' => [
                ['Headquarters & contact', 'Visit or get in touch with us'],
                ['Find an authorised partner', 'Sales and service near you'],
                ['Job & career', 'Open positions at Bramidan'],
            ]],
        ],
        'card' => [
            'image' => 'about.jpg',
            'alt' => 'Bramidan X6030 baler with cardboard bales',
            'title' => 'Danish-made balers and compactors since 1975',
            'link' => 'Read our story',
        ],
    ],
];
