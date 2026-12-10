<?php
/**
 * Component: the two decorative squares from the new hero layout.
 */
?>
<span aria-hidden="true" class="pointer-events-none absolute hidden md:block w-[113px] h-[113px] <?php echo esc_attr($args['styles'] ?? ''); ?>">
    <span class="absolute top-0 left-0 w-[78px] h-[78px] bg-hero-squares"></span>
    <span class="absolute top-[78px] left-[78px] w-[35px] h-[35px] bg-hero-squares"></span>
</span>
