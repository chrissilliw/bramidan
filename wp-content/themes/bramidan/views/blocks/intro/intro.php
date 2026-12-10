<?php

/**
 * Block: Intro – heading and text in two columns, key figures and a lead-in box (Design: Intro A).
 */
if (empty($args)) {
    return;
}
$args = wp_parse_args($args, [
    'eyebrow' => '', 'heading' => '', 'text' => '', 'facts' => [],
    'sub_heading' => '', 'sub_text_left' => '', 'sub_text_right' => '', 'buttons' => [], 'block_name' => '',
]);
$s = bd_settings($args);
?>
<section <?php echo $s['block_id'] ? 'id="' . esc_attr($s['block_id']) . '"' : ''; ?> data-block-name="<?php echo esc_attr($args['block_name']); ?>" class="<?php echo esc_attr($s['block_padding'] . ' ' . $s['background_color']); ?>">
    <div class="container flex flex-col gap-14">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-20">
            <div class="lg:flex-[1_1_420px] flex flex-col gap-4">
                <?php if ($args['eyebrow']) : ?><p class="bd-eyebrow"><?php echo esc_html($args['eyebrow']); ?></p><?php endif; ?>
                <?php if ($args['heading']) : ?><h2 class="bd-h2"><?php echo esc_html($args['heading']); ?></h2><?php endif; ?>
            </div>
            <div class="lg:flex-[1.4_1_520px] flex flex-col gap-8">
                <?php if ($args['text']) : ?><p class="bd-text m-0"><?php echo nl2br(esc_html($args['text'])); ?></p><?php endif; ?>
                <?php if (!empty($args['facts'])) : ?>
                    <dl class="m-0 grid grid-cols-2 sm:grid-cols-<?php echo (int) min(4, count($args['facts'])); ?> gap-6 border-t border-border pt-6">
                        <?php foreach ($args['facts'] as $fact) : ?>
                            <div class="flex flex-col-reverse gap-1.5">
                                <dt class="text-[15px] text-ink-muted"><?php echo esc_html($fact['caption'] ?? ''); ?></dt>
                                <dd class="m-0 text-[40px] leading-none font-black italic"><?php echo esc_html($fact['value'] ?? ''); ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($args['sub_heading'] || $args['sub_text_left'] || $args['sub_text_right']) : ?>
            <div class="bg-surface rounded-lg p-7 md:p-10 flex flex-col gap-4">
                <?php if ($args['sub_heading']) : ?><h3 class="m-0 text-2xl md:text-[26px] leading-tight font-bold"><?php echo esc_html($args['sub_heading']); ?></h3><?php endif; ?>
                <div class="grid md:grid-cols-2 gap-3 md:gap-12 text-[17px] leading-relaxed text-ink-muted">
                    <?php if ($args['sub_text_left']) : ?><p class="m-0"><?php echo esc_html($args['sub_text_left']); ?></p><?php endif; ?>
                    <?php if ($args['sub_text_right']) : ?><p class="m-0"><?php echo esc_html($args['sub_text_right']); ?></p><?php endif; ?>
                </div>
                <?php get_template_part('views/components/bramidan/buttons', null, ['buttons' => $args['buttons'], 'styles' => 'pt-2']); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
