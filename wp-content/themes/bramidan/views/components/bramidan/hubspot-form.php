<?php

/**
 * Component: HubSpot form in a dark card.
 *
 * The form itself is HubSpot's embed and is not restyled (Bramidan design system, 4b Forms).
 * With no portal/form ID the component shows a static, non-submitting preview of the
 * current form so the design can be reviewed.
 *
 * @param string $args['heading'] Card heading.
 * @param string $args['portal_id'] HubSpot portal ID.
 * @param string $args['form_id'] HubSpot form ID.
 * @param string $args['region'] HubSpot region, e.g. eu1.
 * @param string $args['embed'] 'v4' (new forms, as on bramidanusa.com: hs-form-frame) or 'v2' (hbspt.forms.create).
 * @param string $args['theme'] 'dark' (anthracite card, default) or 'light' (white card with a yellow top edge).
 *        Use 'light' for a live v4 embed: its iframe can't be restyled and is made for a light background.
 * @param string $args['styles'] Extra wrapper classes.
 */
$args = wp_parse_args($args ?? [], ['heading' => '', 'portal_id' => '', 'form_id' => '', 'region' => 'eu1', 'embed' => 'v2', 'theme' => 'dark', 'styles' => '']);
$target = 'hs-form-' . wp_unique_id();
$light = $args['theme'] === 'light';
$input = $light
    ? 'w-full h-[50px] px-4 rounded-[5px] border border-[#c9c9c9] bg-white text-base text-anthracite placeholder:text-ink-muted focus:outline-none focus:border-anthracite focus:ring-2 focus:ring-yellow/40'
    : 'w-full h-[50px] px-4 rounded-[5px] border-0 bg-white text-base text-anthracite placeholder:text-anthracite-50';
$card = $light
    ? 'relative overflow-hidden rounded-lg bg-white text-ink border border-border shadow-[0_12px_40px_rgba(40,49,60,.08)] p-7 md:p-10 pt-9 md:pt-12 flex flex-col gap-5 before:absolute before:inset-x-0 before:top-0 before:h-1.5 before:bg-yellow'
    : 'bd-on-dark rounded-lg bg-anthracite text-white p-7 md:p-11 flex flex-col gap-5';
$check_link = $light ? 'text-anthracite underline' : 'text-white underline';
?>
<div class="<?php echo esc_attr(cn($card, $args['styles'])); ?>">
    <?php if ($args['heading']) : ?>
        <p class="m-0 mb-1 text-2xl md:text-[30px] leading-tight font-bold"><?php echo esc_html($args['heading']); ?></p>
    <?php endif; ?>

    <?php if ($args['portal_id'] && $args['form_id'] && $args['embed'] === 'v4') : ?>
        <div class="hs-form-frame" data-region="<?php echo esc_attr($args['region'] ?: 'eu1'); ?>" data-form-id="<?php echo esc_attr($args['form_id']); ?>" data-portal-id="<?php echo esc_attr($args['portal_id']); ?>"></div>
        <script src="https://js-<?php echo esc_attr($args['region'] ?: 'eu1'); ?>.hsforms.net/forms/embed/<?php echo esc_attr($args['portal_id']); ?>.js" defer></script>
    <?php elseif ($args['portal_id'] && $args['form_id']) : ?>
        <div id="<?php echo esc_attr($target); ?>"></div>
        <script charset="utf-8" src="https://js-<?php echo esc_attr($args['region'] ?: 'eu1'); ?>.hsforms.net/forms/embed/v2.js"></script>
        <script>
            hbspt.forms.create({
                region: <?php echo wp_json_encode($args['region'] ?: 'eu1'); ?>,
                portalId: <?php echo wp_json_encode((string) $args['portal_id']); ?>,
                formId: <?php echo wp_json_encode((string) $args['form_id']); ?>,
                target: <?php echo wp_json_encode('#' . $target); ?>
            });
        </script>
    <?php else : ?>
        <!-- Static preview of the HubSpot form. Add the portal and form ID in the block to embed the real form. -->
        <form class="flex flex-col gap-5" onsubmit="return false;" aria-label="<?php esc_attr_e('Contact form (preview)', 'pigment'); ?>">
            <input class="<?php echo esc_attr($input); ?>" type="text" placeholder="<?php esc_attr_e('Company *', 'pigment'); ?>" aria-label="<?php esc_attr_e('Company', 'pigment'); ?>">
            <div class="grid sm:grid-cols-2 gap-5">
                <input class="<?php echo esc_attr($input); ?>" type="text" placeholder="<?php esc_attr_e('Name *', 'pigment'); ?>" aria-label="<?php esc_attr_e('Name', 'pigment'); ?>">
                <input class="<?php echo esc_attr($input); ?>" type="tel" placeholder="<?php esc_attr_e('Phone *', 'pigment'); ?>" aria-label="<?php esc_attr_e('Phone', 'pigment'); ?>">
            </div>
            <input class="<?php echo esc_attr($input); ?>" type="email" placeholder="<?php esc_attr_e('Email *', 'pigment'); ?>" aria-label="<?php esc_attr_e('Email', 'pigment'); ?>">
            <textarea class="<?php echo esc_attr($input); ?> h-[105px] pt-3.5 resize-none" placeholder="<?php esc_attr_e('Message', 'pigment'); ?>" aria-label="<?php esc_attr_e('Message', 'pigment'); ?>"></textarea>
            <label class="flex gap-3.5 items-start text-[15px] leading-snug"><input type="checkbox" class="mt-0.5 w-[18px] h-[18px] accent-yellow"><span><?php esc_html_e("By submitting you accept Bramidan's", 'pigment'); ?> <a href="#" class="<?php echo esc_attr($check_link); ?>"><?php esc_html_e('privacy policy', 'pigment'); ?></a>.</span></label>
            <label class="flex gap-3.5 items-start text-[15px] leading-snug"><input type="checkbox" class="mt-0.5 w-[18px] h-[18px] accent-yellow"><span><?php esc_html_e('I agree to receive occasional marketing emails from Bramidan. Unsubscribe anytime.', 'pigment'); ?></span></label>
            <button type="submit" class="mt-4 w-full h-12 rounded-[5px] border-0 bg-yellow text-anthracite font-bold uppercase tracking-[0.02em] cursor-pointer"><?php esc_html_e('Submit', 'pigment'); ?></button>
        </form>
    <?php endif; ?>
</div>
