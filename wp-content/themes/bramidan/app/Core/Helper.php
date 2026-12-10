<?php

namespace App\Core;

class Helper
{
    /**
     *
     * Initialize classes from a list of directories.
     *
     * @param array $directories Array of directory names.
     * @param string $parent_directory Parent directory name.
     *
     * @return void
     */
    public static function initClassesFromDirectory($directories, $parent_directory = 'app')
    {
        $classes = [];

        foreach ($directories as $directory) {
            // get all file names in directory
            $files = scandir(get_template_directory() . DIRECTORY_SEPARATOR . $parent_directory . DIRECTORY_SEPARATOR . $directory);

            // iterate through file names
            foreach ($files as $file) {
                // check if file is a PHP file
                if (pathinfo($file, PATHINFO_EXTENSION) == 'php') {
                    // get the class name
                    $classes[] = "{$directory}\\" . pathinfo($file, PATHINFO_FILENAME);
                }
            }
        }

        static::initClasses($classes);
    }


    /**
     * Initialize classes with init method
     *
     * @param array  $classes     Array of class names
     * @param string $namespace   Namespace of the classes
     *
     * @return void
     */
    public static function initClasses($classes, $namespace = 'App')
    {
        foreach ($classes as $class) {
            $class_name = "{$namespace}\\{$class}";

            if (class_exists($class_name) && method_exists($class_name, 'init')) {
                $class_name::init();
            }
        }
    }

    /**
     * Load utility function files from a directory.
     *
     * Utility files define global functions (not classes), so they cannot be
     * resolved by the App autoloader and must be required explicitly.
     *
     * @param string $directory Directory name relative to the app folder.
     * @param string $parent_directory Parent directory name.
     *
     * @return void
     */
    public static function loadUtilities($directory = 'Utilities', $parent_directory = 'app')
    {
        $path = get_template_directory() . DIRECTORY_SEPARATOR . $parent_directory . DIRECTORY_SEPARATOR . $directory;

        foreach (glob($path . DIRECTORY_SEPARATOR . '*.php') as $file) {
            require_once $file;
        }
    }


    /**
     * Returns the URL of an asset from the manifest.json file.
     *
     * @param string $asset_name The name of the asset to retrieve the URL for.
     *
     * @return string|false The URL of the asset if it exists, or false otherwise.
     */
    public static function assets(string $asset_name): string|false
    {
        $manifest_file = get_template_directory() . '/manifest.json';
        if (!file_exists($manifest_file)) {
            return false;
        }

        $manifest = json_decode(file_get_contents($manifest_file), true);

        // Split "app.css" into entry name ("app") and asset type ("css").
        $entry = pathinfo($asset_name, PATHINFO_FILENAME);
        $type  = pathinfo($asset_name, PATHINFO_EXTENSION);

        $files = $manifest['entries'][$entry]['initial'][$type] ?? [];
        if (empty($files)) {
            return false;
        }

        $asset_path = ltrim($files[0], '/');
        $file_path  = get_template_directory() . '/build/' . $asset_path;
        if (file_exists($file_path)) {
            // Append a cache-busting query so dev's unhashed filenames (and any
            // stale proxy/browser cache) always reflect the latest build.
            return get_template_directory_uri() . '/build/' . $asset_path . '?v=' . filemtime($file_path);
        }

        return false;
    }


    /**
     * Retrieve the font assets for the theme.
     *
     * @return array|bool An array of font asset URLs or false if the build fonts directory does not exist.
     */
    public static function themeFontAssets()
    {
        // Copied fonts are not listed in the Rsbuild manifest, so scan the
        // build fonts directory directly.
        $fonts_dir = get_template_directory() . '/build/fonts';
        if (!is_dir($fonts_dir)) {
            return false;
        }

        $fonts = glob($fonts_dir . '/*.woff2');
        if (empty($fonts)) {
            return [];
        }

        // Return theme-relative paths, e.g. "/build/fonts/OpenSans-Regular.woff2".
        return array_map(function ($font) {
            return str_replace(get_template_directory(), '', $font);
        }, $fonts);
    }

    /**
     * Returns the plural form of a singular word.
     *
     * This function converts a given singular word to its plural form by applying
     * common English language pluralization rules. If the word cannot be pluralized
     * in a regular way, the function will return null.
     *
     * Examples:
     * Helper::pluralize('dog');   // dogs
     * Helper::pluralize('cat');   // cats
     * Helper::pluralize('woman'); // women
     * Helper::pluralize('ox');    // oxen
     * Helper::pluralize('sheep'); // sheep (uncountable)
     * Helper::pluralize('money'); // money (uncountable)
     *
     * @param string $singular The singular word to be pluralized.
     *
     * @return string|null The plural form of the given word, or null if the word
     *                     cannot be pluralized in a regular way.
     */

    public static function pluralize(string $singular): string|null
    {
        $irregular = [
            'child' => 'children',
            'man' => 'men',
            'woman' => 'women',
            'person' => 'people',
            'foot' => 'feet',
            'tooth' => 'teeth',
            'mouse' => 'mice',
            'goose' => 'geese',
            'ox' => 'oxen',
            'sheep' => 'sheep',
            'deer' => 'deer'
        ];

        $plural = [
            '/(quiz)$/i' => '\1zes',
            '/^(ox)$/i' => '\1en',
            '/([m|l])ouse$/i' => '\1ice',
            '/(matr|vert|ind)ix|ex$/i' => '\1ices',
            '/(x|ch|ss|sh)$/i' => '\1es',
            '/([^aeiouy]|qu)y$/i' => '\1ies',
            '/(hive)$/i' => '\1s',
            '/(?:([^f])fe|([lr])f)$/i' => '\1\2ves',
            '/(shea|lea|loa|thie)f$/i' => '\1ves',
            '/sis$/i' => 'ses',
            '/([ti])um$/i' => '\1a',
            '/(tomat|potat|ech|her|vet)o$/i' => '\1oes',
            '/(bu)s$/i' => '\1ses',
            '/(alias)$/i' => '\1es',
            '/(octop)us$/i' => '\1i',
            '/(ax|test)is$/i' => '\1es',
            '/(us)$/i' => '\1es',
            '/s$/i' => 's',
            '/$/' => 's'
        ];

        $uncountable = ['equipment', 'information', 'rice', 'money', 'species', 'series', 'fish', 'sheep'];

        // Return the singular word if it is uncountable or already plural
        if (in_array(strtolower($singular), $uncountable) || substr($singular, -1) === 's') {
            return $singular;
        }

        // Check for irregular plurals
        if (isset($irregular[strtolower($singular)])) {
            return $irregular[strtolower($singular)];
        }

        // Apply the pluralization rules
        foreach ($plural as $rule => $replacement) {
            if (preg_match($rule, $singular)) {
                return preg_replace($rule, $replacement, $singular);
            }
        }

        // If all else fails, just add "s"
        return $singular . 's';
    }
}
