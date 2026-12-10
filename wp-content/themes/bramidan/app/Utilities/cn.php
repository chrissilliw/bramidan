<?php

use TailwindMerge\TailwindMerge;

if (!function_exists('cn')) {
    /**
     * Merge classes with TailwindMerge
     *
     * @param string ...$classes
     * @return string
     */
    function cn(...$classes): string
    {
        static $tw = null;
        $tw ??= TailwindMerge::instance();
        return $tw->merge(...$classes);
    }
}
