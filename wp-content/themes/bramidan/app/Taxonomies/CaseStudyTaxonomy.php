<?php

namespace App\Taxonomies;

use App\Core\PostType;
use App\PostTypes\CaseStudyPostType;

/**
 * A class representing the Fact Taxonomies in the App\Taxonomies namespace.
 * The class registers associated taxonomy with WordPress.
 */
class CaseStudyTaxonomy extends PostType
{
    const NAME  = 'case_study_category';
    const POST_TYPE = [CaseStudyPostType::NAME];

    /**
     * Initializes taxonomy.
     */
    public static function init()
    {
        static::registerTaxonomy(static::NAME, 'Category');
    }
}
