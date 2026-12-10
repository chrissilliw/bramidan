<?php

/**
 * Component: Social Sharing
 * This component is used for sharing current page to other social media handles.
 */

$args = wp_parse_args($args, [
    'styles' => '',
]);
$page_title = get_the_title();
$link = get_the_permalink();
$styles = cn('flex flex-col gap-y-4 md:gap-y-6', $args['styles']);

// Social networks
$social_sharer_links = [
    'x' => 'https://twitter.com/intent/tweet?url=' . urlencode($link) . '&text=' . urlencode($page_title),
    'linkedin' => 'https://www.linkedin.com/shareArticle?mini=true&url=' . urlencode($link) . '&title=' . urlencode($page_title),
    'facebook' => 'https://www.facebook.com/sharer.php?u=' . urlencode($link),
];
?>
<div class="<?php echo esc_attr($styles); ?>">
    <?php
    get_template_part('views/components/common/heading', null, [
        'content' => 'Share Post',
        'heading_level' => 'h3',
        'styles' => 'text-2xl mb-2',
    ]); ?>
    <ul class="flex flex-wrap gap-3.5 md:gap-x-5">
        <?php foreach ($social_sharer_links as $icon => $social_link) : ?>
            <li>
                <a href="<?php echo esc_url($social_link); ?>" class="flex items-center justify-center hover:opacity-80" target="_blank" rel="nofollow">
                    <span class="sr-only">Share post on <?php echo esc_html(ucfirst($icon)); ?></span>
                    <svg class="text-brand-cobalt-blue transition" width="26" height="26" aria-hidden="true">
                        <use href="#icon-<?php echo esc_attr($icon); ?>"></use>
                    </svg>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
