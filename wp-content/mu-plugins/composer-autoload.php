<?php

/**
 * Plugin Name: Composer Autoload
 * Description: Loads the project root Composer autoloader.
 * Version: 1.0.0
 * Author: Pigment
 * Author URI: https://pigment.se/
 */

$autoload = ABSPATH . 'vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}
