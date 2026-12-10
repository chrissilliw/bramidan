# RestRequest Class

This class is part of the App\Core namespace and is used to handle the REST API request structure.

## Properties

The following are the properties of the RestRequest class:

- `$namespace`: The namespace of the API.
- `$version`: The version of the API.
- `$route`: The requested route of the API.

## Methods

The following are the methods of the RestRequest class:

### `getNamespace()`

This method returns the namespace with the version, formatted as "{namespace}/{version}".

### `getVersion()`

This method returns the version in "v{version}" format.

### `getRoute()`

This method returns the requested route.

## Example

Here is an example of how to use the RestRequest class:

```php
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
```
