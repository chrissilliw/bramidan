<?php

namespace App\Modifiers;

/**
 * Allow SVG uploads for WordPress.
 */
class AllowSVGUploadsModifier
{
    public static function init()
    {
        add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {
            global $wp_version;
            if ($wp_version !== '4.7.1') {
                return $data;
            }

            $filetype = wp_check_filetype($filename, $mimes);

            return [
                'ext'             => $filetype['ext'],
                'type'            => $filetype['type'],
                'proper_filename' => $data['proper_filename']
            ];
        }, 10, 4);

        add_filter('upload_mimes', function ($mimes) {
            $mimes['svg'] = 'image/svg+xml';
            return $mimes;
        });

        add_action('admin_head', function () {
            echo <<<HTML
             <style>
                 .media-icon img[src$=".svg"], img[src$=".svg"].attachment-post-thumbnail {
                     width: 100% !important;
                     height: auto !important;
                 }
             </style>
             HTML;
        });
    }
}
