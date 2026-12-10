<?php

namespace App\Services;

class TestService
{
    /**
     * @var TestService|null The singleton instance of the TestService class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the TestService class.
     *
     * @return TestService The singleton instance.
     */
    protected static function instance(): TestService
    {
        return self::$instance ??= new static;
    }

    /**
     * Initialize service actions here
     *
     * @return void
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var TestService $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        // this is test service
    }
}
