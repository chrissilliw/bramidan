<?php

use App\ThemeHelper;

/**
 * Block: Hero Block
 * Checks if the $args array is empty.
 * If either condition is true, the function returns early.
 *
 * @param array $args The array of arguments.
 * @return void
 */
if (empty($args)) {
    return;
}

/**
 * Parse the $args array, merge it with the default values, and assign it to $args.
 */

$args = wp_parse_args($args, [
    'hero_id' => '',
    'media_option' => 'image',
    'hero_image' => [],
    'hero_video' => [],
    'hero_heading' => '',
    'hero_text' => '',
    'hero_buttons' => [],
    'hero_overlay' => '',
]);
?>

<section <?php echo !empty($args['hero_id']) ? 'id="' . esc_attr($args['hero_id']) . '"' : ''; ?> class="relative py-12 lg:py-24 overflow-hidden">
    <?php if (!empty($args['hero_image']['ID']) && $args['media_option'] == 'background_image'): ?>
        <div class="absolute inset-0 z-0">
            <?php echo wp_get_attachment_image($args['hero_image']['ID'], 'hero', false, ['loading' => 'eager', 'class' => 'w-full h-full object-cover object-center', 'alt' => ThemeHelper::getImageAltText($args['hero_image']['ID'])]); ?>
            <?php if (!empty($args['overlay'])): ?>
                <div class="absolute inset-0" style="background-color: <?php echo esc_attr($args['hero_overlay']); ?>;"></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($args['hero_video']['url']) && $args['media_option'] == 'video'): ?>
        <div class="absolute inset-0 z-0">
            <video class="object-cover w-full h-full" autoplay muted loop>
                <source src="<?php echo esc_url($args['hero_video']['url']); ?>" type="video/mp4">
            </video>
        </div>
    <?php endif; ?>
    <?php if (!empty($args['hero_overlay'])): ?>
        <span class="absolute inset-0" style="background-color: <?php echo esc_attr($args['hero_overlay']); ?>;" aria-hidden="true"></span>
    <?php endif; ?>
    <div class="relative z-[1] grid lg:grid-cols-12 max-w-screen-xl mx-auto px-4 lg:px-6">
        <?php if (!empty($args['hero_image']['ID']) && $args['media_option'] == 'image'): ?>
            <div class="place-self-center lg:col-span-5 lg:order-2 mb-10 lg:mb-0">
                <?php echo wp_get_attachment_image($args['hero_image']['ID'], 'hero', false, ['loading' => 'eager', 'class' => '', 'alt' => ThemeHelper::getImageAltText($args['hero_image']['ID'])]); ?>
            </div>
        <?php endif; ?>
        <div class="mr-auto place-self-center lg:col-span-7 lg:order-1">
            <?php if (!empty($args['hero_heading'])) {
                get_template_part(slug: 'views/components/common/heading-1', args: [
                    'content' => $args['hero_heading'],
                    'styles' => 'text-gray-100 mb-6',
                ]);
            }
            if (!empty($args['hero_text'])) {
                get_template_part(slug: 'views/components/common/preamble', args: [
                    'content' => $args['hero_text'],
                    'styles' => 'text-gray-300 text-lg md:text-xl',
                ]);
            }
            ?>
            <?php if (!empty($args['hero_buttons'])): ?>
                <div class="flex flex-wrap gap-4">
                    <?php
                    foreach ($args['hero_buttons'] as $button) {
                        get_template_part(slug: 'views/components/common/button', args: [
                            'link_values' => $button['link'],
                            'button_style' => $button['button_style'],
                        ]);
                    }
                    ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
