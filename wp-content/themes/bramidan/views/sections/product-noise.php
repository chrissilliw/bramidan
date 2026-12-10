<?php

/**
 * Section: Our quiet machines mean a safer working environment (hard-coded, Baler B3).
 * Not in the Figma design: text and graphic as on the live B3 page (mapping file section 6.2).
 * The hero's "Only 60–65 dB" badge links here (#product-noise).
 *
 * Graphic: a noise scale in six columns (five comparisons plus the B3 in the middle). Each comparison
 * has a cream circle with its dB level on a line, higher the louder it is, over the live page's wave
 * background. Screen readers get the same comparison as a plain list instead.
 *
 * The images (wave background, scale, icons, B3 render) are the live site's own, saved in
 * src/images/product/noise/.
 */

$img = get_template_directory_uri() . '/build/images/product/noise/';
$wave = $img . 'noise-wave.svg';
$baler = $img . 'B3-baler-render-800x800.webp';

// top: where the circle sits in the graphic (0% = top, the loudest)
$levels = [
    ['db' => '30dB', 'label' => __('Whisper', 'pigment'), 'icon' => 'Icon-noise-level-whisper.svg', 'top' => '63%'],
    ['db' => '50dB', 'label' => __('Refrigerator', 'pigment'), 'icon' => 'Icon-noise-level-fridge.svg', 'top' => '45%'],
    'b3',
    ['db' => '75dB', 'label' => __('Other balers', 'pigment'), 'icon' => 'Icon-noise-level-other-balers.svg', 'top' => '25%'],
    ['db' => '100dB', 'label' => __('Cars on highway', 'pigment'), 'icon' => 'Icon-noise-level-cars-on-highway.svg', 'top' => '15%'],
    ['db' => '160dB', 'label' => __('Turbojet engine', 'pigment'), 'icon' => 'Icon-noise-level-jet-engine.svg', 'top' => '0%'],
];
$b3_level = __('60-65 dB', 'pigment');
?>
<section id="product-noise" class="bg-white text-ink scroll-mt-24" aria-labelledby="product-noise-heading">
    <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col">
        <h2 id="product-noise-heading" class="bd-h2"><?php esc_html_e('Our quiet machines mean a safer working environment', 'pigment'); ?></h2>
        <p class="m-0 mt-4 lg:mt-6 max-w-[1280px] text-lg md:text-xl lg:text-[22px] font-medium leading-snug"><?php esc_html_e('Most balers operate at a noise level of around 70-80 dB.', 'pigment'); ?></p>
        <p class="m-0 mt-4 max-w-[1280px] text-base lg:text-lg leading-relaxed">
            <?php
            printf(
                /* translators: %s: link to the balers page */
                esc_html__('Bramidan %s are a much quieter alternative. To put this into perspective, a 10 dB reduction makes a significant difference – comparable to moving from the noise of a busy street to the calm of a quiet office. A lower noise level plays a crucial role in creating a safer and more comfortable working environment.', 'pigment'),
                '<a class="bd-link-underline text-inherit" href="https://www.bramidan.com/vertical-balers/">' . esc_html__('balers', 'pigment') . '</a>'
            );
            ?>
        </p>

        <?php // The same comparison for screen readers ?>
        <ul class="sr-only">
            <?php foreach ($levels as $level) : ?>
                <?php if ($level === 'b3') : ?>
                    <li><?php echo esc_html(sprintf(/* translators: %s: noise level */ __('Bramidan B3: %s', 'pigment'), $b3_level)); ?></li>
                <?php else : ?>
                    <li><?php echo esc_html($level['label'] . ': ' . $level['db']); ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>

        <div class="mt-12 lg:mt-24" aria-hidden="true">
            <?php // Circles and lines over the wave background ?>
            <div class="relative grid grid-cols-6 h-[200px] lg:h-[500px] bg-no-repeat bg-cover bg-[position:50%_100%]" style="background-image:url('<?php echo esc_url($wave); ?>')">
                <?php foreach ($levels as $level) : ?>
                    <?php if ($level === 'b3') : ?>
                        <div class="relative">
                            <img src="<?php echo esc_url($baler); ?>" alt="" width="800" height="800" loading="lazy"
                                class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[100px] lg:w-[350px] max-w-none h-auto">
                        </div>
                    <?php else : ?>
                        <div class="relative" style="--top:<?php echo esc_attr($level['top']); ?>">
                            <span class="absolute left-1/2 w-px bg-[#fef6e8] top-[calc(var(--top)+20px)] lg:top-[calc(var(--top)+37px)] bottom-[3px] lg:bottom-[7px]"></span>
                            <span class="absolute left-1/2 bottom-0 -translate-x-1/2 size-[7px] lg:size-[15px] rounded-full bg-[#fef6e8]"></span>
                            <span class="absolute left-1/2 top-[var(--top)] -translate-x-1/2 grid place-items-center size-10 lg:size-[75px] rounded-full bg-[#fef6e8] text-[11px] lg:text-lg font-semibold text-black"><?php echo esc_html($level['db']); ?></span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <img src="<?php echo esc_url($img . 'noise-scale.svg'); ?>" alt="" class="block w-full h-[5px] lg:h-[18px] object-cover object-left" loading="lazy">

            <?php // Icon and label under each column ?>
            <div class="grid grid-cols-6 pt-1 lg:pt-0.5">
                <?php foreach ($levels as $level) : ?>
                    <?php if ($level === 'b3') : ?>
                        <div class="flex flex-col items-center text-center">
                            <span class="text-sm lg:text-[22px] font-bold leading-tight"><?php esc_html_e('B3', 'pigment'); ?></span>
                            <span class="text-xs lg:text-[32px] font-semibold leading-tight whitespace-nowrap"><?php echo esc_html($b3_level); ?></span>
                        </div>
                    <?php else : ?>
                        <div class="flex flex-col items-center text-center gap-1 lg:gap-2.5">
                            <img src="<?php echo esc_url($img . $level['icon']); ?>" alt="" class="block size-[29px] lg:size-[54px]" loading="lazy">
                            <span class="text-[11px] lg:text-sm leading-snug"><?php echo esc_html($level['label']); ?></span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
