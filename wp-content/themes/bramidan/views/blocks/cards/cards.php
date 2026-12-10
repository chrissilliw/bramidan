<?php

/**
 * Block: Cards – grid or carousel (Design: 4a Kortgrid, 4b Karusell).
 */
if (empty($args)) {
    return;
}
$args = wp_parse_args($args, ['display' => 'grid', 'columns' => '3', 'eyebrow' => '', 'heading' => '', 'text' => '', 'link' => [], 'cards' => [], 'block_name' => '']);
if (empty($args['cards'])) {
    return;
}
$s = bd_settings($args);
$carousel = $args['display'] === 'carousel';
$cols = ['2' => 'md:grid-cols-2', '3' => 'md:grid-cols-2 lg:grid-cols-3', '4' => 'md:grid-cols-2 lg:grid-cols-4'][$args['columns']] ?? 'md:grid-cols-3';
$arrow = '<svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>';
?>
<section <?php echo $s['block_id'] ? 'id="' . esc_attr($s['block_id']) . '"' : ''; ?> data-block-name="<?php echo esc_attr($args['block_name']); ?>" class="<?php echo esc_attr($s['block_padding'] . ' ' . $s['background_color']); ?> overflow-hidden">
    <div class="container flex flex-col gap-10 <?php echo $carousel ? 'js-carousel' : ''; ?>">
        <div class="flex flex-wrap gap-4 lg:gap-12 items-end justify-between">
            <?php get_template_part('views/components/bramidan/section-heading', null, ['eyebrow' => $args['eyebrow'], 'heading' => $args['heading'], 'text' => $args['text']]); ?>
            <div class="flex items-center gap-6">
                <?php if (!empty($args['link']['url'])) : ?>
                    <a href="<?php echo esc_url($args['link']['url']); ?>" class="bd-btn bd-btn--tertiary" target="<?php echo esc_attr($args['link']['target'] ?: '_self'); ?>"><?php echo esc_html($args['link']['title']); ?><?php echo $arrow; ?></a>
                <?php endif; ?>
                <?php if ($carousel) : ?>
                    <div class="flex gap-3">
                        <button type="button" class="js-carousel-button-prev w-[52px] h-[52px] rounded-md border-[1.5px] border-current grid place-items-center cursor-pointer bg-transparent disabled:opacity-35 disabled:cursor-default" aria-label="<?php esc_attr_e('Previous', 'pigment'); ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"></path></svg></button>
                        <button type="button" class="js-carousel-button-next w-[52px] h-[52px] rounded-md border-[1.5px] border-current grid place-items-center cursor-pointer bg-transparent disabled:opacity-35 disabled:cursor-default" aria-label="<?php esc_attr_e('Next', 'pigment'); ?>"><?php echo $arrow; ?></button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="<?php echo $carousel ? 'js-carousel-viewport overflow-visible' : ''; ?>">
            <ul class="m-0 p-0 list-none <?php echo $carousel ? 'flex gap-6' : 'grid gap-6 ' . $cols; ?>">
                <?php foreach ($args['cards'] as $card) :
                    $has_link = !empty($card['link']['url']);
                    $tag = $has_link ? 'a' : 'div';
                ?>
                    <li class="<?php echo $carousel ? 'shrink-0 basis-[82%] sm:basis-[48%] lg:basis-[min(30%,380px)]' : ''; ?>">
                        <<?php echo $tag; ?> <?php echo $has_link ? 'href="' . esc_url($card['link']['url']) . '"' : ''; ?> class="group h-full flex flex-col <?php echo $carousel ? 'gap-4' : 'border border-border rounded-lg overflow-hidden bg-white hover:border-anthracite text-ink'; ?>">
                            <?php echo bd_image($card['image'] ?? [], 'medium_large', $carousel ? 'w-full aspect-[4/5] object-cover rounded-lg' : 'w-full aspect-[4/3] object-cover'); ?>
                            <div class="<?php echo $carousel ? 'flex flex-col gap-2.5' : 'p-6 flex flex-col gap-2.5 grow'; ?>">
                                <?php if (!empty($card['label'])) : ?><p class="bd-eyebrow text-xs"><?php echo esc_html($card['label']); ?></p><?php endif; ?>
                                <?php if (!empty($card['title'])) : ?><h3 class="m-0 text-[22px] leading-tight font-bold"><?php echo esc_html($card['title']); ?></h3><?php endif; ?>
                                <?php if (!empty($card['text'])) : ?><p class="m-0 text-base leading-relaxed <?php echo $s['background_name'] === 'dark' && $carousel ? 'text-blue-25' : 'text-ink-muted'; ?>"><?php echo esc_html($card['text']); ?></p><?php endif; ?>
                                <?php if ($has_link && !$carousel) : ?>
                                    <span class="mt-auto pt-2 inline-flex items-center gap-2 font-bold"><?php echo esc_html($card['link']['title'] ?: __('Read more', 'pigment')); ?><?php echo $arrow; ?></span>
                                <?php endif; ?>
                            </div>
                        </<?php echo $tag; ?>>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
