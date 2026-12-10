<?php

/**
 * Component: Section heading (label, H2, intro text)
 *
 * @param string $args['eyebrow'] Label above the heading.
 * @param string $args['heading'] Heading text.
 * @param string $args['text'] Intro text.
 * @param string $args['tag'] Heading tag, default h2.
 * @param string $args['styles'] Extra wrapper classes.
 */
$args = wp_parse_args($args ?? [], ['eyebrow' => '', 'heading' => '', 'text' => '', 'tag' => 'h2', 'styles' => '']);
if (!$args['eyebrow'] && !$args['heading'] && !$args['text']) {
    return;
}
$tag = in_array($args['tag'], ['h1', 'h2', 'h3'], true) ? $args['tag'] : 'h2';
?>
<div class="<?php echo esc_attr(cn('flex flex-col gap-3.5 max-w-3xl', $args['styles'])); ?>">
    <?php if ($args['eyebrow']) : ?><p class="bd-eyebrow"><?php echo esc_html($args['eyebrow']); ?></p><?php endif; ?>
    <?php if ($args['heading']) : ?><<?php echo $tag; ?> class="bd-h2"><?php echo esc_html($args['heading']); ?></<?php echo $tag; ?>><?php endif; ?>
    <?php if ($args['text']) : ?><p class="bd-lead text-lg"><?php echo esc_html($args['text']); ?></p><?php endif; ?>
</div>
