<?php

namespace App;

use App\PluginSupports\Polylang;

class Support
{
    /**
     * @var Support|null The singleton instance of the Support class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the Support class.
     *
     * @return Support The singleton instance.
     */
    protected static function instance(): Support
    {
        return self::$instance ??= new static;
    }


    /**
     * Initialize Support Class
     *
     * @return void
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var Support $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        add_theme_support('menus');
        add_theme_support('post-thumbnails');
        add_theme_support('title-tag');
        add_theme_support('html5', ['script', 'style', 'caption']);
        add_action('template_redirect', [$instance, 'passwordProtectedTemplateRedirect']);
        add_action('init', [$instance, 'passwordProtectedPolylangStrings']);
    }


    /**
     * Redirect to password protected form if post/page are password protected
     *
     * @return void
     */
    public static function passwordProtectedTemplateRedirect()
    {
        if (post_password_required()) {
            require_once get_template_directory() . '/views/password-protected-form.php';
            exit;
        }
    }


    /**
     * Register polylang strings for password protected form
     *
     * @return void
     */
    public static function passwordProtectedPolylangStrings()
    {
        Polylang::pll_register_string('password_protected_heading', 'Vänligen ange lösenord för att komma åt innehållet på denna sida:', __('Password protected page', 'pigment'));
        Polylang::pll_register_string('password_protected_placeholder', 'Lösenord', __('Password protected page', 'pigment'));
        Polylang::pll_register_string('password_protected_button', 'Ange lösenord', __('Password protected page', 'pigment'));
    }
}
