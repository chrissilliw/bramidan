<?php

/**
 * Component: Site footer (sitemap)
 * Modelled on the footer of the current site (bramidan.com): logo, company details, sitemap in four
 * columns, ISO certificates, social links, legal links and copyright. On mobile each sitemap group
 * folds out (details/summary); from 768px every group is open.
 *
 * Texts and links as on the current site. Links use the current site's paths (1:1 migration).
 * The ISO images and PDFs are still served from bramidan.com until we have the files.
 *
 * Script: src/javascripts/global/footer.js (keeps the groups open on desktop).
 * Styles: src/styles/footer.css (plain CSS, class prefix .bdf-).
 */

$link = static fn($path) => home_url($path);
$live_uploads = 'https://www.bramidan.com/wp-content/uploads/sites/3/2026/09/';

// Sitemap: columns of groups, each group a heading and [title, path] links
$columns = [
    [
        [
            'heading' => __('Products & services', 'pigment'),
            'links' => [
                [__('Vertical balers', 'pigment'), '/vertical-balers/'],
                [__('Cardboard balers', 'pigment'), '/cardboard-balers/'],
                [__('Horizontal balers', 'pigment'), '/horizontal-balers/'],
                [__('Compactors', 'pigment'), '/compactors/'],
                [__('BRA-IN monitoring system', 'pigment'), '/bra-in-monitoring-system/'],
                [__('Bramidan Certify', 'pigment'), '/certify/'],
            ],
        ],
    ],
    [
        [
            'heading' => __('Service & support', 'pigment'),
            'links' => [
                [__('Service & support', 'pigment'), '/service-and-support/'],
            ],
        ],
        [
            'heading' => __('Waste types', 'pigment'),
            'links' => [
                [__('Cardboard', 'pigment'), '/waste-types/cardboard/'],
                [__('Paper', 'pigment'), '/waste-types/baler-for-paper-waste/'],
                [__('Plastic', 'pigment'), '/waste-types/plastic-balers/'],
                [__('EPS/Foam', 'pigment'), '/waste-types/eps-baler/'],
                [__('Metal', 'pigment'), '/waste-types/baler-for-aluminium-cans-and-drums/'],
                [__('Textile', 'pigment'), '/waste-types/baler-for-textile-and-clothing/'],
                [__('Residual', 'pigment'), '/waste-types/residual-waste-compactors/'],
            ],
        ],
    ],
    [
        [
            'heading' => __('Industries', 'pigment'),
            'links' => [
                [__('Retail', 'pigment'), '/industries/retail/'],
                [__('Manufacturing & distribution', 'pigment'), '/industries/manufacturing-and-distribution/'],
                [__('Hotels & restaurants', 'pigment'), '/industries/hospitality/'],
                [__('Public sector', 'pigment'), '/industries/public/'],
                [__('Small & medium-sized businesses', 'pigment'), '/industries/small-and-medium-business/'],
                [__('Waste management & recycling', 'pigment'), '/industries/waste-management-and-recyclers/'],
            ],
        ],
        [
            'heading' => __('Insights', 'pigment'),
            'links' => [
                [__('News & articles', 'pigment'), '/articles/'],
                [__('Responsible waste handling', 'pigment'), '/sustainability/'],
                [__('Safety standards', 'pigment'), '/safety-standards/'],
                [__('References', 'pigment'), '/references/'],
                [__('FAQ', 'pigment'), '/faqs/'],
            ],
        ],
    ],
    [
        [
            'heading' => __('About us', 'pigment'),
            'links' => [
                [__('Bramidan Group', 'pigment'), '/about-us/bramidan-group/'],
                [__('Job & career', 'pigment'), '/about-us/career-and-jobs/'],
            ],
        ],
        [
            'heading' => __('Contact', 'pigment'),
            'links' => [
                [__('Headquarters', 'pigment'), '/headquarters/'],
                [__('Find authorised partners', 'pigment'), '/find-authorised-partners/'],
            ],
        ],
    ],
];

$certificates = [
    [
        'image' => $live_uploads . 'ISO-9001.jpg',
        'file' => $live_uploads . '300-0-002-UK_ISO9001_Certificate_DK020481_Bramidan.pdf',
        'alt' => __('Download the ISO 9001:2015 certificate', 'pigment'),
    ],
    [
        'image' => $live_uploads . 'ISO-14001.jpg',
        'file' => $live_uploads . '300-0-003-UK_ISO14001_Certificate_DK020482_-Bramidan.pdf',
        'alt' => __('Download the ISO 14001:2015 certificate', 'pigment'),
    ],
];

// No Bramidan icons for these yet: simple brand marks
$socials = [
    [
        'label' => 'LinkedIn',
        'url' => 'https://www.linkedin.com/company/bramidan-a-s/',
        'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13ZM7.12 20.45H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/></svg>',
    ],
    [
        'label' => 'Facebook',
        'url' => 'https://www.facebook.com/Bramidan/',
        'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.7 4.53-4.7 1.31 0 2.69.24 2.69.24v2.97h-1.51c-1.5 0-1.96.93-1.96 1.89v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.1 24 18.1 24 12.07Z"/></svg>',
    ],
    [
        'label' => 'YouTube',
        'url' => 'https://www.youtube.com/user/BramidanGroup',
        'svg' => '<svg width="30" height="22" viewBox="0 0 32 22" fill="currentColor" aria-hidden="true"><path d="M31.33 3.44A4.02 4.02 0 0 0 28.5.6C26.01 0 16 0 16 0S5.99 0 3.5.6A4.02 4.02 0 0 0 .67 3.44C0 5.94 0 11 0 11s0 5.06.67 7.56a4.02 4.02 0 0 0 2.83 2.84C5.99 22 16 22 16 22s10.01 0 12.5-.6a4.02 4.02 0 0 0 2.83-2.84C32 16.06 32 11 32 11s0-5.06-.67-7.56ZM12.73 15.71V6.29L21.09 11l-8.36 4.71Z"/></svg>',
    ],
];

$chevron = '<svg class="bdf-group__chevron" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>';
?>
<footer class="bdf bd-on-dark">
    <div class="container bdf__inner">
        <div class="bdf__brand">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="bdf__logo">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/build/images/brand/bramidan-logo-tagline-white.svg'); ?>" alt="<?php echo esc_attr__('Bramidan – Never worry about waste again', 'pigment'); ?>" width="782" height="225" loading="lazy">
            </a>
        </div>

        <div class="bdf__grid">
            <div class="bdf__company">
                <p class="bdf__company-name"><?php echo esc_html('Bramidan A/S'); ?></p>
                <p class="bdf__contact">
                    <a href="tel:+4575173266"><?php echo bd_icon('phone', ['size' => 16]); ?><span>+45 7517 3266</span></a>
                    <a href="mailto:bramidan@bramidan.dk"><?php echo bd_icon('mail', ['size' => 16]); ?><span>bramidan@bramidan.dk</span></a>
                </p>
                <p class="bdf__vat"><?php echo esc_html(sprintf(__('VAT. no. %s', 'pigment'), '82 116 117')); ?></p>
            </div>

            <?php foreach ($columns as $i => $groups) : ?>
                <div class="bdf__col">
                    <?php foreach ($groups as $group) : ?>
                        <details class="bdf-group js-footer-group" open>
                            <summary class="bdf-group__heading"><?php echo esc_html($group['heading']); ?><?php echo $chevron; ?></summary>
                            <ul class="bdf-group__links">
                                <?php foreach ($group['links'] as [$title, $path]) : ?>
                                    <li><a href="<?php echo esc_url($link($path)); ?>"><?php echo esc_html($title); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php endforeach; ?>

                    <?php if ($i === array_key_last($columns)) : ?>
                        <div class="bdf__certificates">
                            <p class="bdf__certificates-text"><?php esc_html_e('The quality and environmental management systems covering baler manufacturing at Bramidan A/S’s facility in Denmark are certified by Bureau Veritas to ISO 9001:2015 and ISO 14001:2015', 'pigment'); ?></p>
                            <div class="bdf__certificates-box">
                                <?php foreach ($certificates as $certificate) : ?>
                                    <a href="<?php echo esc_url($certificate['file']); ?>" target="_blank" rel="noopener">
                                        <img src="<?php echo esc_url($certificate['image']); ?>" alt="<?php echo esc_attr($certificate['alt']); ?>" width="489" height="244" loading="lazy">
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="container bdf__bottom">
        <ul class="bdf__socials">
            <?php foreach ($socials as $social) : ?>
                <li>
                    <a href="<?php echo esc_url($social['url']); ?>" target="_blank" rel="noopener nofollow" aria-label="<?php echo esc_attr(sprintf(__('Bramidan on %s (opens in a new tab)', 'pigment'), $social['label'])); ?>">
                        <?php echo $social['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG above ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <ul class="bdf__legal">
            <li><a href="<?php echo esc_url($link('/privacy-policy/')); ?>"><?php esc_html_e('Privacy policy', 'pigment'); ?></a></li>
            <li><a href="<?php echo esc_url($link('/whistleblower/')); ?>"><?php esc_html_e('Whistleblower', 'pigment'); ?></a></li>
        </ul>
        <p class="bdf__copyright">&copy; <?php echo esc_html(gmdate('Y')); ?> <?php echo esc_html('Bramidan Group'); ?></p>
    </div>
</footer>
