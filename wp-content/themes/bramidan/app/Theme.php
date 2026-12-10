<?php

namespace App;

use App\Core\Helper;

class Theme
{
    /**
     * @var Theme|null The singleton instance of the Theme class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the Theme class.
     *
     * @return Theme The singleton instance.
     */
    protected static function instance(): Theme
    {
        return self::$instance ??= new static;
    }


    /**
     * Initialize Theme Class
     *
     * @return void
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var Theme $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        // show_admin_bar(false);

        add_filter('wp_handle_upload_prefilter', [$instance, 'sanitizeFileName']);
        add_filter('style_loader_tag', [$instance, 'removeTypeAttribute'], 10, 2);
        add_filter('script_loader_tag', [$instance, 'removeTypeAttribute'], 10, 2);

        add_action('wp_enqueue_scripts', [$instance, 'addStyleAndScript']);
        add_action('wp_footer', [$instance, 'removeStyleAndScript']);
    }

    /**
     * Add custom styles and scripts to WordPress.
     *
     * This function reads a JSON file called 'manifest.json' located in the
     * theme's root directory to get the file paths for the custom 'app.js' and
     * 'app.css' files. It then enqueues these files using the WordPress function
     * `wp_enqueue_script()` and `wp_enqueue_style()`, respectively.
     */
    public static function addStyleAndScript()
    {
        $app_css = Helper::assets('app.css');
        $app_js = Helper::assets('app.js');

        // Enqueue JS
        wp_enqueue_script('app', $app_js, [], null, true);

        // Enqueue CSS
        // Epilogue (Bramidan design system font)
        wp_enqueue_style('bramidan-fonts', 'https://fonts.googleapis.com/css2?family=Epilogue:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,800;1,900&display=swap', [], null);

        wp_enqueue_style('app', $app_css, ['bramidan-fonts'], null, 'all');
    }


    /**
     * Remove default scripts from WordPress.
     *
     * This function dequeues the 'wp-polyfill', 'regenerator-runtime-js',
     * 'jquery-core-js', and 'jquery-migrate' scripts if the current page is not
     * in the admin area. This can be useful for optimizing performance by
     * eliminating unnecessary scripts on the front-end of the site.
     */
    public static function removeStyleAndScript()
    {
        /** Deregister scripts in frontend if admin not logged in */
        if (!is_admin()) {
            wp_deregister_script('wp-polyfill');
            wp_deregister_script('regenerator-runtime-js');
            wp_deregister_script('jquery-core-js');
            wp_deregister_script('jquery-migrate');
        }
    }



    /**
     * Preload Assets
     * Preloads theme CSS, JavaScript and fonts inside the head tag
     */
    public static function preloadAssets()
    {
        $app_css = Helper::assets('app.css');
        $app_js = Helper::assets('app.js');
        $fonts = Helper::themeFontAssets();

        // Preload CSS
        // Note: Helper::assets() already checks the file exists on disk before
        // returning a URL, so no further file_exists() check is needed here
        // (file_exists() on a URL string is unreliable and was previously
        // checking the wrong variable for the JS branch).
        if ($app_css) {
            echo "<link rel='preload' as='style' href='" . esc_url($app_css) . "'>";
        }

        // Preload JavaScript
        if ($app_js) {
            echo "<link rel='preload' as='script' href='" . esc_url($app_js) . "'>";
        }

        // Preload Fonts
        // Helper::themeFontAssets() already globs real files on disk, so each
        // entry is guaranteed to exist.
        foreach ($fonts as $font) {
            $font_url = get_template_directory_uri() . $font;
            echo "<link rel='preload' as='font' type='font/woff2' href='" . esc_url($font_url) . "' crossorigin>";
        }
    }



    /**
     * Normalize file names for WordPress uploads.
     *
     * This function filters the file name of uploaded files to remove special
     * characters, convert non-English characters to their English equivalent, and
     * replace spaces with hyphens. It also adds a random number to the end of the
     * file name to ensure that the file name is unique.
     *
     * @param array $file An array of data for a single file.
     * @return array An array of modified data for a single file.
     */
    public static function sanitizeFileName($file)
    {
        /** @var string */
        $filename = sanitize_file_name($file['name']);

        // Split the filename into a base and extension[s].
        $parts = explode('.', $filename);

        $filename  = array_shift($parts);
        $extension = array_pop($parts);

        // Remove special characters and convert non-English characters
        $filename = preg_replace('/[^\p{L}\p{N}-]/u', '', $filename);
        $filename = iconv('UTF-8', 'ASCII//TRANSLIT', $filename);

        // Replace spaces with hyphens and append the file extension
        $filename = str_replace(' ', '-', $filename);

        // Replace multiple hyphens with a single hyphen and append the file extension
        $filename = preg_replace('/-+/', '-', $filename);
        $filename .= ".{$extension}";

        $file['name'] = strtolower($filename);

        /** @return array */
        return $file;
    }



    /**
     * Removes type attribute from styles and script tags
     */
    public static function removeTypeAttribute($tag, $handle)
    {
        $tag = preg_replace("/type=['\"]text\/(javascript|css)['\"]/", '', $tag);
        return preg_replace('/\s+/', ' ', $tag);
    }
}
