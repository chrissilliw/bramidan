<?php

namespace App\RestRequests;

use WP_Error;
use WP_REST_Server;
use WP_REST_Request;
use WP_REST_Response;
use App\Core\RestRequest;

class TestRestRequest extends RestRequest
{
  public static $route = 'test';

  /**
   * Register the routes for the objects of the controller.
   */
  public static function init()
  {
    /**
     * Get the singleton instance of the current class.
     *
     * @var TestRestRequest $instance The singleton instance of the current class.
     */
    $instance = static::instance();

    register_rest_route($instance::getNamespace(), $instance::getRoute(), [
      [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => [$instance, 'getTestResult'],
        'permission_callback' => [$instance, 'getTestPermissionsCheck'],
      ],
    ]);
  }


  /**
   * Get test request permission check
   *
   * @return bool
   */
  public static function getTestPermissionsCheck()
  {
    return true;
  }

  /**
   * Create one item from the collection
   *
   * @param WP_REST_Request $request Full data about the request.
   * @return WP_Error|WP_REST_Response
   */
  public static function getTestResult(WP_REST_Request $request)
  {
    $response = [
      'user' => get_current_user(),
      'message' => '✅ REST API Test Successful.'
    ];

    return new WP_REST_Response($response, 200);
  }
}
