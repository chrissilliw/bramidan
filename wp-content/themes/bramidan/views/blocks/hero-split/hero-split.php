<?php

/**
 * Block: Hero (split) – text left, media right.
 * Media: image | video | HubSpot form | four images (Design: Hero 1d, 1e, 1f, 1g).
 */
if (empty($args)) {
    return;
}
$args = wp_parse_args($args, [
    'eyebrow' => '', 'heading' => '', 'text' => '', 'buttons' => [], 'show_squares' => true,
    'media_type' => 'image', 'image' => [], 'video_url' => '', 'video_poster' => [], 'gallery' => [],
    'form_heading' => '', 'hubspot_portal_id' => '', 'hubspot_form_id' => '', 'hubspot_region' => 'eu1',
    'block_id' => '', 'block_name' => '',
]);
$media = $args['media_type'];
$wide_media = in_array($media, ['video', 'form'], true);
?>
<section <?php echo $args['block_id'] ? 'id="' . esc_attr($args['block_id']) . '"' : ''; ?> data-block-name="<?php echo esc_attr($args['block_name']); ?>" class="bg-hero text-ink">
    <div class="container py-14 lg:py-20 flex flex-col lg:flex-row gap-12 lg:gap-16 lg:items-center lg:justify-between">
        <div class="relative flex flex-col gap-6 lg:flex-1 <?php echo $wide_media ? 'lg:max-w-[600px]' : 'lg:max-w-[680px]'; ?>">
            <?php if ($args['show_squares']) {
                get_template_part('views/components/bramidan/squares', null, ['styles' => 'right-0 -top-[88px] lg:right-auto lg:left-[440px] xl:left-[485px]']);
            } ?>
            <?php if ($args['eyebrow']) : ?><p class="bd-eyebrow relative text-sm tracking-[0.06em]"><?php echo esc_html($args['eyebrow']); ?></p><?php endif; ?>
            <?php if ($args['heading']) : ?>
                <h1 class="bd-h1 relative"><?php echo nl2br(esc_html($args['heading'])); ?></h1>
            <?php endif; ?>
            <?php if ($args['text']) : ?><p class="bd-lead relative max-w-[560px]"><?php echo esc_html($args['text']); ?></p><?php endif; ?>
            <?php get_template_part('views/components/bramidan/buttons', null, ['buttons' => $args['buttons'], 'styles' => 'relative pt-2']); ?>
        </div>

        <div class="w-full <?php echo $wide_media ? 'lg:w-[min(48%,720px)]' : 'lg:w-[min(42%,592px)]'; ?> shrink-0">
            <?php if ($media === 'video') : ?>
                <?php get_template_part('views/components/bramidan/video-player', null, [
                    'poster' => $args['video_poster'],
                    'url' => $args['video_url'],
                    'label' => sprintf(__('Play video: %s', 'pigment'), wp_strip_all_tags($args['heading'])),
                    'styles' => 'aspect-[4/3] lg:aspect-auto lg:h-[558px]',
                ]); ?>
            <?php elseif ($media === 'form') : ?>
                <?php get_template_part('views/components/bramidan/hubspot-form', null, [
                    'heading' => $args['form_heading'],
                    'portal_id' => $args['hubspot_portal_id'],
                    'form_id' => $args['hubspot_form_id'],
                    'region' => $args['hubspot_region'],
                    'styles' => 'lg:max-w-[608px] lg:ml-auto',
                ]); ?>
            <?php elseif ($media === 'gallery' && !empty($args['gallery'])) : ?>
                <div class="grid grid-cols-2 grid-rows-2 gap-4 lg:gap-6 aspect-square lg:aspect-auto lg:h-[558px]">
                    <?php foreach (array_slice($args['gallery'], 0, 4) as $i => $img) {
                        echo bd_image($img, 'medium_large', 'w-full h-full object-cover rounded-lg', ['loading' => $i < 2 ? 'eager' : 'lazy']);
                    } ?>
                </div>
            <?php else : ?>
                <?php echo bd_image($args['image'], 'large', 'w-full aspect-[4/3] lg:aspect-auto lg:h-[558px] object-cover rounded-lg', ['loading' => 'eager', 'fetchpriority' => 'high']); ?>
            <?php endif; ?>
        </div>
    </div>
</section>
