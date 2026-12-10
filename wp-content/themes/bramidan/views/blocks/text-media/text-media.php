<?php

/**
 * Block: Text + media (Design: 3a image, 3b video).
 */
if (empty($args)) {
    return;
}
$args = wp_parse_args($args, [
    'eyebrow' => '', 'heading' => '', 'text' => '', 'buttons' => [], 'media_type' => 'image',
    'media_position' => 'right', 'image' => [], 'video_url' => '', 'video_poster' => [], 'block_name' => '',
]);
$s = bd_settings($args);
$media_first = $args['media_position'] === 'left';
?>
<section <?php echo $s['block_id'] ? 'id="' . esc_attr($s['block_id']) . '"' : ''; ?> data-block-name="<?php echo esc_attr($args['block_name']); ?>" class="<?php echo esc_attr($s['block_padding'] . ' ' . $s['background_color']); ?>">
    <div class="container flex flex-col <?php echo $media_first ? 'lg:flex-row-reverse' : 'lg:flex-row'; ?> gap-12 lg:gap-18 lg:items-center">
        <div class="lg:flex-[1_1_440px] flex flex-col gap-4.5">
            <?php if ($args['eyebrow']) : ?><p class="bd-eyebrow"><?php echo esc_html($args['eyebrow']); ?></p><?php endif; ?>
            <?php if ($args['heading']) : ?><h2 class="bd-h2"><?php echo esc_html($args['heading']); ?></h2><?php endif; ?>
            <?php if ($args['text']) : ?><div class="bd-text [&_p]:m-0 [&_p+p]:mt-4 [&_ul]:pl-5"><?php echo wp_kses_post($args['text']); ?></div><?php endif; ?>
            <?php get_template_part('views/components/bramidan/buttons', null, ['buttons' => $args['buttons'], 'styles' => 'pt-2']); ?>
        </div>
        <div class="lg:flex-[1_1_520px] w-full">
            <?php if ($args['media_type'] === 'video') {
                get_template_part('views/components/bramidan/video-player', null, [
                    'poster' => $args['video_poster'],
                    'url' => $args['video_url'],
                    'label' => sprintf(__('Play video: %s', 'pigment'), $args['heading']),
                ]);
            } else {
                echo bd_image($args['image'], 'large', 'w-full aspect-[4/3] object-cover rounded-lg');
            } ?>
        </div>
    </div>
</section>
