<?php

use App\ThemeHelper;

/**
 * Component: Heading 1
 * Checks if the $args array is empty.
 * If either condition is true, the function returns early.
 *
 * @param array $args The array of arguments.
 * @return void
 */

if (empty($args['content'])) {
    return;
}

/**
 * Parse the $args array, merge it with the default values, and assign it to $args.
 *
 * @param array $args The array of arguments.
 * @param array $args['styles'] The array of styles (css classes).
 * @param string $args['content'] The editor text.
 * @return void
 */


$args = wp_parse_args($args, [
    'styles' => '',
    'content' => '',
]);

// Base classes for the component (used as default styles)
$base_styles = [
    'prose overflow-hidden md:text-lg max-w-[inherit] text-black/50',
    'prose-lead:text-xl/[1.55] md:prose-lead:text-[1.375rem]/[1.55]',
    "[&>p.lead-small]:text-lg/[1.55]",
    'prose-lead:text-inherit prose-lead:font-medium',
    'prose-headings:font-bold prose-headings:text-inherit',
    'prose-h2:text-4xl prose-h2:text-inherit prose-h3:text-3xl prose-h3:text-inherit',
    'prose-h4:text-2xl prose-h4:text-inherit prose-h5:text-xl prose-h5:text-inherit',
    'prose-a:text-blue-600 prose-strong:text-inherit prose-em:text-inherit',
    'prose-ul:ps-10 prose-ol:ps-10',
    '[&>ul>li]:marker:content-none [&>ol>li]:marker:text-inherit',
    "prose-li:relative [&_li::before]:content-['_'] [&>ul>li:before]:absolute [&>ul>li:before]:-left-5 [&>ul>li:before]:top-2 [&>ul>li:before]:mt-px [&>ul>li:before]:w-[0.5625rem] [&>ul>li:before]:h-[0.5625rem] [&>ul>li:before]:rounded-full",
    '[&>ul>li:before]:bg-[#1ba17d]',
    'prose-blockquote:text-inherit',
];

// Merge base styles with custom styles, resolving Tailwind conflicts
$styles = cn($base_styles, $args['styles']);

// Allow safe iframe embeds (e.g. YouTube) which wp_kses_post strips by default.
$allowed_html = array_merge(wp_kses_allowed_html('post'), [
    'iframe' => [
        'src' => true,
        'width' => true,
        'height' => true,
        'title' => true,
        'frameborder' => true,
        'loading' => true,
        'allow' => true,
        'allowfullscreen' => true,
        'referrerpolicy' => true,
    ],
]);
?>

<div class="<?php echo esc_attr($styles); ?>" <?php echo isset($args['attributes']) ? ThemeHelper::attributeString($args['attributes']) : ''; ?>><?php echo wp_kses($args['content'], $allowed_html); ?></div>
