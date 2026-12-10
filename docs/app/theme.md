# Theme Class
This code is a PHP class named `Theme` that provides a custom theme for a WordPress website. The class makes use of several WordPress actions and filters to modify the behavior and appearance of the site.


## Features
* Hides the WordPress admin bar when viewing the front-end of the site.
* Sanitizes the file names of uploaded files to remove special characters, convert non-English characters to their English equivalent, and add a random number to the end of the file name to ensure uniqueness.
* Adds custom styles and scripts to the site, including the `app.css` and `app.js` files, by reading the `manifest.json` file located in the theme's root directory.
* Removes default scripts from the site when not in the admin area.
* Preloads the theme's CSS, JavaScript and fonts files.


## Usage
To use this code, simply include the Theme class in your WordPress theme and call the `init` method. For example:
```php
App\Theme::init();
```


## Dependencies
This code makes use of the following dependencies:

- The `Helper` class from the `App\Core` namespace, which provides a set of utility functions.
