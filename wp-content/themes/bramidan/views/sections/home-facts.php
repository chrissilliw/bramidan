<?php

/**
 * Section: Start page "About Bramidan" key figures with icons (hard-coded).
 * Designs: "11a/11b/11c Siffror / fakta" in the Bramidan design canvas, switchable in the design panel.
 * Count-up animation: src/javascripts/global/count-up.js
 */

bd_panel_section('home-facts', __('Key figures with icons', 'pigment'), [
    [
        'key' => 'variant',
        'label' => __('Layout', 'pigment'),
        'default' => 'row',
        'choices' => [
            'row' => __('11a – Figures in a row', 'pigment'),
            'dark' => __('11b – Dark, large numbers', 'pigment'),
            'cards' => __('11c – Centred cards', 'pigment'),
        ],
        'mode' => 'variant',
        'target' => '.js-facts-variant',
    ],
    [
        'key' => 'layout',
        'label' => __('Icon placement', 'pigment'),
        'default' => 'beside',
        'choices' => ['beside' => __('Icon beside the figure', 'pigment'), 'above' => __('Icon above the figure', 'pigment')],
        'mode' => 'attr',
        'depends' => ['key' => 'variant', 'values' => ['row']],
    ],
    [
        'key' => 'icons',
        'label' => __('Icons', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-fact-icon',
        'show' => ['on'],
    ],
    [
        'key' => 'iconcolor',
        'label' => __('Icon colour', 'pigment'),
        'default' => 'ink',
        'choices' => ['ink' => __('Dark blue', 'pigment'), 'accent' => __('Orange', 'pigment')],
        'swatches' => ['ink' => 'background:#28313c', 'accent' => 'background:#f09f1a'],
        'mode' => 'attr',
        'depends' => ['key' => 'variant', 'values' => ['row']],
    ],
    [
        'key' => 'divider',
        'label' => __('Line above the figures', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'class',
        'target' => '.js-facts-list',
        'classes' => ['on' => 'border-t border-border pt-8', 'off' => 'border-t-0 pt-0'],
        'depends' => ['key' => 'variant', 'values' => ['row']],
    ],
    [
        'key' => 'background',
        'label' => __('Section background', 'pigment'),
        'default' => 'white',
        'choices' => ['white' => __('White', 'pigment'), 'surface' => __('Beige', 'pigment'), 'dark' => __('Dark blue', 'pigment')],
        'swatches' => ['white' => 'background:#fff', 'surface' => 'background:#f2ede5', 'dark' => 'background:#28313c'],
        'mode' => 'class',
        'target' => '.js-facts-row',
        'classes' => ['white' => 'bg-white text-ink', 'surface' => 'bg-surface text-ink', 'dark' => 'bd-on-dark bg-anthracite text-white'],
        'depends' => ['key' => 'variant', 'values' => ['row']],
    ],
    [
        'key' => 'cardbg',
        'label' => __('Card colour', 'pigment'),
        'default' => 'surface',
        'choices' => ['surface' => __('Beige', 'pigment'), 'yellow' => __('Light yellow', 'pigment')],
        'swatches' => ['surface' => 'background:#f2ede5', 'yellow' => 'background:#fbe8bf'],
        'mode' => 'class',
        'target' => '.js-fact-card',
        'classes' => ['surface' => 'bg-surface', 'yellow' => 'bg-yellow-25'],
        'depends' => ['key' => 'variant', 'values' => ['cards']],
    ],
    [
        'key' => 'countup',
        'label' => __('Count-up animation', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('On', 'pigment'), 'off' => __('Off', 'pigment')],
        'mode' => 'attr',
    ],
]);

$icons = [
    'calendar' => '<svg class="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="1"/><path d="M8 2.5v5M16 2.5v5"/><rect x="6.5" y="10" width="4" height="3"/><rect x="13.5" y="10" width="4" height="3"/><rect x="6.5" y="15.5" width="4" height="3"/><rect x="13.5" y="15.5" width="4" height="3"/></svg>',
    'globe' => '<svg class="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><ellipse cx="12" cy="12" rx="4" ry="9.5"/><path d="M2.5 12h19M4 7.5h16M4 16.5h16"/></svg>',
    'people' => '<svg class="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="4.5" r="2"/><circle cx="16" cy="4.5" r="2"/><path d="M5.5 13.5V11a2.5 2.5 0 0 1 5 0v2.5M8 13.5v8M13.5 13.5V11a2.5 2.5 0 0 1 5 0v2.5M16 13.5v8"/></svg>',
    'growth' => '<svg class="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="15" width="3.5" height="6"/><rect x="10" y="11" width="3.5" height="10"/><rect x="16.5" y="6" width="3.5" height="15"/><path d="M2.5 18.5c6-.5 11-3.5 14.5-8.5M13.5 9.5l3.6.3.3-3.6"/></svg>',
];

// count: number the figure counts up to (null = no animation, e.g. a year)
$facts = [
    ['icon' => 'calendar', 'value' => '1975', 'count' => null, 'suffix' => '', 'label' => __('Year of establishment', 'pigment')],
    ['icon' => 'globe', 'value' => '48', 'count' => 48, 'suffix' => '+', 'label' => __('Distributors around the world', 'pigment')],
    ['icon' => 'people', 'value' => '225', 'count' => 225, 'suffix' => '+', 'label' => __('Employees', 'pigment')],
    ['icon' => 'growth', 'value' => '150,000', 'count' => 150000, 'suffix' => '+', 'label' => __('Machines installed', 'pigment')],
];

$intro = __('We are a leading global manufacturer of waste handling solutions, focused on innovative technology, safety, and high quality. With subsidiaries and partners across the globe, we provide local service, fast support, and solutions that match your specific needs.', 'pigment');

// The figure itself, shared by all three layouts
$figure = function ($fact, $suffix_class) {
    $count = $fact['count'] ? ' class="js-count-up" data-count-to="' . (int) $fact['count'] . '"' : '';
    $suffix = $fact['suffix'] ? '<span class="' . esc_attr($suffix_class) . '">' . esc_html($fact['suffix']) . '</span>' : '';
    return '<span' . $count . '>' . esc_html($fact['value']) . '</span>' . $suffix;
};
?>
<section <?php echo bd_panel_attrs('home-facts'); ?> data-opt-variant="row" data-opt-layout="beside" data-opt-iconcolor="ink" data-opt-countup="on"
    class="group/facts" aria-label="<?php esc_attr_e('About Bramidan', 'pigment'); ?>">

    <!-- 11a: figures in a row -->
    <div class="js-facts-variant js-facts-row bg-white text-ink" data-variant="row">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col gap-12">
            <div class="max-w-[920px] flex flex-col gap-5">
                <h2 class="bd-h2"><?php esc_html_e('About Bramidan', 'pigment'); ?></h2>
                <p class="bd-muted m-0 text-lg md:text-xl leading-relaxed"><?php echo esc_html($intro); ?></p>
            </div>
            <ul class="js-facts-list m-0 p-0 list-none grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 border-t border-border pt-8">
                <?php foreach ($facts as $fact) : ?>
                    <li class="min-w-0 flex items-start gap-5 group-data-[opt-layout=above]/facts:flex-col group-data-[opt-layout=above]/facts:gap-4">
                        <span class="js-fact-icon block flex-none size-12 md:size-14 group-data-[opt-iconcolor=accent]/facts:text-yellow"><?php echo $icons[$fact['icon']]; ?></span>
                        <span class="flex flex-col gap-1 min-w-0">
                            <span class="text-[28px] leading-none font-extrabold tabular-nums"><?php echo $figure($fact, 'text-[22px] font-bold'); ?></span>
                            <span class="bd-muted text-base leading-snug"><?php echo esc_html($fact['label']); ?></span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- 11b: dark, text left, large numbers right -->
    <div class="js-facts-variant bd-on-dark bg-anthracite text-white" data-variant="dark" hidden>
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col lg:flex-row gap-12 lg:gap-24 lg:items-start">
            <div class="lg:flex-[1_1_420px] min-w-0 flex flex-col gap-5">
                <p class="bd-eyebrow m-0"><?php esc_html_e('About Bramidan', 'pigment'); ?></p>
                <h2 class="bd-h2"><?php esc_html_e('Built to last since 1975', 'pigment'); ?></h2>
                <p class="bd-muted m-0 text-lg leading-relaxed"><?php echo esc_html($intro); ?></p>
            </div>
            <ul class="lg:flex-[1.2_1_560px] min-w-0 m-0 p-0 list-none grid grid-cols-1 sm:grid-cols-2 gap-x-12 gap-y-10">
                <?php foreach ($facts as $fact) : ?>
                    <li class="flex flex-col gap-3.5 border-t border-white/20 pt-7">
                        <span class="js-fact-icon block size-10 text-yellow"><?php echo $icons[$fact['icon']]; ?></span>
                        <span class="text-[44px] md:text-[52px] leading-none font-black italic tracking-[-0.01em] tabular-nums"><?php echo $figure($fact, 'text-yellow'); ?></span>
                        <span class="bd-muted text-base leading-snug"><?php echo esc_html($fact['label']); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- 11c: centred heading, figures in cards -->
    <div class="js-facts-variant bg-white text-ink" data-variant="cards" hidden>
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col items-center gap-12">
            <div class="max-w-[820px] flex flex-col items-center text-center gap-5">
                <h2 class="bd-h2"><?php esc_html_e('About Bramidan', 'pigment'); ?></h2>
                <p class="bd-muted m-0 text-lg leading-relaxed"><?php echo esc_html($intro); ?></p>
            </div>
            <ul class="w-full m-0 p-0 list-none grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($facts as $fact) : ?>
                    <li class="js-fact-card bg-surface rounded-lg px-6 py-8 flex flex-col items-center text-center gap-3">
                        <span class="js-fact-icon grid place-items-center size-[72px] mb-2 rounded-full bg-yellow text-anthracite"><span class="block size-9"><?php echo $icons[$fact['icon']]; ?></span></span>
                        <span class="text-4xl leading-none font-extrabold tabular-nums"><?php echo $figure($fact, 'text-[30px] font-bold'); ?></span>
                        <span class="bd-muted text-base leading-snug"><?php echo esc_html($fact['label']); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
