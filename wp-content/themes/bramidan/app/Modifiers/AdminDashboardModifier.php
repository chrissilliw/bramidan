<?php

namespace App\Modifiers;

/**
 * Customizes the WordPress admin dashboard.
 *
 * This class modifies the appearance and functionality of the WordPress
 * admin dashboard by:
 *
 * - Removing the default welcome panel and several default dashboard widgets.
 * - Adding custom styling to the admin dashboard.
 * - Displaying a custom welcome panel in the admin dashboard.
 */
class AdminDashboardModifier
{
    /**
     * @var AdminDashboardModifier|null The singleton instance of the AdminDashboardModifier class.
     */
    private static $instance;

    /**
     * Gets the singleton instance of the AdminDashboardModifier class.
     *
     * @return AdminDashboardModifier The singleton instance.
     */
    private static function instance(): AdminDashboardModifier
    {
        // Use the null coalescing operator to assign the singleton instance if it is not already set.
        return self::$instance ??= new static;
    }


    /**
     * Initialize the customization of the WordPress dashboard.
     * This function adds filters and actions to customize the WordPress dashboard.
     * It removes default widgets, adds custom styling, and displays a custom welcome message.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var AdminDashboardModifier $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        add_filter('admin_init', [$instance, 'removeDashboardWidget']);
        add_action('admin_enqueue_scripts', [$instance, 'dashBoardStyling']);
        add_filter('welcome_panel', [$instance, 'pigmentWelcome']);
    }


    /**
     * Custom welcome widget in admin dashboard
     */
    public static function pigmentWelcome()
    {
        $current_user = wp_get_current_user();
        $name = !empty($current_user->user_firstname) && $current_user->user_firstname != '' ? $current_user->user_firstname : '';

        echo <<<HTML
            <h1>Hello {$name}</h1>
            <p>We work continuously so that you can use this webpage as easy as possible. You can update text, images and documents on all pages by yourself.</p>
            <p>If you email <a href="mailto:support@pigment.se">support@pigment.se</a> our support team will get back to you shortly. If URGENT, write URGENT in the subject line.</p>
        HTML;
    }


    /**
     * Enqueues the custom WordPress admin stylesheet.
     * This function loads the 'custom_wp_admin_css' stylesheet for the WordPress
     * admin dashboard. This can be useful for customizing the appearance of the
     * dashboard or for optimizing performance by eliminating unnecessary styles.
     */
    public static function dashBoardStyling()
    {
        wp_enqueue_style('custom_wp_admin_css', get_template_directory_uri() . '/views/admin/custom-admin-styles.css', '', false, 'all');
    }


    /**
     * Removes various widgets from the WordPress dashboard.
     *
     * This function removes the default welcome panel and several meta box widgets from the WordPress dashboard.
     *
     * The removed widgets include:
     *
     * Incoming links
     * Plugins
     * Primary feed
     * Secondary feed
     * Quick press
     * Recent drafts
     * Recent comments
     * Right now
     * Activity
     * Yoast SEO dashboard overview
     * Site Health
     */
    public static function removeDashboardWidget()
    {
        /** Remove default welcome palen */
        remove_action('welcome_panel', 'wp_welcome_panel');

        /** Remove meta box widgets */
        remove_meta_box('dashboard_incoming_links', 'dashboard', 'normal');
        remove_meta_box('dashboard_plugins', 'dashboard', 'normal');
        remove_meta_box('dashboard_primary', 'dashboard', 'side');
        remove_meta_box('dashboard_secondary', 'dashboard', 'normal');
        remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
        remove_meta_box('dashboard_recent_drafts', 'dashboard', 'side');
        remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
        remove_meta_box('dashboard_right_now', 'dashboard', 'normal');
        remove_meta_box('dashboard_activity', 'dashboard', 'normal');
        remove_meta_box('wpseo-dashboard-overview', 'dashboard', 'side');
        remove_meta_box('dashboard_site_health', 'dashboard', 'normal');
    }
}
