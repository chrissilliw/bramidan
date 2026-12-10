<?php

/**
 * Block: FAQ accordion (Design: 8 FAQ). Uses <details>, so no JavaScript, and outputs FAQPage schema.
 */
if (empty($args) || empty($args['items'])) {
    return;
}
$args = wp_parse_args($args, ['heading' => '', 'text' => '', 'link' => [], 'items' => [], 'block_name' => '']);
$s = bd_settings($args);
$schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
?>
<section <?php echo $s['block_id'] ? 'id="' . esc_attr($s['block_id']) . '"' : ''; ?> data-block-name="<?php echo esc_attr($args['block_name']); ?>" class="<?php echo esc_attr($s['block_padding'] . ' ' . $s['background_color']); ?>">
    <div class="container flex flex-col lg:flex-row gap-10 lg:gap-20">
        <div class="lg:flex-[1_1_320px] flex flex-col gap-4 self-start">
            <?php if ($args['heading']) : ?><h2 class="bd-h2"><?php echo esc_html($args['heading']); ?></h2><?php endif; ?>
            <?php if ($args['text']) : ?><p class="bd-lead text-lg"><?php echo esc_html($args['text']); ?></p><?php endif; ?>
            <?php if (!empty($args['link']['url'])) : ?>
                <div class="pt-2"><?php get_template_part('views/components/common/button', null, ['link_values' => $args['link'], 'button_style' => 'secondary']); ?></div>
            <?php endif; ?>
        </div>
        <div class="lg:flex-[2_1_560px] border-t border-silver-grey">
            <?php foreach ($args['items'] as $i => $item) :
                $schema['mainEntity'][] = ['@type' => 'Question', 'name' => wp_strip_all_tags($item['question'] ?? ''), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => wp_strip_all_tags($item['answer'] ?? '')]];
            ?>
                <details class="group border-b border-silver-grey" <?php echo $i === 0 ? 'open' : ''; ?>>
                    <summary class="flex items-center justify-between gap-4 py-5 min-h-16 cursor-pointer list-none text-lg font-bold leading-snug [&::-webkit-details-marker]:hidden">
                        <span><?php echo esc_html($item['question'] ?? ''); ?></span>
                        <span aria-hidden="true" class="shrink-0 w-9 h-9 rounded-md grid place-items-center bg-white group-open:bg-yellow">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#28313c" stroke-width="2.2"><path class="group-open:hidden" d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                        </span>
                    </summary>
                    <div class="pb-6 pr-14 text-[17px] leading-relaxed text-ink-muted [&_p]:m-0 [&_p+p]:mt-3"><?php echo wp_kses_post($item['answer'] ?? ''); ?></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
    <script type="application/ld+json"><?php echo wp_json_encode($schema); ?></script>
</section>
