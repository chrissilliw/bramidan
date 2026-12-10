<?php

/**
 * Section: Start page contact – team and HubSpot form (hard-coded content).
 * Design: "5 Kontakt + team + formulär" in the Bramidan design canvas; content as "Questions? Contact Us Today" on bramidanusa.com.
 * The form is the shared HubSpot component (views/components/bramidan/hubspot-form.php), not restyled.
 *
 * Form mode in the design panel:
 *   preview-light / preview-dark – static copy of the form's fields in a light or dark card, submits nothing
 *                                  (light is the default; safe for testing and client reviews)
 *   live – the real HubSpot form from bramidanusa.com in the light card; submissions go to Bramidan's HubSpot
 */

bd_panel_section('home-contact', __('Contact + team + form', 'pigment'), [
    [
        'key' => 'form',
        'label' => __('Form', 'pigment'),
        'default' => 'preview-light',
        'choices' => [
            'preview-light' => __('Preview, light card (submits nothing)', 'pigment'),
            'preview-dark' => __('Preview, dark card (submits nothing)', 'pigment'),
            'live' => __('Live HubSpot form (real submissions)', 'pigment'),
        ],
        'mode' => 'variant',
        'target' => '.js-contact-form',
    ],
    [
        'key' => 'photos',
        'label' => __('Staff photos', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-contact-photo',
        'show' => ['on'],
    ],
    [
        'key' => 'background',
        'label' => __('Section background', 'pigment'),
        'default' => 'surface',
        'choices' => ['surface' => __('Beige', 'pigment'), 'white' => __('White', 'pigment')],
        'swatches' => ['surface' => 'background:#f2ede5', 'white' => 'background:#fff'],
        'mode' => 'class',
        'classes' => ['surface' => 'bg-surface', 'white' => 'bg-white'],
    ],
]);

// Staff photos are not in the theme yet and load from bramidanusa.com
$remote = 'https://www.bramidanusa.com/wp-content/uploads/2025/03/';

$people = [
    [
        'name' => 'Kristian Buur',
        'title' => __('President', 'pigment'),
        'phone' => '312 261 6006',
        'email' => 'kbu@bramidan.com',
        'linkedin' => 'https://www.linkedin.com/in/kristian-buur-a333291/',
        'photo' => $remote . 'KBU_STAFFIMAGE_01_GB_Kristian-Buur-150x150.webp',
    ],
    [
        'name' => 'Emily May',
        'title' => __('Project Manager', 'pigment'),
        'phone' => '312 823 4251',
        'email' => 'ema@bramidan.com',
        'linkedin' => '',
        'photo' => $remote . 'EMA_STAFFIMAGE_01_GB_Emily-May-150x150.webp',
    ],
    [
        'name' => 'Jackie Dargavel',
        'title' => __('Director of National Accounts', 'pigment'),
        'phone' => '312 261 6006',
        'email' => 'jda@bramidan.com',
        'linkedin' => '',
        'photo' => $remote . 'JDA_STAFFIMAGE_01_GB_Jackie-Dargavel-150x150.webp',
    ],
];

$contact_link = 'inline-flex items-center gap-1.5 min-h-8 text-[15px] text-anthracite no-underline hover:text-accent-text hover:underline';
?>
<section <?php echo bd_panel_attrs('home-contact'); ?> data-opt-form="preview-light" class="bg-surface text-ink" aria-labelledby="home-contact-heading">
    <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-22 flex flex-col lg:flex-row gap-12 lg:gap-[72px]">

        <div class="lg:flex-[1_1_520px] min-w-0 flex flex-col gap-4">
            <p class="bd-eyebrow m-0"><?php esc_html_e('Fill in the form and we will contact you', 'pigment'); ?></p>
            <h2 id="home-contact-heading" class="bd-h2"><?php esc_html_e('Questions? Contact us today', 'pigment'); ?></h2>

            <h3 class="m-0 mt-4 pb-3 border-b border-border text-base font-bold"><?php esc_html_e('Sales', 'pigment'); ?></h3>
            <ul class="m-0 p-0 list-none flex flex-col">
                <?php foreach ($people as $person) : ?>
                    <li class="flex items-center gap-4 py-4 border-b border-border">
                        <img src="<?php echo esc_url($person['photo']); ?>" alt="" width="72" height="72" loading="lazy" class="js-contact-photo flex-none size-[72px] rounded-full object-cover bg-[#cac7c2]">
                        <div class="flex-1 min-w-0">
                            <p class="m-0 text-lg font-bold"><?php echo esc_html($person['name']); ?></p>
                            <p class="m-0 mt-0.5 mb-1.5 text-[15px] text-ink-muted"><?php echo esc_html($person['title']); ?></p>
                            <div class="flex flex-wrap gap-x-5 gap-y-1">
                                <a href="tel:<?php echo esc_attr(preg_replace('/\D/', '', $person['phone'])); ?>" class="<?php echo $contact_link; ?>">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"></path></svg>
                                    <?php echo esc_html($person['phone']); ?>
                                </a>
                                <a href="mailto:<?php echo esc_attr($person['email']); ?>" class="<?php echo $contact_link; ?>">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path></svg>
                                    <?php echo esc_html($person['email']); ?>
                                </a>
                            </div>
                        </div>
                        <?php if ($person['linkedin']) : ?>
                            <a href="<?php echo esc_url($person['linkedin']); ?>" class="flex-none grid place-items-center size-11 text-anthracite hover:text-accent-text" aria-label="<?php echo esc_attr(sprintf(__('%s on LinkedIn', 'pigment'), $person['name'])); ?>">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3h16a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zm3 7v8h2.5v-8zm1.25-4a1.4 1.4 0 1 0 0 2.8 1.4 1.4 0 0 0 0-2.8zM11 10v8h2.5v-4.2c0-1.1.6-1.8 1.5-1.8s1.3.6 1.3 1.8V18H19v-4.8c0-2.3-1.2-3.4-3-3.4a2.7 2.7 0 0 0-2.5 1.3V10z"></path></svg>
                            </a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="lg:flex-[1_1_440px] min-w-0">
            <div class="js-contact-form" data-variant="preview-light">
                <?php get_template_part('views/components/bramidan/hubspot-form', null, [
                    'heading' => __('Tell us what you need', 'pigment'),
                    'theme' => 'light',
                ]); ?>
            </div>
            <div class="js-contact-form" data-variant="preview-dark" hidden>
                <?php get_template_part('views/components/bramidan/hubspot-form', null, [
                    'heading' => __('Tell us what you need', 'pigment'),
                ]); ?>
            </div>
            <div class="js-contact-form" data-variant="live" hidden>
                <?php get_template_part('views/components/bramidan/hubspot-form', null, [
                    'heading' => __('Tell us what you need', 'pigment'),
                    'portal_id' => '147333314',
                    'form_id' => '12b7c2c9-e01d-4e63-a8e3-feeefb98134a',
                    'region' => 'eu1',
                    'embed' => 'v4',
                    'theme' => 'light',
                ]); ?>
            </div>
        </div>
    </div>
</section>
