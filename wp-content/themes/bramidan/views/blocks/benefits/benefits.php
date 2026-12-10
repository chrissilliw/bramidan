<?php

/**
 * Block: Benefit list (Design: 6 Fördelslista).
 */
if (empty($args) || empty($args['items'])) {
    return;
}
$args = wp_parse_args($args, ['heading' => '', 'text' => '', 'columns' => '3', 'items' => [], 'block_name' => '']);
$s = bd_settings($args);
$cols = $args['columns'] === '2' ? 'md:grid-cols-2' : 'md:grid-cols-2 lg:grid-cols-3';
?>
<section <?php echo $s['block_id'] ? 'id="' . esc_attr($s['block_id']) . '"' : ''; ?> data-block-name="<?php echo esc_attr($args['block_name']); ?>" class="<?php echo esc_attr($s['block_padding'] . ' ' . $s['background_color']); ?>">
    <div class="container flex flex-col gap-12">
        <?php get_template_part('views/components/bramidan/section-heading', null, ['heading' => $args['heading'], 'text' => $args['text']]); ?>
        <ul class="m-0 p-0 list-none grid gap-8 lg:gap-10 <?php echo esc_attr($cols); ?>">
            <?php foreach ($args['items'] as $item) : ?>
                <li class="flex gap-4.5 items-start pt-6 border-t border-border">
                    <span class="shrink-0 w-12 h-12 rounded-md bg-yellow-25 grid place-items-center" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#28313c" stroke-width="2.2"><path d="m5 12 5 5 9-10"></path></svg>
                    </span>
                    <div>
                        <h3 class="m-0 mb-1.5 text-[19px] leading-snug font-bold"><?php echo esc_html($item['title'] ?? ''); ?></h3>
                        <p class="m-0 text-base leading-relaxed text-ink-muted"><?php echo esc_html($item['text'] ?? ''); ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
