<?php

namespace App\Resets;

/**
 * Class BlockEditorReset
 *
 * This class is responsible for resetting the WordPress block editor (Gutenberg).
 */
class BlockEditorReset
{
    /**
     * @var BlockEditorReset|null The singleton instance of the BlockEditorReset class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the BlockEditorReset class.
     *
     * @return BlockEditorReset The singleton instance.
     */
    protected static function instance(): BlockEditorReset
    {
        return self::$instance ??= new static;
    }

    public static $disable = true;

    /**
     * Initialize the reset process.
     *
     * This function adds filters to disable the block editor, removes filters that add support
     * for certain Gutenberg features, and dequeues default styles for the block editor.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var BlockEditorReset $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        if (static::$disable) {
            /** Add Filters: Disable gutenberg editor */
            add_filter('use_block_editor_for_post', '__return_false', 10);
            add_filter('use_block_editor_for_post_type', '__return_false', 10);

            /** Remove Filters: Remove WP Gutenberg Blocks duotone support */
            remove_filter('oembed_dataparse', 'wp_filter_oembed_result', 10);
            remove_filter('render_block', 'wp_render_duotone_support', 10);
            remove_filter('render_block', 'wp_restore_group_inner_container', 10);
            remove_filter('render_block', 'wp_render_layout_support_flag', 10);

            /** Remove Default Gutenberg Block Library CSS */
            wp_dequeue_style('wp-block-library');
            wp_dequeue_style('wp-block-library-theme');

            /** WooCommerce block CSS */
            wp_dequeue_style('wc-block-library');

            add_action('wp_print_styles', [$instance, 'deregisterStyles'], 100);
        }
    }


    /**
     * Dequeue default styles from WordPress.
     *
     * This function dequeues the 'wp-block-library' styles. This can be useful for optimizing
     * performance by eliminating unnecessary styles or for customizing the appearance of the site
     * by enqueuing custom styles instead.
     */
    public static function deregisterStyles()
    {
        wp_dequeue_style('wp-block-library');
    }
}
