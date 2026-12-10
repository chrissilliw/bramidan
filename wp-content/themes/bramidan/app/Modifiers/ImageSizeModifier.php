<?php

namespace App\Modifiers;

/**
 * Custom image size class for WordPress.
 *
 * This class adds a custom image size, removes default image sizes, and adds
 * custom image size names to the default image size dropdown list in WordPress.
 *
 * It uses the Singleton trait to ensure that only one instance of the class is
 * created.
 */
class ImageSizeModifier
{
    /**
     * @var ImageSizeModifier|null The singleton instance of the ImageSizeModifier class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the ImageSizeModifier class.
     *
     * @return ImageSizeModifier The singleton instance.
     */
    protected static function instance(): ImageSizeModifier
    {
        return self::$instance ??= new static;
    }


    /**
     * Initialize the class and add filters.
     *
     * This method adds the custom image size, removes default image sizes, and
     * adds custom image size names to the default image size dropdown list.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var ImageSizeModifier $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        /**
         * Add custom image sizes, example:
         * add_image_size(string $name, int $width, int $height, bool|array $crop = false);
         */
        add_image_size('avatar', 32, 32, true);
        add_image_size('card-image', 358, 192, true);
        add_image_size('card-image-2x', 716, 384, true);
        add_image_size('team-image', 144, 144, true);
        add_image_size('team-image-2x', 288, 288, true);
        add_image_size('cta-image', 540, 540, true);
        add_image_size('cta-image-2x', 1080, 1080, true);
        add_image_size('background-image', 1400, 735, true);
        add_image_size('background-image-2x', 2800, 1470, true);
        add_image_size('hero-banner', 1440, 830, true);
        add_image_size('hero-banner-subpage', 1440, 650, true);

        /**
         * Remove Default Image Sizes
         * Uncomment to remove defautl image sizes
         */
        add_filter('intermediate_image_sizes_advanced', [$instance, 'removeDefaultImageSizes']);

        /** Add custom image sizes to show in admin choose size dropdown in upload media popup */
        add_filter('image_size_names_choose', [$instance, 'addCustomThumbnailNames']);

        /**
         * JPEG Image crop quality override for wp uploaded images
         * By default it is set to 84, update value as needed
         */
        add_filter('jpeg_quality', [$instance, 'setJpegQuality']);
        add_filter('wp_editor_set_quality', [$instance, 'setJpegQuality']);
    }


    /**
     * Add custom thumbnail image names to default image size dropdown list.
     *
     * This method adds custom image size names to the default image size dropdown
     * list in WordPress.
     *
     * @see https://developer.wordpress.org/reference/hooks/image_size_names_choose/
     * @param array $sizes The existing image size names.
     * @return array The modified image size names.
     */
    public static function addCustomThumbnailNames($sizes)
    {
        return array_merge($sizes, [
            'custom-size' => __('Custom Size'),
        ]);
    }


    /**
     * Remove default image sizes.
     *
     * This method removes default image sizes in WordPress.
     *
     * @param array $sizes The existing image sizes.
     * @return array The modified image sizes.
     */
    public static function removeDefaultImageSizes($sizes)
    {
        /* Default WordPress */
        unset($sizes['medium']);       // Remove Medium resolution (300 x 300 max height 300px)
        unset($sizes['medium_large']); // Remove Medium Large (added in WP 4.4) resolution (768 x 0 infinite height)
        unset($sizes['large']);        // Remove Large resolution (1024 x 1024 max height 1024px)
        unset($sizes['1536x1536']);    // Added in WP 5.3
        unset($sizes['2048x2048']);    // Added in WP 5.3

        return $sizes;
    }


    /**
     * Override the JPEG image crop quality for WordPress uploaded images.
     *
     * This function adds a filter to set the JPEG quality to 85% for all WordPress
     * uploaded images. This can be useful for optimizing image quality and
     * performance.
     */
    public static function setJpegQuality($arg)
    {
        return 85;
    }
}
