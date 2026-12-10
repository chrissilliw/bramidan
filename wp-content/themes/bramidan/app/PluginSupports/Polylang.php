<?php

namespace App\PluginSupports;

class Polylang {
    /**
     * Check if plyland string translation function is available,
     * if not return plain string
     */
    public static function pll__($string)
    {
        if (function_exists('pll__')) {
            return pll__($string);
        }

        return $string;
    }


    /**
     * Check if polyland string registration function is available,
     * if not return null
     */
    public static function pll_register_string($name, $string, $group = 'polylang', $multiline = false) {
        if (function_exists('pll_register_string')) {
            return pll_register_string($name, $string, $group, $multiline);
        }

        return null;
    }
}
