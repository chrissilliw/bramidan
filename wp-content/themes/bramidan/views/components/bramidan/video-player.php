<?php

/**
 * Component: Video with poster image and a white play icon.
 * Clicking the poster swaps it for the YouTube/Vimeo player (src/javascripts/global/video.js).
 *
 * @param array  $args['poster'] ACF image array.
 * @param string $args['poster_src'] Poster image URL, for hard-coded pages with theme images (used when no ACF poster).
 * @param string $args['url'] YouTube/Vimeo URL.
 * @param string $args['label'] Accessible name for the play button.
 * @param string $args['styles'] Classes for the wrapper (size, ratio, radius).
 * @param int    $args['icon_size'] Play icon size in px.
 * @param bool   $args['circle'] Put the play icon in a dark circle (for light posters).
 */
$args = wp_parse_args($args ?? [], ['poster' => [], 'poster_src' => '', 'url' => '', 'label' => __('Play video', 'pigment'), 'styles' => 'aspect-video', 'icon_size' => 72, 'circle' => false]);
$embed = bd_video_embed_url($args['url']);
?>
<div class="<?php echo esc_attr(cn('js-video relative overflow-hidden rounded-lg bg-anthracite', $args['styles'])); ?>" data-embed="<?php echo esc_url($embed); ?>">
    <?php if ($args['poster']) : ?>
        <?php echo bd_image($args['poster'], 'large', 'absolute inset-0 w-full h-full object-cover', ['alt' => '']); ?>
    <?php elseif ($args['poster_src']) : ?>
        <img src="<?php echo esc_url($args['poster_src']); ?>" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
    <?php endif; ?>
    <button type="button" class="js-video-play absolute inset-0 grid place-items-center w-full h-full cursor-pointer bg-transparent border-0 focus-visible:outline-2 focus-visible:outline-white focus-visible:-outline-offset-8" aria-label="<?php echo esc_attr($args['label']); ?>" <?php echo $embed ? '' : 'disabled'; ?>>
        <?php if ($args['circle']) : ?><span class="grid place-items-center size-14 lg:size-20 rounded-full bg-anthracite/70 pl-1"><?php endif; ?>
        <svg width="<?php echo (int) $args['icon_size']; ?>" height="<?php echo (int) $args['icon_size']; ?>" viewBox="0 0 24 24" fill="#ffffff" stroke="#ffffff" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="drop-shadow-[0_2px_8px_rgba(0,0,0,0.35)]"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"></path></svg>
        <?php if ($args['circle']) : ?></span><?php endif; ?>
    </button>
</div>
