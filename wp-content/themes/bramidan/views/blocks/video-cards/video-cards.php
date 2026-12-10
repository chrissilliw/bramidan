<?php

/**
 * Block: Video cards (Design: 7 Videokort).
 */
if (empty($args) || empty($args['videos'])) {
    return;
}
$args = wp_parse_args($args, ['eyebrow' => '', 'heading' => '', 'text' => '', 'videos' => [], 'block_name' => '']);
$s = bd_settings($args);
?>
<section <?php echo $s['block_id'] ? 'id="' . esc_attr($s['block_id']) . '"' : ''; ?> data-block-name="<?php echo esc_attr($args['block_name']); ?>" class="<?php echo esc_attr($s['block_padding'] . ' ' . $s['background_color']); ?>">
    <div class="container flex flex-col gap-10">
        <?php get_template_part('views/components/bramidan/section-heading', null, ['eyebrow' => $args['eyebrow'], 'heading' => $args['heading'], 'text' => $args['text']]); ?>
        <ul class="m-0 p-0 list-none grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($args['videos'] as $video) : ?>
                <li class="flex flex-col gap-4">
                    <?php get_template_part('views/components/bramidan/video-player', null, [
                        'poster' => $video['poster'] ?? [],
                        'url' => $video['video_url'] ?? '',
                        'label' => sprintf(__('Play video: %s', 'pigment'), $video['title'] ?? ''),
                        'icon_size' => 56,
                    ]); ?>
                    <?php if (!empty($video['label'])) : ?><p class="bd-eyebrow text-xs"><?php echo esc_html($video['label']); ?></p><?php endif; ?>
                    <?php if (!empty($video['title'])) : ?><h3 class="m-0 text-[22px] leading-tight font-bold"><?php echo esc_html($video['title']); ?></h3><?php endif; ?>
                    <?php if (!empty($video['text'])) : ?><p class="m-0 text-base leading-relaxed text-ink-muted"><?php echo esc_html($video['text']); ?></p><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
