<footer class="bg-anthracite text-white bd-on-dark">
    <div class="container py-14 grid gap-10 md:grid-cols-[2fr_1fr_1fr_1fr]">
        <div class="flex flex-col gap-4">
            <?php get_template_part('views/components/common/site-logo', null, ['variant' => 'light']); ?>
            <p class="m-0 text-[15px] leading-relaxed text-white/80 max-w-xs"><?php esc_html_e('Never worry about waste again.', 'pigment'); ?></p>
        </div>
        <div>
            <h2 class="m-0 mb-4 text-sm font-bold uppercase tracking-[0.08em] text-yellow-50"><?php esc_html_e('Products', 'pigment'); ?></h2>
            <ul class="m-0 p-0 list-none flex flex-col gap-2 text-[15px] text-white/85">
                <li><a href="#" class="hover:text-white"><?php esc_html_e('Vertical balers', 'pigment'); ?></a></li>
                <li><a href="#" class="hover:text-white"><?php esc_html_e('Horizontal balers', 'pigment'); ?></a></li>
                <li><a href="#" class="hover:text-white"><?php esc_html_e('Compactors', 'pigment'); ?></a></li>
                <li><a href="#" class="hover:text-white"><?php esc_html_e('BRA-IN', 'pigment'); ?></a></li>
            </ul>
        </div>
        <div>
            <h2 class="m-0 mb-4 text-sm font-bold uppercase tracking-[0.08em] text-yellow-50"><?php esc_html_e('Service & support', 'pigment'); ?></h2>
            <ul class="m-0 p-0 list-none flex flex-col gap-2 text-[15px] text-white/85">
                <li><a href="#" class="hover:text-white"><?php esc_html_e('Spare parts', 'pigment'); ?></a></li>
                <li><a href="#" class="hover:text-white"><?php esc_html_e('Find authorised partner', 'pigment'); ?></a></li>
                <li><a href="#" class="hover:text-white"><?php esc_html_e('FAQ', 'pigment'); ?></a></li>
            </ul>
        </div>
        <div>
            <h2 class="m-0 mb-4 text-sm font-bold uppercase tracking-[0.08em] text-yellow-50"><?php esc_html_e('About us', 'pigment'); ?></h2>
            <ul class="m-0 p-0 list-none flex flex-col gap-2 text-[15px] text-white/85">
                <li><a href="#" class="hover:text-white"><?php esc_html_e('Bramidan Group', 'pigment'); ?></a></li>
                <li><a href="#" class="hover:text-white"><?php esc_html_e('Job & career', 'pigment'); ?></a></li>
                <li><a href="#" class="hover:text-white"><?php esc_html_e('Contact', 'pigment'); ?></a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="container py-5 text-[13px] text-white/70">&copy; <?php echo esc_html(get_bloginfo('name')); ?> <?php echo esc_html(date('Y')); ?></div>
    </div>
</footer>
<?php // Page Wrapper Ends Here
?>
<a class="skip-to-content right-0 bottom-0 bg-black text-white outline-white focus:outline-white focus-visible:outline-white active:outline-white" href="#page-header">Skip to navigation</a>
</div>
<?php get_template_part('views/components/design-panel'); ?>
<?php wp_footer(); ?>
</body>

</html>
