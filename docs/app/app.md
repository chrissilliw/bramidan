# App Class
The `App` class is the main class for initializing app level functions in a PHP application. It uses the single `instance` to ensure that only one instance of the class is created.

It is used in functions.php to load all app related files and functionalities
```php
add_action('init', ['App\App', 'init']);
```


## Usage
To use the `App` class, you first need to include it in your PHP code:
```php
App\App::init();
```

This method initializes various classes using the `Helper` class and sets up an action that initializes more classes after the theme has been set up.


## Note
This is a high-level overview of the `App` class and its usage. For more detailed information, please refer to the class documentation and source code.


## Dependencies
This code makes use of the following dependencies:

- The `Helper` class from the `App\Core` namespace, which provides a set of utility functions.
