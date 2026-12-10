<?php

namespace App\Modifiers;

/**
 * Customizes the appearance of the WordPress login page.
 *
 * This class allows you to add a custom logo to the login page,
 * add custom CSS styles to the login page and
 * change the link of logo to your desired url.
 *
 */
class AdminLoginModifier
{
    /**
     * @var AdminLoginModifier|null The singleton instance of the AdminLoginModifier class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the AdminLoginModifier class.
     *
     * @return AdminLoginModifier The singleton instance.
     */
    protected static function instance(): AdminLoginModifier
    {
        return self::$instance ??= new static;
    }


    /**
     * Initializes the customizations.
     *
     * This method adds the necessary actions to customize the login page.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var AdminLoginModifier $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        add_action('login_head', [$instance, 'loginCustomLogo']);
        add_action('login_headerurl', [$instance, 'customLoginUrl']);
        add_action('login_enqueue_scripts', [$instance, 'customLoginCss']);
    }


    /**
     * Add a custom logo to the WordPress login page.
     *
     * This method adds a custom logo to the WordPress login page by injecting
     * custom css that changes the background image of the default logo.
     */
    public static function loginCustomLogo()
    {
        $logo_style = '<style type="text/css">';
        $logo_style .= 'h1 a {background-image: url(' . get_template_directory_uri() . '/views/admin/pigment_logo.png) !important;}';
        $logo_style .= '</style>';
        echo $logo_style;
    }


    /**
     * Add custom CSS styles to the WordPress login page
     *
     * This method adds a custom CSS stylesheet to the WordPress login page.
     * This stylesheet can be used to change the appearance of the login page.
     */
    public static function customLoginCss()
    {
        wp_enqueue_style('custom_login_css', get_template_directory_uri() . '/views/admin/custom-login-styles.css', '', false, 'all');
    }


    /**
     * Change the URL of the logo link on the WordPress login page.
     *
     * This method changes the URL of the logo link on the WordPress login page to the homepage of the site.
     * @return string URL of the website.
     */
    public static function customLoginUrl()
    {
        return site_url();
    }
}
