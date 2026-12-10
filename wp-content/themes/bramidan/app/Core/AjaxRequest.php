<?php

namespace App\Core;

use Exception;

/**
 * Class AjaxRequest
 *
 * @package App\Core
 *
 * This class is used to handle Ajax Requests. It uses Singleton pattern to create an instance of itself.
 * The class is also responsible for checking user login status, providing methods to send JSON response and
 * verifying the nonce.
 */
class AjaxRequest
{
    protected static $wp;
    protected static $user;
    protected static $action;
    protected static $request;
    protected static $instance;
    protected static $nonce_key;
    protected static $public = true;
    protected static $nonce_field = 'security';

    /**
     * Create a new class instance.
     *
     * @return AjaxRequest
     */
    protected static function instance(): AjaxRequest
    {
        if (!isset($instance[static::class])) {
            $instance[static::class] = new static();
        }

        return $instance[static::class];
    }


    /**
     * Init the ajax request.
     *
     * @throws Exception if action is not provided
     */
    public static function init()
    {
        $instance = static::instance();

        if (!static::$action) {
            return throw new Exception("Please provide \"protected \$action='your-action-name'\"", 1);
        }

        static::$wp = $GLOBALS['wp'];
        static::$request = static::request();

        if (static::isLoggedIn()) {
            static::$user = wp_get_current_user();
        }

        add_action("wp_ajax_" . static::$action, [$instance, 'run']);

        if (static::$public) {
            add_action("wp_ajax_nopriv_" . static::$action, [$instance, 'run']);
        }
    }

    /**
     * Check if the user is logged in.
     *
     * @return bool
     */
    public static function isLoggedIn()
    {
        return is_user_logged_in();
    }

    /**
     * Return data as JSON.
     *
     * @param mixed $data
     */
    public static function return($data)
    {
        exit(wp_send_json($data));
    }

    /**
     * Return success data as JSON.
     *
     * @param mixed $data
     */
    public static function returnSuccess($data)
    {
        exit(wp_send_json_success($data));
    }

    /**
     * Return error data as JSON.
     *
     * @param mixed $data
     */
    public static function returnError($data)
    {
        exit(wp_send_json_error($data));
    }

    /**
     * Verify the nonce.
     * If invalid, return error with message.
     */
    public static function verifyNonce()
    {
        if (!check_ajax_referer(static::$nonce_key, static::$nonce_field, false)) {
            static::returnError([
                'message' => 'Your nonce is invalid.'
            ], 401);
        }
    }

    /**
     * Get the request data.
     *
     * @return array
     */
    public static function request()
    {
        return $_REQUEST;
    }

    /**
     * Check if a key exists in the request data.
     *
     * @param string $key
     * @return bool
     */
    public static function has($key)
    {
        return isset(static::$request[$key]);
    }

    /**
     * Get a value from the request data.
     *
     * @param string $key
     * @param mixed $default
     * @param bool $stripslashes
     * @return mixed
     */
    public static function get($key, $default = null, $stripslashes = true)
    {
        if (!static::has($key)) {
            return $default;
        }

        $value = static::$request[$key];
        return $stripslashes ? stripslashes($value) : $value;
    }
}
