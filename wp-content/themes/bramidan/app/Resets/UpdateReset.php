<?php

namespace App\Resets;

/**
 * Class UpdateReset
 *
 * This class is responsible for resetting various update-related WordPress settings and features.
 */
class UpdateReset
{
    /**
     * @var UpdateReset|null The singleton instance of the UpdateReset class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the UpdateReset class.
     *
     * @return UpdateReset The singleton instance.
     */
    protected static function instance(): UpdateReset
    {
        return self::$instance ??= new static;
    }

    /**
     * Initialize the reset process.
     *
     * This function adds/removes actions and filters to disable automatic updates, hide update
     * notifications in the WordPress admin interface, and disable auto plugin updates.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var UpdateReset $instance The singleton instance of the current class.
         */
        $instance = static::instance();
        $hideUpdates = false;

        /**
         * Disable automatic updates
         * (This will block automatic updates for all plugins, themes and WP core)
         */
        add_filter('automatic_updater_disabled', '__return_true');

        if (!$hideUpdates) {
            return;
        }
        /**
         * Dev site config
         * Show the plugin update and WP update notifications only on DEV environment
         */

        if (!(defined('ENVIRONMENT') && ENVIRONMENT == 'DEV')) {
            add_action('admin_init', [$instance, 'hideWpAdminUpdates']);
            add_filter('pre_site_transient_update_core', [$instance, 'removeCoreUpdates']); // hide updates for WordPress itself
            add_filter('pre_site_transient_update_plugins', [$instance, 'removeCoreUpdates']); // hide updates for all plugins
            add_filter('site_transient_update_plugins', [$instance, 'removePluginsUpdateNotifications']);
            add_filter('pre_site_transient_update_themes', [$instance, 'removeCoreUpdates']); // hide updates for all themes
            add_filter('auto_update_plugin', '__return_false'); // disable auto plugin update

            remove_filter('admin_notices', 'update_nag', 3);
        }
    }

    /**
     * Hide the WP-update menu item from wp-admin.
     */
    public static function hideWpAdminUpdates()
    {
        remove_submenu_page('index.php', 'update-core.php');
    }

    /**
     * Remove update notifications for plugins.
     *
     * @param object $value The update notification data.
     * @return object The modified update notification data.
     */
    public static function removePluginsUpdateNotifications($value)
    {
        if (empty($value) || !is_object($value)) {
            return $value;
        }

        $value->response = [];

        return $value;
    }

    /**
     * Disable WordPress update notification.
     *
     * @return object The update notification data.
     */
    public static function removeCoreUpdates()
    {
        global $wp_version;

        return (object) [
            'last_checked' => time(),
            'version_checked' => $wp_version
        ];
    }
}
