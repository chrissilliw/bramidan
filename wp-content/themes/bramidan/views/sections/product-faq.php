<?php

/**
 * Section: FAQ (hard-coded, Baler B3).
 * Not in the Figma design: questions, answers and layout as on the live B3 page (mapping file section 6.4).
 * Beige band, questions in two columns of white cards that open in place (<details>, no script),
 * then a link to the FAQ universe. Marked up as schema.org FAQPage, as on the live page.
 */

$faqs = [
    [
        'q' => __('Is a baler noisy?', 'pigment'),
        'a' => '<p>' . esc_html__('Our balers are extremely silent. They are equipped with advanced state of the art power packs, which make them the most silent balers in the market. In general, our balers make the same noise as a printer or regular face to face conversation. This means that they can easily be placed close to work spaces without affecting the working environment negatively.', 'pigment') . '</p>',
    ],
    [
        'q' => __('How to get rid of empty shoe boxes that take up a lot of space?', 'pigment'),
        'a' => '<p>' . esc_html__('Our range of small footprint balers don’t take up a lot of space and you can easily throw whole shoe boxes and boxes from boots right in.', 'pigment') . '</p>'
            . '<p>' . esc_html__('You can find the dimensions of the filling openings of each baler under the product specifications.', 'pigment') . '</p>',
    ],
    [
        'q' => __('What size and weight are bales produced by a vertical baler?', 'pigment'),
        'a' => '<p>' . esc_html__('Vertical balers produce bales weighing from 25 to 650 kg, depending on the baler model, machine size and type of waste being compacted, such as cardboard or plastic.', 'pigment') . '</p>'
            . '<p>' . esc_html__('At Bramidan, bale weights vary across three vertical baler size categories:', 'pigment') . '</p>'
            . '<ul>'
            . '<li><strong>' . esc_html__('Small vertical balers: 30–100 kg for cardboard and 40–130 kg for plastic.', 'pigment') . '</strong> ' . esc_html__('The B3 and B4 baler models can also be set to produce lightweight bales of no more than 25–30 kg. Bales can easily be ejected onto a trolley for handling and transportation.', 'pigment') . '</li>'
            . '<li><strong>' . esc_html__('Medium-sized vertical balers: 200–350 kg for cardboard and 250–450 kg for plastic.', 'pigment') . '</strong> ' . esc_html__('Bales fit on a standard EUR pallet and can be handled using a pallet truck or forklift.', 'pigment') . '</li>'
            . '<li><strong>' . esc_html__('Large vertical balers: 375–600 kg for cardboard and 400–650 kg for plastic.', 'pigment') . '</strong> ' . esc_html__('The exact bale dimensions and weight depend on the vertical baler model and the material being compacted.', 'pigment') . '</li>'
            . '</ul>'
            . '<p>' . esc_html__('Consult the individual Bramidan baler specifications for exact bale dimensions.', 'pigment') . '</p>',
    ],
    [
        'q' => __('Can people under the age of 18 years operate your balers?', 'pigment'),
        'a' => '<p>' . esc_html__('All our machines can be operated by everyone – also people under the age of 18 years. However, you must be 18 years or older to empty machines larger than our B3. Due to the built-in safety mechanisms, it only requires a short instruction before all employees can operate the machine safely.', 'pigment') . '</p>',
    ],
    [
        'q' => __('Is a baler difficult to operate?', 'pigment'),
        'a' => '<p>' . esc_html__('No, our machines are very easy and simple to operate.', 'pigment') . '</p>'
            . '<p>' . esc_html__('Just press a single button to start the automatic press cycle and walk away. Use the threaded spindle to open the lower hatch when the bale is finished. With our unique pre-load strapping system, tying the bale is also a very simple manoeuvre.', 'pigment') . '</p>',
    ],
];

$chevron = '<svg class="flex-none size-5 transition-transform duration-200 group-open/faq:rotate-90 motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
?>
<section id="product-faq" class="bg-surface text-ink" aria-labelledby="product-faq-heading" itemscope itemtype="https://schema.org/FAQPage">
    <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col">
        <div class="flex items-baseline justify-between gap-4">
            <p class="bd-eyebrow m-0 !text-ink"><?php esc_html_e('FAQ', 'pigment'); ?></p>
            <p class="bd-eyebrow m-0"><?php esc_html_e('Vertical baler B3', 'pigment'); ?></p>
        </div>
        <h2 id="product-faq-heading" class="bd-h2 mt-2"><?php esc_html_e('Most Common Questions & Answers', 'pigment'); ?></h2>

        <div class="mt-6 lg:mt-8 grid md:grid-cols-2 gap-x-10 lg:gap-x-[135px] gap-y-4 lg:gap-y-5 items-start">
            <?php foreach ($faqs as $faq) : ?>
                <details class="group/faq rounded-lg bg-white" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                    <summary class="flex items-center justify-between gap-4 min-h-[55px] px-4 py-3.5 cursor-pointer list-none [&::-webkit-details-marker]:hidden font-semibold text-base leading-snug rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-anthracite">
                        <span itemprop="name"><?php echo esc_html($faq['q']); ?></span>
                        <?php echo $chevron; ?>
                    </summary>
                    <div class="px-4 pb-5 pt-1 text-base leading-relaxed [&_p]:m-0 [&_p+p]:mt-3 [&_ul]:my-3 [&_ul]:pl-5 [&_ul]:list-disc [&_li+li]:mt-2" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                        <div itemprop="text"><?php echo wp_kses_post($faq['a']); ?></div>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>

        <p class="m-0 mt-10 lg:mt-12 text-lg md:text-xl lg:text-[22px] font-bold leading-snug"><?php esc_html_e('Did you find an answer to your questions? If not visit our FAQ universe.', 'pigment'); ?></p>
        <a href="https://www.bramidan.com/faqs/" class="bd-btn bd-btn--secondary self-start mt-4"><?php esc_html_e('Explore FAQ', 'pigment'); ?></a>
    </div>
</section>
