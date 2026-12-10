<?php

namespace App\Core;

/**
 * Class RestRequest
 *
 * A class to handle the REST API request structure.
 *
 * @property string $namespace The namespace of the API.
 * @property string $version The version of the API.
 * @property string $route The requested route of the API.
 */
class RestRequest
{
    /**
     * @var RestRequest|null The singleton instance of the RestRequest class.
     */
    private static $instance;

    /**
     * The namespace of the API.
     *
     * @var string
     */
    public static $namespace = 'pigment';

    /**
     * The version of the API.
     *
     * @var string
     */
    public static $version = '1';

    /**
     * The requested route of the API.
     *
     * @var string
     */
    public static $route = '';

    /**
     * Gets the singleton instance of the RestRequest class.
     *
     * @return RestRequest The singleton instance.
     */
    protected static function instance(): RestRequest
    {
        return self::$instance ??= new static;
    }

    /**
     * Returns the namespace with the version.
     *
     * @return string The namespace and version formatted as "{namespace}/{version}"
     */
    public static function getNamespace()
    {
        /**
        * Get the singleton instance of the current class.
        *
        * @var RestRequest $instance The singleton instance of the current class.
        */
       $instance = static::instance();

        return "{$instance::$namespace}/{$instance::getVersion()}";
    }

    /**
     * Returns the version in "v{version}" format.
     *
     * @return string The version formatted as "v{version}"
     */
    public static function getVersion()
    {
        $instance = static::instance();

        return "v{$instance::$version}";
    }

    /**
     * Returns the requested route.
     *
     * @return string The requested route.
     */
    public static function getRoute()
    {
        $instance = static::instance();

        return $instance::$route;
    }
}
