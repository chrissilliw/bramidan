# Post Types

## Register custom posttypes
This class extends `App\Core\PostType` which scafolds basic arguments for posttypes and taxonomies.

Every `CustomPostType` class needs to extend `App\Core\PostType` class. We can extend and use predefined constants and methods in new post types.

Here is an example of registering new post type **FAQ** _(`app/PostTypes/FaqPostType.php`)_.

```PHP
<?php

namespace App\PostTypes;

use App\Core\PostType;

/**
 * A class representing the FAQ post type in the App\PostTypes namespace.
 * The class registers the FAQ post type and its associated taxonomy with WordPress.
 */
class FaqPostType extends PostType
{
    const NAME         = 'faq';
    const TITLE        = 'Faq';
    const MENU_ICON    = 'dashicons-editor-help';

    /**
     * Initializes the FAQ post type and its associated taxonomy.
     */
    public static function init()
    {
        static::registerPostType();
    }
}
```

We can customize every arguments for post type.

## List of constants:

* **`NAME`** - To define Name of Post Type or Taxonomy.
* **`MENU_ICON`** - To define icon for posttype.
* **`SLUG`** - To define slug of posttype or taxonomy.
* **`TITLE`** - To define title of posttype.
* **`TITLE_PLURAL`** - To define plural form of title for posttype.
* **`CAPABILITY_TYPE`** - To define posttype capability as `post` or `page`. Default is `post`.
* **`SUPPORTS`** - To define posttype supports like `title`, `content`, `author`, etc. Defaults is `['title']`.
* **`REWRITE_WITH_FRONT`** - To define rewrite `with_front` argument. Default is `true`
* **`PUBLIC`** - To define posttype public argument. Default is `true`
* **`PUBLICLY_QUERYABLE`** - To define posttype publicly queryable argument. Default is `true`
* **`SHOW_UI`** - To define posttype show ui argument. Default is `true`
* **`SHOW_IN_MENU`** - To define posttype show in menu argument. Default is `true`
* **`QUERY_VAR`** - To define posttype query var argument. Default is `true`
* **`HAS_ARCHIVE`** - To define posttype `has_archive` argument. Default is `false`
* **`HIERARCHICAL`** - To define posttype `hierarchical` argument. Default is `false`
* **`MENU_POSITION`** - To define posttype menu position argument. Default is `null`
* **`LABELS`** - To define custom lebels for posttype.
* **`POST_TYPE`** - To define posttype name for taxonomy. We can pass array of post types. Default is `[]`.
* **`SHOW_ADMIN_COLUMN`** - To define show in admin column for taxonomy.
