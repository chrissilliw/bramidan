# Support Class

A simple PHP class for adding theme support in WordPress. This class is part of the App namespace and utilizes the singleton design pattern.


## Usage
To use this class, simply include it in your theme and call the `init` method in your theme's `functions.php` file:
```php
App\Support::init();
```


## Functionality
The start method adds the following theme supports:

* `menus`
* `post-thumbnails`
* `title-tag`
* `html5` with `script` and `style` elements
* password protected page form

By utilizing this class, you can easily add the necessary theme supports in a centralized and organized manner.

