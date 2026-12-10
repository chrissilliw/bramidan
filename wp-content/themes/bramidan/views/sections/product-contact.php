<?php

/**
 * Section: Contact – team tabs and HubSpot form (hard-coded, Baler B3).
 * Not in the Figma design: people and layout as on the live B3 page (mapping file section 6.5).
 * Every "Ask for a quote" on the page links here (#sp-contact-on-product, the live page's anchor).
 * Tabs use the shared tabs script (src/javascripts/global/tabs.js), the form the shared HubSpot component.
 *
 * Form mode in the design panel (as on the start page):
 *   preview-dark / preview-light – static copy of the form's fields, submits nothing (dark is the default, as live)
 *   live – the real HubSpot form from the live B3 page; submissions go to Bramidan's HubSpot
 *
 * Staff photos: src/images/staff/ (from the live site, 150x150).
 */

bd_panel_section('product-contact', __('Product contact + form', 'pigment'), [
    [
        'key' => 'form',
        'label' => __('Form', 'pigment'),
        'default' => 'preview-dark',
        'choices' => [
            'preview-dark' => __('Preview, dark card (submits nothing)', 'pigment'),
            'preview-light' => __('Preview, light card (submits nothing)', 'pigment'),
            'live' => __('Live HubSpot form (real submissions)', 'pigment'),
        ],
        'mode' => 'variant',
        'target' => '.js-product-contact-form',
    ],
]);

$photos = get_template_directory_uri() . '/build/images/staff/';

$teams = [
    [
        'name' => __('Global sales', 'pigment'),
        'people' => [
            ['name' => 'Jørgen Lassen', 'title' => __('International Sales Director', 'pigment'), 'phone' => '+45 4027 9266', 'email' => 'jla@bramidan.dk', 'linkedin' => 'https://www.linkedin.com/in/jorgenlassen/', 'photo' => 'JLA_STAFFIMAGE_01_GB_Jorgen-Lassen-150x150.webp'],
            ['name' => 'Kent Petersen', 'title' => __('Area Sales Manager', 'pigment'), 'phone' => '+45 2020 3266', 'email' => 'kpe@bramidan.dk', 'linkedin' => 'https://www.linkedin.com/in/kent-petersen-1595619/', 'photo' => 'KPE_STAFFIMAGE_01_GB_Kent-Petersen-150x150.webp'],
            ['name' => 'Anders Christian Larsen', 'title' => __('Area Sales Manager', 'pigment'), 'phone' => '+45 2829 2682', 'email' => 'acl@bramidan.dk', 'linkedin' => 'https://www.linkedin.com/in/anders-christian-larsen/', 'photo' => 'ACL_STAFFIMAGE_01_GB_Anders-Christensen-Larsen-150x150.webp'],
            ['name' => 'Mette Ølgaard Højen', 'title' => __('Customer Service Manager', 'pigment'), 'phone' => '+45 7656 7209', 'email' => 'mon@bramidan.dk', 'linkedin' => 'https://www.linkedin.com/in/mette-%C3%B8lgaard-h%C3%B8jen-8605a79/', 'photo' => 'MON_STAFFIMAGE_01_GB_Mette-O-Hojen-150x150.webp'],
        ],
    ],
    [
        'name' => __('Global BRA-IN', 'pigment'),
        'people' => [
            ['name' => 'Jacob Bank', 'title' => __('Service Support Manager', 'pigment'), 'phone' => '+45 4139 0973', 'email' => 'jab@bramidan.dk', 'linkedin' => 'https://www.linkedin.com/in/mesterjacob', 'photo' => 'JAB_STAFFIMAGE_01_GB_Jakob-Bank-150x150.webp'],
        ],
    ],
];

$uid = 'product-contact';
$contact_link = 'inline-flex items-center gap-1.5 min-h-8 text-[15px] text-anthracite no-underline hover:text-accent-text hover:underline';
$form_heading = __('Please fill out your information below, and we’ll get back to you.', 'pigment');
?>
<section id="sp-contact-on-product" <?php echo bd_panel_attrs('product-contact'); ?> data-opt-form="preview-dark" class="bg-white text-ink scroll-mt-24" aria-labelledby="product-contact-heading">
    <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col gap-4">
        <p class="bd-eyebrow m-0"><?php esc_html_e('Fill in the form and we will contact you', 'pigment'); ?></p>
        <h2 id="product-contact-heading" class="bd-h2"><?php esc_html_e('Questions? Contact us today', 'pigment'); ?></h2>

        <div class="mt-2 flex flex-col lg:flex-row gap-12 lg:gap-[54px]">
            <div class="js-tabs lg:flex-[1_1_0] min-w-0 flex flex-col gap-2">
                <div role="tablist" class="flex gap-1 overflow-x-auto">
                    <?php foreach ($teams as $i => $team) : ?>
                        <button type="button" role="tab" id="<?php echo esc_attr("$uid-tab-$i"); ?>" aria-controls="<?php echo esc_attr("$uid-panel-$i"); ?>" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                            class="js-tab min-h-11 px-4 border-0 border-b-[3px] border-transparent bg-transparent font-semibold text-base text-ink-muted cursor-pointer whitespace-nowrap aria-selected:border-yellow aria-selected:font-extrabold aria-selected:text-ink"><?php echo esc_html($team['name']); ?></button>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($teams as $i => $team) : ?>
                    <ul role="tabpanel" id="<?php echo esc_attr("$uid-panel-$i"); ?>" aria-labelledby="<?php echo esc_attr("$uid-tab-$i"); ?>" class="js-tab-panel m-0 p-0 list-none flex flex-col gap-2" <?php echo $i === 0 ? '' : 'hidden'; ?>>
                        <?php foreach ($team['people'] as $person) : ?>
                            <li class="flex items-center gap-4 rounded-lg border-2 border-[#cac7c2] p-4 lg:px-[22px] lg:py-[20px]">
                                <img src="<?php echo esc_url($photos . $person['photo']); ?>" alt="" width="72" height="72" loading="lazy" class="flex-none size-[72px] rounded-full object-cover bg-[#cac7c2]">
                                <div class="flex-1 min-w-0">
                                    <p class="m-0 text-lg font-bold"><?php echo esc_html($person['name']); ?></p>
                                    <p class="m-0 mt-0.5 mb-1.5 text-[15px] text-ink-muted"><?php echo esc_html($person['title']); ?></p>
                                    <div class="flex flex-wrap gap-x-5 gap-y-1">
                                        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $person['phone'])); ?>" class="<?php echo $contact_link; ?>">
                                            <?php echo bd_icon('phone', ['size' => 16]); ?>
                                            <?php echo esc_html($person['phone']); ?>
                                        </a>
                                        <a href="mailto:<?php echo esc_attr($person['email']); ?>" class="<?php echo $contact_link; ?>">
                                            <?php echo bd_icon('mail', ['size' => 16]); ?>
                                            <?php echo esc_html($person['email']); ?>
                                        </a>
                                    </div>
                                </div>
                                <a href="<?php echo esc_url($person['linkedin']); ?>" target="_blank" rel="noopener" class="flex-none grid place-items-center size-11 text-anthracite hover:text-accent-text" aria-label="<?php echo esc_attr(sprintf(/* translators: %s: person's name */ __('%s on LinkedIn', 'pigment'), $person['name'])); ?>">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3h16a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zm3 7v8h2.5v-8zm1.25-4a1.4 1.4 0 1 0 0 2.8 1.4 1.4 0 0 0 0-2.8zM11 10v8h2.5v-4.2c0-1.1.6-1.8 1.5-1.8s1.3.6 1.3 1.8V18H19v-4.8c0-2.3-1.2-3.4-3-3.4a2.7 2.7 0 0 0-2.5 1.3V10z"></path></svg>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>

            <div class="lg:flex-[1_1_0] min-w-0 lg:mt-[41px]">
                <div class="js-product-contact-form" data-variant="preview-dark">
                    <?php get_template_part('views/components/bramidan/hubspot-form', null, ['heading' => $form_heading]); ?>
                </div>
                <div class="js-product-contact-form" data-variant="preview-light" hidden>
                    <?php get_template_part('views/components/bramidan/hubspot-form', null, ['heading' => $form_heading, 'theme' => 'light']); ?>
                </div>
                <div class="js-product-contact-form" data-variant="live" hidden>
                    <?php get_template_part('views/components/bramidan/hubspot-form', null, [
                        'heading' => $form_heading,
                        'portal_id' => '147333314',
                        'form_id' => 'b9edeaf0-4315-4e79-b3ea-eb3b2991e96e',
                        'region' => 'eu1',
                        'embed' => 'v4',
                        'theme' => 'light',
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</section>
