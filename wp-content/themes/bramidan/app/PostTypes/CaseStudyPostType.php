<?php

namespace App\PostTypes;

use App\Core\PostType;

/**
 * A class representing the Case Study post type in the App\PostTypes namespace.
 * The class registers the Case Study post type and its associated taxonomy with WordPress.
 */
class CaseStudyPostType extends PostType
{
    const NAME         = 'case_study';
    const TITLE        = 'Case Study';
    const MENU_ICON    = 'dashicons-editor-help';

    /**
     * Initializes the Case Study post type and its associated taxonomy.
     */
    public static function init()
    {
        static::registerPostType();
    }
}
