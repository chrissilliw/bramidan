<?php

namespace App;

use App\Core\Helper;

class RestApi
{
  /**
   * @var RestApi|null The singleton instance of the RestApi class.
   */
  private static $instance;


  /**
   * Gets the singleton instance of the RestApi class.
   *
   * @return RestApi The singleton instance.
   */
  protected static function instance(): RestApi
  {
    return self::$instance ??= new static;
  }


  /**
   * Initialize RestApi
   *
   * @return void
   */
  public static function init()
  {
    /**
     * Get the singleton instance of the current class.
     *
     * @var RestApi $instance The singleton instance of the current class.
     */
    $instance = static::instance();

    $instance::addCustomHeaders();

    // Register Rest API routes
    Helper::initClassesFromDirectory(['RestRequests']);
  }


  public static function addCustomHeaders()
  {
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');

    add_filter('rest_pre_serve_request', function ($value) {
      $origin = get_http_origin();
      $host   = parse_url($origin, PHP_URL_HOST);

      $allowed_origins = defined('REST_ALLOWED_ORIGINS') ? REST_ALLOWED_ORIGINS : [];

      if ($host && in_array($host, $allowed_origins)) {
        header('Access-Control-Allow-Headers: Authorization, X-WP-Nonce,Content-Type, X-Requested-With');
        header('Access-Control-Allow-Origin: ' . esc_url_raw($origin));
        header('Access-Control-Allow-Methods: POST, GET, DELETE');
        header('Access-Control-Allow-Credentials: true');
      }

      return $value;
    }, 15);
  }
}
