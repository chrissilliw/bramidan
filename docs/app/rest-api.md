# RestApi Class

The `App\RestApi` class provides a simple interface for adding custom headers and registering routes for a REST API in a WordPress website.


## Usage
To use the `App\RestApi` class, you first need to include the class in your project and start it.

```php
App\RestApi::init();
```


## Adding Custom Headers
The `App\RestApi` class adds custom headers to the REST API response using the addCustomHeaders method. This method removes the default `rest_send_cors_headers` filter and adds its own custom header filter.

The custom header filter sets the Access-Control-Allow-Origin, Access-Control-Allow-Methods, Access-Control-Allow-Credentials, and Access-Control-Allow-Headers headers, allowing the REST API to be used from any domain. The allowed origins are defined by the `REST_ALLOWED_ORIGINS` constant.


## Registering REST API Routes
The `App\RestApi` class uses the Helper class to register REST API routes by loading classes from the RestRequests directory. This makes it easy to add new REST API routes to your WordPress website.


## Conclusion
The `App\RestApi` class provides a simple and flexible solution for adding custom headers and registering REST API routes in a WordPress website. By using the class, you can easily manage your REST API and make it more secure and efficient.


## Dependencies
This code makes use of the following dependencies:

- The `Helper` class from the `App\Core` namespace, which provides a set of utility functions.

