<?php

/**
 * Block: Contact – team tabs and HubSpot form (Design: 5 Kontakt).
 */
if (empty($args)) {
    return;
}
$args = wp_parse_args($args, [
    'eyebrow' => '', 'heading' => '', 'teams' => [], 'form_heading' => '',
    'hubspot_portal_id' => '', 'hubspot_form_id' => '', 'hubspot_region' => 'eu1', 'block_name' => '',
]);
$s = bd_settings($args);
$uid = wp_unique_id('team-');
?>
<section <?php echo $s['block_id'] ? 'id="' . esc_attr($s['block_id']) . '"' : ''; ?> data-block-name="<?php echo esc_attr($args['block_name']); ?>" class="<?php echo esc_attr($s['block_padding'] . ' ' . $s['background_color']); ?>">
    <div class="container flex flex-col lg:flex-row gap-12 lg:gap-18">
        <div class="lg:flex-[1_1_520px] flex flex-col gap-4.5 js-tabs">
            <?php if ($args['eyebrow']) : ?><p class="bd-eyebrow"><?php echo esc_html($args['eyebrow']); ?></p><?php endif; ?>
            <?php if ($args['heading']) : ?><h2 class="bd-h2"><?php echo esc_html($args['heading']); ?></h2><?php endif; ?>
            <?php if (!empty($args['teams'])) : ?>
                <div role="tablist" class="flex gap-7 border-b border-border mt-3 overflow-x-auto">
                    <?php foreach ($args['teams'] as $i => $team) : ?>
                        <button type="button" role="tab" id="<?php echo esc_attr("$uid-tab-$i"); ?>" aria-controls="<?php echo esc_attr("$uid-panel-$i"); ?>" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" class="js-tab min-h-11 px-1 border-0 border-b-[3px] border-transparent bg-transparent font-semibold text-base text-ink-muted cursor-pointer aria-selected:border-yellow aria-selected:text-ink whitespace-nowrap"><?php echo esc_html($team['team_name'] ?? ''); ?></button>
                    <?php endforeach; ?>
                </div>
                <?php foreach ($args['teams'] as $i => $team) : ?>
                    <ul role="tabpanel" id="<?php echo esc_attr("$uid-panel-$i"); ?>" aria-labelledby="<?php echo esc_attr("$uid-tab-$i"); ?>" class="js-tab-panel m-0 p-0 list-none" <?php echo $i === 0 ? '' : 'hidden'; ?>>
                        <?php foreach (($team['people'] ?? []) as $person) : ?>
                            <li class="flex gap-4 items-center py-4 border-b border-border">
                                <?php echo bd_image($person['photo'] ?? [], 'thumbnail', 'shrink-0 w-[72px] h-[72px] rounded-full object-cover', ['alt' => '']) ?: '<span class="shrink-0 w-[72px] h-[72px] rounded-full bg-silver-grey" aria-hidden="true"></span>'; ?>
                                <div class="grow min-w-0">
                                    <p class="m-0 text-lg font-bold"><?php echo esc_html($person['name'] ?? ''); ?></p>
                                    <p class="m-0 mb-1.5 text-[15px] text-ink-muted"><?php echo esc_html($person['title'] ?? ''); ?></p>
                                    <div class="flex flex-wrap gap-x-5 gap-y-1 text-[15px]">
                                        <?php if (!empty($person['phone'])) : ?><a class="min-h-8 inline-flex items-center hover:text-accent-text" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $person['phone'])); ?>"><?php echo esc_html($person['phone']); ?></a><?php endif; ?>
                                        <?php if (!empty($person['email'])) : ?><a class="min-h-8 inline-flex items-center hover:text-accent-text" href="mailto:<?php echo esc_attr($person['email']); ?>"><?php echo esc_html($person['email']); ?></a><?php endif; ?>
                                    </div>
                                </div>
                                <?php if (!empty($person['linkedin'])) : ?>
                                    <a href="<?php echo esc_url($person['linkedin']); ?>" target="_blank" rel="noopener" class="shrink-0 w-11 h-11 grid place-items-center" aria-label="<?php echo esc_attr(sprintf(__('%s on LinkedIn', 'pigment'), $person['name'] ?? '')); ?>">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3h16a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zm3 7v8h2.5v-8zm1.25-4a1.4 1.4 0 1 0 0 2.8 1.4 1.4 0 0 0 0-2.8zM11 10v8h2.5v-4.2c0-1.1.6-1.8 1.5-1.8s1.3.6 1.3 1.8V18H19v-4.8c0-2.3-1.2-3.4-3-3.4a2.7 2.7 0 0 0-2.5 1.3V10z"></path></svg>
                                    </a>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="lg:flex-[1_1_440px]">
            <?php get_template_part('views/components/bramidan/hubspot-form', null, [
                'heading' => $args['form_heading'],
                'portal_id' => $args['hubspot_portal_id'],
                'form_id' => $args['hubspot_form_id'],
                'region' => $args['hubspot_region'],
            ]); ?>
        </div>
    </div>
</section>
