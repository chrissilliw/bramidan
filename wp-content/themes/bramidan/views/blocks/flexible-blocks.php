<?php

/**
 * Flexible block
 */

if (empty($args)) {
    return;
}

$args = wp_parse_args($args, [
    'flexible_blocks' => [],
]);

$flexible_blocks = $args['flexible_blocks'] ?? [];

if ($flexible_blocks) {
    foreach ($flexible_blocks as $block) {
        $layout = $block['acf_fc_layout'];
        $block_name = str_replace('_', '-', $layout);
        $block['block_name'] = $block_name;
        // Bramidan blocks: layout name => template
        $bramidan_blocks = [
            'hero_split_layout' => 'hero-split/hero-split',
            'intro_layout' => 'intro/intro',
            'text_layout' => 'text/text',
            'text_media_layout' => 'text-media/text-media',
            'cards_layout' => 'cards/cards',
            'benefits_layout' => 'benefits/benefits',
            'video_cards_layout' => 'video-cards/video-cards',
            'faq_layout' => 'faq/faq',
            'contact_layout' => 'contact/contact',
        ];
        if (isset($bramidan_blocks[$layout])) {
            get_template_part(slug: 'views/blocks/' . $bramidan_blocks[$layout], args: $block);
            continue;
        }
        // CTA image block
        if ($layout == 'cta_image_block_layout') {
            get_template_part(slug: 'views/blocks/cta-image-block/cta-image-block', args: $block);
        }
        // WYSIWYG Editor
        elseif ($layout == 'wysiwyg_editor_layout') {
            get_template_part(slug: 'views/blocks/wysiwyg-block/wysiwyg-block', args: $block);
        }
    }
}
