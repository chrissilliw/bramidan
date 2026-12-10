<?php

/**
 * Component: Card grid (design "4a Kortgrid").
 * One block used in several places on the start page; each use gets its own section in the design panel.
 *
 * get_template_part('views/components/bramidan/card-grid', null, [
 *     'id'          => 'home-cards',                 // unique, used for the design panel and aria
 *     'panel_label' => 'Card grid',                  // name in the design panel
 *     'heading'     => '',                           // optional section heading (H2)
 *     'intro'       => '',                           // optional text under the heading
 *     'all_link'    => ['text' => '', 'url' => ''],  // optional link to the right of the heading
 *     'columns'     => 3,                            // 3 or 4 on desktop
 *     'linked'      => true,                         // true: the whole card is a link (no links in the text!)
 *                                                    // false: card is content; text may hold links, the card link is a separate link
 *     'defaults'    => [ ...design panel defaults, see $defaults below ],
 *     'cards'       => [[
 *         'image' => url, 'alt' => '', 'label' => '', 'title' => '',
 *         'text'  => '' (plain) or 'paragraphs' => [html, ...] (already escaped),
 *         'link'  => '' (link text), 'url' => '',
 *     ], ...],
 * ]);
 */

$a = wp_parse_args($args ?? [], [
    'id' => 'card-grid',
    'panel_label' => __('Card grid', 'pigment'),
    'heading' => '',
    'intro' => '',
    'all_link' => null,
    'columns' => 3,
    'linked' => true,
    'defaults' => [],
    'cards' => [],
]);

$defaults = wp_parse_args($a['defaults'], [
    'cardstyle' => 'border',
    'image_ratio' => '4-3',
    'card_labels' => 'off',
    'card_links' => 'on',
    'link_style' => 'tertiary',
    'all_link' => 'on',
    'background' => 'white',
]);

$id = $a['id'];
$ratio_classes = ['4-3' => 'aspect-[4/3]', '16-9' => 'aspect-video', '1-1' => 'aspect-square'];
$bg_classes = ['white' => 'bg-white', 'surface' => 'bg-surface'];
$button_styles = bd_panel_button_styles();

$options = [
    [
        'key' => 'cardstyle',
        'label' => __('Card style', 'pigment'),
        'default' => $defaults['cardstyle'],
        'choices' => [
            'border' => __('White card with border', 'pigment'),
            'filled' => __('Beige card, no border', 'pigment'),
            'plain' => __('No card, image and text only', 'pigment'),
        ],
        'mode' => 'attr',
    ],
    [
        'key' => 'image_ratio',
        'label' => __('Image format', 'pigment'),
        'default' => $defaults['image_ratio'],
        'choices' => ['4-3' => __('Landscape 4:3', 'pigment'), '16-9' => __('Wide 16:9', 'pigment'), '1-1' => __('Square', 'pigment')],
        'mode' => 'class',
        'target' => '.js-card-image',
        'classes' => $ratio_classes,
    ],
    [
        'key' => 'card_labels',
        'label' => __('Label above the title', 'pigment'),
        'default' => $defaults['card_labels'],
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-card-label',
        'show' => ['on'],
    ],
    [
        'key' => 'card_links',
        'label' => __('Link on each card', 'pigment'),
        'default' => $defaults['card_links'],
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-card-link',
        'show' => ['on'],
    ],
    $button_styles + [
        'key' => 'link_style',
        'label' => __('Card link style', 'pigment'),
        'default' => $defaults['link_style'],
        'mode' => 'class',
        'target' => '.js-card-link',
        'depends' => ['key' => 'card_links', 'values' => ['on']],
    ],
];
if (!empty($a['all_link'])) {
    $options[] = [
        'key' => 'all_link',
        'label' => sprintf(__('"%s" link', 'pigment'), $a['all_link']['text']),
        'default' => $defaults['all_link'],
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-cards-all',
        'show' => ['on'],
    ];
}
$options[] = [
    'key' => 'background',
    'label' => __('Section background', 'pigment'),
    'default' => $defaults['background'],
    'choices' => ['white' => __('White', 'pigment'), 'surface' => __('Beige', 'pigment')],
    'swatches' => ['white' => 'background:#fff', 'surface' => 'background:#f2ede5'],
    'mode' => 'class',
    'classes' => $bg_classes,
];

bd_panel_section($id, $a['panel_label'], $options);

$arrow = '<svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>';
$link_class = $button_styles['classes'][$defaults['link_style']] ?? 'bd-btn--tertiary';
$grid_cols = (int) $a['columns'] === 4 ? 'md:grid-cols-2 lg:grid-cols-4' : 'md:grid-cols-2 lg:grid-cols-3';
$heading_id = $id . '-heading';

// Card frame: same look whether the card is a link (<a>) or content (<div>)
$frame = 'h-full flex flex-col overflow-hidden rounded-lg text-ink transition-colors
    group-data-[opt-cardstyle=border]/cards:border group-data-[opt-cardstyle=border]/cards:border-border group-data-[opt-cardstyle=border]/cards:bg-white
    group-data-[opt-cardstyle=filled]/cards:bg-surface
    group-data-[opt-cardstyle=plain]/cards:gap-4 group-data-[opt-cardstyle=plain]/cards:overflow-visible';
$frame_link = ' bd-arrow-link group-data-[opt-cardstyle=border]/cards:hover:border-anthracite group-data-[opt-cardstyle=filled]/cards:hover:bg-[#e9e2d6]';
?>
<section <?php echo bd_panel_attrs($id); ?> data-opt-cardstyle="<?php echo esc_attr($defaults['cardstyle']); ?>"
    class="group/cards <?php echo esc_attr($bg_classes[$defaults['background']] ?? 'bg-white'); ?> text-ink"
    <?php echo $a['heading'] ? 'aria-labelledby="' . esc_attr($heading_id) . '"' : 'aria-label="' . esc_attr($a['panel_label']) . '"'; ?>>
    <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-22 flex flex-col gap-10">

        <?php if ($a['heading'] || $a['intro'] || !empty($a['all_link'])) : ?>
            <div class="flex flex-wrap gap-4 lg:gap-12 items-end justify-between">
                <div class="max-w-[720px] flex flex-col gap-3.5">
                    <?php if ($a['heading']) : ?>
                        <h2 id="<?php echo esc_attr($heading_id); ?>" class="bd-h2"><?php echo esc_html($a['heading']); ?></h2>
                    <?php endif; ?>
                    <?php if ($a['intro']) : ?>
                        <p class="bd-intro"><?php echo esc_html($a['intro']); ?></p>
                    <?php endif; ?>
                </div>
                <?php if (!empty($a['all_link'])) : ?>
                    <a href="<?php echo esc_url($a['all_link']['url']); ?>" class="js-cards-all bd-btn bd-btn--tertiary"<?php echo $defaults['all_link'] === 'off' ? ' hidden' : ''; ?>><?php echo esc_html($a['all_link']['text']); ?><?php echo $arrow; ?></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <ul class="m-0 p-0 list-none grid gap-6 <?php echo esc_attr($grid_cols); ?>">
            <?php foreach ($a['cards'] as $card) :
                $tag = $a['linked'] ? 'a' : 'div';
                $href = $a['linked'] ? ' href="' . esc_url($card['url'] ?? '#') . '"' : '';
                ?>
                <li>
                    <<?php echo $tag . $href; ?> class="<?php echo esc_attr($frame . ($a['linked'] ? $frame_link : '')); ?>">
                        <img src="<?php echo esc_url($card['image']); ?>" alt="<?php echo esc_attr($card['alt'] ?? ''); ?>" loading="lazy"
                            class="js-card-image <?php echo esc_attr($ratio_classes[$defaults['image_ratio']] ?? 'aspect-[4/3]'); ?> w-full object-cover group-data-[opt-cardstyle=plain]/cards:rounded-lg">
                        <div class="flex flex-col gap-2.5 grow p-6 group-data-[opt-cardstyle=plain]/cards:p-0">
                            <?php if (!empty($card['label'])) : ?>
                                <p class="js-card-label bd-eyebrow m-0"<?php echo $defaults['card_labels'] === 'off' ? ' hidden' : ''; ?>><?php echo esc_html($card['label']); ?></p>
                            <?php endif; ?>
                            <h3 class="bd-card-title"><?php echo esc_html($card['title']); ?></h3>
                            <?php if (!empty($card['paragraphs'])) : ?>
                                <?php foreach ($card['paragraphs'] as $paragraph) : ?>
                                    <p class="m-0 text-base leading-relaxed text-ink-muted"><?php echo $paragraph; ?></p>
                                <?php endforeach; ?>
                            <?php elseif (!empty($card['text'])) : ?>
                                <p class="m-0 text-base leading-relaxed text-ink-muted"><?php echo esc_html($card['text']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($card['link'])) :
                                $link_tag = $a['linked'] ? 'span' : 'a';
                                $link_href = $a['linked'] ? '' : ' href="' . esc_url($card['url'] ?? '#') . '"';
                                ?>
                                <<?php echo $link_tag . $link_href; ?> class="js-card-link bd-btn <?php echo esc_attr($link_class); ?> self-start mt-auto"<?php echo $defaults['card_links'] === 'off' ? ' hidden' : ''; ?>><?php echo esc_html($card['link']); ?><?php echo $arrow; ?></<?php echo $link_tag; ?>>
                            <?php endif; ?>
                        </div>
                    </<?php echo $tag; ?>>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
