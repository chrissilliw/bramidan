<?php

namespace App;

/**
 * Customizes the creation of an options page using Advanced Custom Fields (ACF) plugin.
 *
 * This class allows you to easily create an options page for your theme using the ACF plugin.
 * It creates a page called Site Settings in the WordPress dashboard where you can add fields to store options for your theme
 * If ACF is not installed or active this code will not run.
 *
 */
class OptionPage
{
    /**
     * @var OptionPage|null The singleton instance of the OptionPage class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the OptionPage class.
     *
     * @return OptionPage The singleton instance.
     */
    protected static function instance(): OptionPage
    {
        return self::$instance ??= new static;
    }


    /**
     * Initializes the customizations.
     *
     * This method adds the necessary actions to create an options page using the ACF plugin
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var OptionPage $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        if (function_exists('acf_add_options_page')) {
            $instance::addSiteSetting();
        }
    }

    /**
     * Adds an option page called Site Settings in the WordPress dashboard
     * by using the `acf_add_options_page` function provided by the ACF plugin.
     */
    public static function addSiteSetting()
    {
        acf_add_options_page(array(
            'page_title' => 'Site Settings',
            'menu_title' => 'Site Settings',
            'menu_slug'  => 'site-settings',
            'redirect'   => false,
        ));
    }
}
