<?php

namespace App\Resets;

/**
 * Class RestReset
 *
 * This class is responsible for resetting the WordPress REST API.
 */
class RestReset
{
    /**
     * @var RestReset|null The singleton instance of the RestReset class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the RestReset class.
     *
     * @return RestReset The singleton instance.
     */
    protected static function instance(): RestReset
    {
        return self::$instance ??= new static;
    }

    /**
     * Initialize the reset process.
     *
     * This function removes actions that output REST API links in the WordPress head section.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var RestReset $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        remove_action('wp_head', 'rest_output_link_wp_head', 10);
        remove_action('wp_head', 'rest_output_link_header', 11, 0);
    }
}
