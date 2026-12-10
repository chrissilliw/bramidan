<?php

/**
 * Block: Text (Design: 2 Text).
 */
if (empty($args)) {
    return;
}
$args = wp_parse_args($args, ['layout' => 'columns', 'eyebrow' => '', 'heading' => '', 'lead' => '', 'content' => '', 'buttons' => [], 'block_name' => '']);
$s = bd_settings($args);
$centered = $args['layout'] === 'centered';
?>
<section <?php echo $s['block_id'] ? 'id="' . esc_attr($s['block_id']) . '"' : ''; ?> data-block-name="<?php echo esc_attr($args['block_name']); ?>" class="<?php echo esc_attr($s['block_padding'] . ' ' . $s['background_color']); ?>">
    <div class="container <?php echo $centered ? 'max-w-[900px] text-center flex flex-col items-center gap-6' : 'flex flex-col lg:flex-row gap-10 lg:gap-20'; ?>">
        <div class="<?php echo $centered ? 'flex flex-col items-center gap-4' : 'lg:flex-[1_1_340px] flex flex-col gap-4'; ?>">
            <?php if ($args['eyebrow']) : ?><p class="bd-eyebrow"><?php echo esc_html($args['eyebrow']); ?></p><?php endif; ?>
            <?php if ($args['heading']) : ?><h2 class="bd-h2"><?php echo esc_html($args['heading']); ?></h2><?php endif; ?>
        </div>
        <div class="<?php echo $centered ? '' : 'lg:flex-[2_1_560px]'; ?> min-w-0">
            <?php if ($args['lead']) : ?><p class="m-0 mb-5 text-xl md:text-[22px] leading-snug"><?php echo esc_html($args['lead']); ?></p><?php endif; ?>
            <?php if ($args['content']) : ?>
                <div class="prose prose-lg max-w-none text-ink-muted prose-headings:text-ink prose-a:text-ink prose-a:decoration-yellow prose-a:decoration-2 prose-a:underline-offset-4 prose-th:bg-surface prose-th:px-4 prose-td:px-4 <?php echo $s['background_name'] === 'dark' ? 'prose-invert' : ''; ?>">
                    <?php echo wp_kses_post($args['content']); ?>
                </div>
            <?php endif; ?>
            <?php get_template_part('views/components/bramidan/buttons', null, ['buttons' => $args['buttons'], 'styles' => 'mt-8 ' . ($centered ? 'justify-center' : '')]); ?>
        </div>
    </div>
</section>
