<?php

namespace App\Modifiers;

/**
 * Customizes the placement of the Yoast SEO Meta Box.
 *
 * This class allows you to always place the Yoast SEO Meta Box to the bottom
 * of the editing screen for all post types.
 */
class YoastSeoModifier
{
    /**
     * @var YoastSeoModifier|null The singleton instance of the YoastSeoModifier class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the YoastSeoModifier class.
     *
     * @return YoastSeoModifier The singleton instance.
     */
    protected static function instance(): YoastSeoModifier
    {
        return self::$instance ??= new static;
    }


    /**
     * Initializes the customizations.
     *
     * This method adds the necessary action to control the placement of the Yoast SEO Meta Box.
     */
    public static function init()
    {
        /**
        * Get the singleton instance of the current class.
        *
        * @var YoastSeoModifier $instance The singleton instance of the current class.
        */
       $instance = static::instance();

        add_action('wpseo_metabox_prio', [$instance, 'addYoastToBottom']);
    }

    /**
     * Always place Yoast SEO Meta Box to bottom
     */
    public static function addYoastToBottom()
    {
        return 'low';
    }
}
