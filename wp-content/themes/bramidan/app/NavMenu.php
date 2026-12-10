<?php

namespace App;

/**
 * Customizes the creation of WordPress navigation menus.
 *
 * This class allows you to easily create and register new navigation menus for your theme.
 * Using this class you can  add menu at specific location and give them a description for better understanding.
 *
 */
class NavMenu
{
    /**
     * @var NavMenu|null The singleton instance of the NavMenu class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the NavMenu class.
     *
     * @return NavMenu The singleton instance.
     */
    protected static function instance(): NavMenu
    {
        return self::$instance ??= new static;
    }


    /**
     * Initializes the customizations.
     *
     * This method adds the necessary actions to create and register new navigation menus.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var NavMenu $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        $instance::addMenu('primary_menu', 'Primary Menu');
        $instance::addMenu('footer_menu', 'Footer Menu');
    }

    /**
     * Creates and registers a new navigation menu with a specific location and description.
     *
     * @param string $location The unique location identifier for the menu.
     * @param string $description The description for the menu, which will be displayed in the admin area.
     */
    public static function addMenu($location, $description)
    {
        register_nav_menu($location, $description);
    }
}
