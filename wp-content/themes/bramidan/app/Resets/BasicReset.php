<?php

namespace App\Resets;

/**
 * Class BasicReset
 *
 * This class is responsible for resetting various basic WordPress settings and features.
 */
class BasicReset
{
    /**
     * @var BasicReset|null The singleton instance of the BasicReset class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the BasicReset class.
     *
     * @return BasicReset The singleton instance.
     */
    protected static function instance(): BasicReset
    {
        return self::$instance ??= new static;
    }

    /**
     * Initialize the reset process.
     *
     * This function adds/removes actions and filters, and initializes other reset classes.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var BasicReset $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        /** Add/remove actions: Add or remove print css and js */
        add_action('wp_print_styles', [$instance, 'deregisterStyles'], 100);
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');

        /** Close comments on the front-end */
        add_filter('comments_open', '__return_false', 20, 2);
        add_filter('pings_open', '__return_false', 20, 2);

        /** Hide existing comments */
        add_filter('comments_array', '__return_empty_array', 10, 2);

        /**
         * Remove Actions: Oembed links and js
         */
        remove_action('wp_head', 'wp_oembed_add_discovery_links', 10);
        remove_action('wp_head', 'wp_oembed_add_host_js');
    }

    /**
     * Dequeue default styles from WordPress.
     *
     * This function dequeues the 'global-styles' styles. This can be useful for optimizing
     * performance by eliminating unnecessary styles or for customizing the appearance of the
     * site by enqueuing custom styles instead.
     */
    public static function deregisterStyles()
    {
        wp_dequeue_style('global-styles');
    }
}
