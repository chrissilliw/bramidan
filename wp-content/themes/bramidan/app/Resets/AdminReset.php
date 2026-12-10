<?php

namespace App\Resets;

/**
 * Class AdminReset
 *
 * This class is responsible for resetting various aspects of the WordPress admin interface.
 */
class AdminReset
{
    /**
     * @var AdminReset|null The singleton instance of the AdminReset class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the AdminReset class.
     *
     * @return AdminReset The singleton instance.
     */
    protected static function instance(): AdminReset
    {
        return self::$instance ??= new static;
    }


    /**
     * Initialize the reset process.
     *
     * This function removes the print scripts and styles for emojis, and adds actions to disable
     * and hide comments in the admin interface.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var AdminReset $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        /** Remoge pring style and scripts */
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('admin_print_styles', 'print_emoji_styles');

        /** Add actions: Disable and hide comments */
        add_action('admin_init', [$instance, 'disableCommentsPostType']);
        add_action('admin_menu', [$instance, 'removeCommentsMenu']);
        add_action('init', [$instance, 'removeCommentLinksFromAdmin']);
    }


    /**
     * Removes Comment Menu from admin menu
     */
    public static function removeCommentsMenu()
    {
        remove_menu_page('edit-comments.php');
    }


    /**
     * Remove comments links from admin bar
     */
    public static function removeCommentLinksFromAdmin()
    {
        if (is_admin_bar_showing()) {
            remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
        }

        // Remove comments metabox from dashboard
        remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

        // Remove comments post type from admin menu
        remove_menu_page('edit-comments.php');
    }


    /**
     * Redirect any user trying to access comments page
     */
    public static function disableCommentsPostType()
    {
        global $pagenow;

        /** Redirect any user trying to access comments page */
        if ($pagenow === 'edit-comments.php') {
            wp_redirect(admin_url());
            exit;
        }

        /** Disable support for comments and trackbacks in post types */
        remove_post_type_support('post', 'comments');
        remove_post_type_support('post', 'trackbacks');
    }
}
