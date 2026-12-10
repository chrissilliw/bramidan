<?php

namespace App;

use App\Core\Helper;

/**
 * Class App
 *
 * The main class for initializing app level functions
 *
 * @package App
 * @since 1.0.0
 */
class App
{
    /**
     * @var App|null The singleton instance of the App class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the App class.
     *
     * @return App The singleton instance.
     */
    protected static function instance(): App
    {
        return self::$instance ??= new static;
    }

    /**
     * Initialize all app level functions
     *
     * This method initializes various classes using the `Helper` class.
     * It also sets up an action that initializes more classes after the theme has been set up.
     *
     * @return void
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var App $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        /** Load global utility functions early so they are available everywhere */
        Helper::loadUtilities();

        /** Initialize theme's core functionality using init hook */
        add_action('init', function () {
            /** Autoload classes */
            Helper::initClasses([
                'Theme',
                'Support',
                'NavMenu',
                'OptionPage',
            ]);

            /** Autoload classes inside directories */
            Helper::initClassesFromDirectory([
                'Resets',
                'Services',
                'PostTypes',
                'Taxonomies',
                'Modifiers',
                'AjaxRequests',
            ]);
        });

        /** Initialize all WP after setup theme completes */
        add_action('after_setup_theme', function () {
            Helper::initClasses([
                'Support',
                'NavMenu',
                'OptionPage',
            ]);
        });

        /** Initialize all rest routes inside rest_api_init hook */
        add_action('rest_api_init', function () {
            Helper::initClasses([
                'RestApi',
            ]);
        });
    }
}
