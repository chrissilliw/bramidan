<?php

/**
 * Section: Start page "about us" cards (hard-coded content), "Card grid (About cards)" in the design panel.
 * Uses the shared card grid component: views/components/bramidan/card-grid.php (design "4a Kortgrid").
 * The cards are content, not links: the text holds inline links, and the card link (off by default) is a separate link.
 */

// Photos are not in the theme yet and load from bramidanusa.com
$remote = 'https://www.bramidanusa.com/wp-content/uploads/';
$inline = 'text-anthracite underline decoration-1 underline-offset-[3px] hover:text-accent-text';

$cards = [
    [
        'image' => $remote . '2025/03/Frontpage_Bramidan-headquarters-sky-view-800x533.webp',
        'alt' => __('Aerial view of the Bramidan headquarters in Denmark', 'pigment'),
        'title' => __('Global strength. Local expertise.', 'pigment'),
        'paragraphs' => [
            esc_html__('Bramidan US is a subsidiary of the Danish Bramidan Group, a company with over 50 years of experience.', 'pigment'),
            esc_html__('Since 2012, we’ve supported businesses nationwide from our base in Chicagoland, delivering reliable balers and compactors – all compatible with our intelligent BRA-IN software for smarter, more efficient waste handling. Backed by over a decade of hands-on experience, our team makes waste handling simple, efficient, and worry-free.', 'pigment'),
        ],
        'link' => __('Read more about Bramidan', 'pigment'),
        'url' => '#',
    ],
    [
        'image' => $remote . '2026/09/Assembly-employee-800x533px.webp',
        'alt' => __('Bramidan employee assembling a baler in the factory', 'pigment'),
        'title' => __('We guarantee high quality', 'pigment'),
        'paragraphs' => [
            sprintf(
                /* translators: %s: link to cardboard balers */
                esc_html__('Our machines are manufactured at our modern production facilities in Denmark, where technical expertise goes hand in hand with superior quality. We specialize in producing %s for B2B customers across a wide range of industries – including retail, manufacturing, logistics, and the public sector.', 'pigment'),
                '<a class="' . $inline . '" href="https://www.bramidanusa.com/cardboard-balers/">' . esc_html__('cardboard balers', 'pigment') . '</a>'
            ),
            esc_html__('Our solutions combine exceptional Danish craftsmanship with professional service and long-term support.', 'pigment'),
        ],
        'link' => __('See how we build our machines', 'pigment'),
        'url' => '#',
    ],
    [
        'image' => $remote . '2026/04/Green-baler-rectangel-800x533.webp',
        'alt' => __('Green Bramidan B50 baler', 'pigment'),
        'title' => __('Industry leaders', 'pigment'),
        'paragraphs' => [
            esc_html__('We are among the leading providers of machines and equipment for waste handling – driven by a strong commitment to recycling and responsible use of nature’s resources.', 'pigment'),
            sprintf(
                /* translators: %s: link to sustainability */
                esc_html__('Our waste solutions help businesses save time, money, and space – while they can also contribute to lower %s depending on the setup. Savings can be achieved by minimizing transport needs, reducing waste collection costs, and enhancing overall operational efficiency.', 'pigment'),
                '<a class="' . $inline . '" href="https://www.bramidanusa.com/sustainability/">' . esc_html__('CO₂e emissions', 'pigment') . '</a>'
            ),
        ],
        'link' => __('Explore our sustainability work', 'pigment'),
        'url' => 'https://www.bramidanusa.com/sustainability/',
    ],
];

// Labels shown when "Label above the title" is switched on
$cards[0]['label'] = __('Bramidan US', 'pigment');
$cards[1]['label'] = __('Made in Denmark', 'pigment');
$cards[2]['label'] = __('Sustainability', 'pigment');

get_template_part('views/components/bramidan/card-grid', null, [
    'id' => 'home-about-cards',
    'panel_label' => __('Card grid (About cards)', 'pigment'),
    'linked' => false,
    'defaults' => ['image_ratio' => '16-9', 'card_labels' => 'off', 'card_links' => 'off'],
    'cards' => $cards,
]);
