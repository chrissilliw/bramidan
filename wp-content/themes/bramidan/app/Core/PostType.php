<?php

namespace App\Core;

class PostType
{
    const NAME               = '';
    const MENU_ICON          = '';
    const SLUG               = '';
    const TITLE              = '';
    const TITLE_PLURAL       = '';
    const CAPABILITY_TYPE    = 'post';
    const SUPPORTS           = ['title'];
    const REWRITE_WITH_FRONT = true;
    const PUBLIC             = true;
    const PUBLICLY_QUERYABLE = true;
    const SHOW_UI            = true;
    const SHOW_IN_MENU       = true;
    const QUERY_VAR          = true;
    const HAS_ARCHIVE        = false;
    const HIERARCHICAL       = false;
    const MENU_POSITION      = null;
    const LABELS             = [];
    const POST_TYPE          = [];
    const SHOW_ADMIN_COLUMN  = true;
    const DISABLE_ARCHIVE_SETTINGS = false;

    /**
     * @var PostType|null The singleton instance of the PostType class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the PostType class.
     *
     * @return PostType The singleton instance.
     */
    protected static function instance(): PostType
    {
        return self::$instance ??= new static;
    }


    /**
     * Registers a post type.
     */
    public static function registerPostType()
    {
        $singular_title = static::TITLE;
        $plural_title   = static::TITLE_PLURAL;
        $slug           = static::SLUG ?? $singular_title;

        if (!$plural_title) {
            $plural_title = Helper::pluralize($singular_title);
        }

        // make first letter of each word uppercase
        $singular_title = ucwords($singular_title);
        $plural_title   = ucwords($plural_title);

        $labels = [
            'name'                  => $plural_title,
            'singular_name'         => $singular_title,
            'menu_name'             => $plural_title,
            'name_admin_bar'        => $singular_title,
            'add_new'               => 'Add New',
            'add_new_item'          => 'Add New ' . $singular_title,
            'new_item'              => 'New ' . $singular_title,
            'edit_item'             => 'Edit ' . $singular_title,
            'view_item'             => 'View ' . $singular_title,
            'all_items'             => 'All ' . $plural_title,
            'search_items'          => 'Search ' . $plural_title,
            'parent_item_colon'     => 'Parent ' . $plural_title . ':',
            'not_found'             => 'No ' . strtolower($plural_title) . ' found.',
            'not_found_in_trash'    => 'No ' . strtolower($plural_title) . ' found in Trash.',
            'featured_image'        => $singular_title . ' Cover Image',
            'archives'              => $singular_title . ' archives',
            'insert_into_item'      => 'Insert into ' . $singular_title,
            'uploaded_to_this_item' => 'Uploaded to this ' . $singular_title,
            'filter_items_list'     => 'Filter ' . strtolower($plural_title) . ' list',
            'items_list_navigation' => $plural_title . ' list navigation',
            'items_list'            => $plural_title . ' list',
        ];

        $arguments = [
            'labels'             => array_merge($labels, static::LABELS),
            'public'             => static::PUBLIC,
            'publicly_queryable' => static::PUBLICLY_QUERYABLE,
            'show_ui'            => static::SHOW_UI,
            'show_in_menu'       => static::SHOW_IN_MENU,
            'query_var'          => static::QUERY_VAR,
            'rewrite'            => ['slug' => $slug, 'with_front' => static::REWRITE_WITH_FRONT],
            'capability_type'    => static::CAPABILITY_TYPE,
            'has_archive'        => static::HAS_ARCHIVE,
            'hierarchical'       => static::HIERARCHICAL,
            'menu_position'      => static::MENU_POSITION,
            'menu_icon'          => static::MENU_ICON,
            'supports'           => static::SUPPORTS,
        ];

        register_post_type(static::NAME, $arguments);

        if (!static::DISABLE_ARCHIVE_SETTINGS) {
            add_action('admin_init', [static::class, 'addReadingPageSetting']);
            add_action('pre_get_posts', [static::class, 'setPageQuery']);
            add_filter('display_post_states', [static::class, 'customizePostState'], 10, 2);

            // Check if the post type is public show the page in the yoast breadcrumb
            add_filter('wpseo_breadcrumb_links', [static::class, 'showArchivePageInBreadcrumbMenu'], 10, 1);

            // Show the post type in the wp-admin-bar-site-name menu
            add_action('admin_bar_menu', [static::class, 'showInAdminBar'], 120);

            add_action('admin_init', [static::class, 'postPerPageSetting']);
        }
    }

    /**
     * Register custom taxonomy
     */
    public static function registerTaxonomy(string $taxonomy_name, string $singular_title,  array $arguments = [])
    {
        $plural_title = Helper::pluralize($singular_title);
        $slug         = static::SLUG ?? str_replace('_', '-', $taxonomy_name);

        // make first letter of each word uppercase
        $singular_title = ucwords($singular_title);
        $plural_title   = ucwords($plural_title);

        $labels = [
            'name'              => $singular_title,
            'singular_name'     => $singular_title,
            'search_items'      => 'Search ' . $plural_title,
            'all_items'         => 'All ' . $plural_title,
            'parent_item'       => 'Parent ' . $singular_title,
            'parent_item_colon' => 'Parent ' . $singular_title . ':',
            'edit_item'         => 'Edit ' . $singular_title,
            'update_item'       => 'Update ' . $singular_title,
            'add_new_item'      => 'Add New ' . $singular_title,
            'new_item_name'     => 'New ' . $singular_title . ' Name',
            'menu_name'         => $singular_title,
        ];

        $default_arguments = [
            'labels'            => array_merge($labels, static::LABELS),
            'hierarchical'      => static::HIERARCHICAL,
            'show_ui'           => static::SHOW_UI,
            'show_admin_column' => static::SHOW_ADMIN_COLUMN,
            'query_var'         => static::QUERY_VAR,
            'rewrite'           => $arguments['rewrite'] ?? ['slug' => $slug],
        ];

        register_taxonomy($taxonomy_name, static::POST_TYPE, array_merge($default_arguments, $arguments));
    }

    /**
     * Build a language-aware option name for the archive settings.
     *
     * When Polylang is active the option name is suffixed with the current
     * language slug (e.g. "page_for_news_sv"), so each language stores its own
     * value and they no longer overwrite each other. Without Polylang (or when
     * no language is resolved) the base option name is used, keeping behavior
     * unchanged on non-multilingual sites.
     *
     * @param string      $prefix    Option prefix, e.g. "page_for_" or "posts_per_page_for_".
     * @param string|null $post_type Post type name. Defaults to static::NAME.
     * @return string
     */
    protected static function archiveOptionName($prefix, $post_type = null)
    {
        $post_type = $post_type ?: static::NAME;
        $name      = $prefix . $post_type;
        $lang      = static::currentLanguageSlug();

        if ($lang) {
            $name .= '_' . $lang;
        }

        return $name;
    }

    /**
     * Resolve the current language slug with robust fallbacks for admin screens.
     *
     * @return string|null
     */
    protected static function currentLanguageSlug()
    {
        if (function_exists('pll_current_language')) {
            $lang = pll_current_language('slug');
            if (!$lang) {
                $lang = pll_current_language();
            }

            if ($lang) {
                return (string) $lang;
            }
        }

        // On some admin screens Polylang language is passed via URL. Ignore the
        // "all" pseudo-language used by the "Show all languages" view so we fall
        // through to the default language below.
        if (function_exists('pll_current_language') && is_admin() && isset($_GET['lang']) && is_string($_GET['lang']) && $_GET['lang'] !== '' && $_GET['lang'] !== 'all') {
            return sanitize_key(wp_unslash($_GET['lang']));
        }

        // No specific language resolved (e.g. the "All languages" admin view):
        // fall back to Polylang's default language so values map consistently.
        if (function_exists('pll_default_language')) {
            $default = pll_default_language('slug');
            if (!$default) {
                $default = pll_default_language();
            }

            if ($default) {
                return (string) $default;
            }
        }

        return null;
    }

    /**
     * Read an archive option for the current language.
     *
     * Given a base option key (e.g. "page_for_news" or
     * "posts_per_page_for_news"), this returns the per-language variant
     * ("page_for_news_sv") when a language is resolved, falling back to the
     * global/base option for legacy values and non-multilingual sites.
     *
     * @param string $base_key Base option key without language suffix.
     * @param mixed  $default  Value returned when nothing is stored.
     * @return mixed
     */
    public static function archiveOption(string $base_key, $default = false)
    {
        $lang = static::currentLanguageSlug();
        $is_posts_per_page_key = strpos($base_key, 'posts_per_page_for_') === 0;

        if ($lang) {
            $value = get_option($base_key . '_' . $lang, null);
            if ($value !== null && $value !== false && $value !== '') {
                if ($is_posts_per_page_key && (int) $value <= 0) {
                    $value = null;
                }
            }

            if ($value !== null && $value !== false && $value !== '') {
                return $value;
            }
        }

        $value = get_option($base_key, $default);
        if ($is_posts_per_page_key && (int) $value <= 0) {
            return $default;
        }

        return $value;
    }

    /**
     * Get the archive page ID for the current language.
     *
     * Reads the per-language option when Polylang is active, falling back to the
     * global option for legacy values and non-multilingual sites.
     *
     * @param string|null $post_type Post type name. Defaults to static::NAME.
     * @return int Archive page ID (0 if none).
     */
    public static function getArchivePageId($post_type = null)
    {
        $post_type = $post_type ?: static::NAME;
        $page_id   = (int) get_option(static::archiveOptionName('page_for_', $post_type));

        if (!$page_id) {
            // Fallback to the global (legacy / non-Polylang) option.
            $page_id = (int) get_option('page_for_' . $post_type);

            if ($page_id && function_exists('pll_get_post')) {
                $translated = pll_get_post($page_id, static::currentLanguageSlug());
                if ($translated) {
                    $page_id = (int) $translated;
                }
            }
        }

        return $page_id;
    }

    /**
     * Show the archive page in the breadcrumb menu
     */
    public static function showArchivePageInBreadcrumbMenu($links)
    {
        // Check if it's a single post page
        if (is_singular(static::NAME)) {
            $archive_page = static::getArchivePageId(get_post_type());

            if (!empty($archive_page)) {
                $archive_page_link = get_permalink($archive_page);
                $archive_link = [
                    'url'  => $archive_page_link,
                    'text' => get_the_title($archive_page),
                ];

                $parent_links = [];
                $parent_page = get_post($archive_page)->post_parent ?? false;

                // Collect all parent links
                while ($parent_page) {
                    $parent_page_obj  = get_post($parent_page);
                    if ($parent_page_obj) {
                        $parent_links[] = [
                            'url'  => get_permalink($parent_page),
                            'text' => get_the_title($parent_page),
                        ];
                        $parent_page = $parent_page_obj->post_parent ?? false;
                    } else {
                        break;
                    }
                }

                // Reverse the parent links to start from the highest level
                $parent_links = array_reverse($parent_links);

                // Determine the insertion index (usually after 'Home')
                $insertion_index = 1; // Adjust if 'Home' is at a different index

                // Insert parent links
                foreach ($parent_links as $parent_link) {
                    array_splice($links, $insertion_index, 0, [$parent_link]);
                    $insertion_index++;
                }

                // Insert archive link after parent links
                array_splice($links, $insertion_index, 0, [$archive_link]);
            }
        }

        return $links;
    }


    /**
     * Add the setting to the Reading page
     */
    public static function addReadingPageSetting()
    {
        if (!static::PUBLIC) {
            return;
        }

        add_settings_field(
            'page_for_' . static::NAME,
            __(static::TITLE . ' Archive Page', 'pigment'),
            [static::class, 'pageSettingCallback'],
            'reading',
            'default'
        );
    }

    /**
     * Callback function to display the dropdown.
     *
     * Renders a single field group for the language the admin screen is
     * currently in. The field name carries the language suffix (e.g.
     * "page_for_news_en") and every language key is registered up front in
     * postPerPageSetting(), so the submitted value is whitelisted and saved
     * reliably regardless of language context during the options.php POST.
     * On non-Polylang sites the global field is shown.
     */
    public static function pageSettingCallback()
    {
        $lang = static::currentLanguageSlug();

        $page_option_name = 'page_for_' . static::NAME;
        $posts_per_page_option_name = 'posts_per_page_for_' . static::NAME;

        if ($lang) {
            $page_option_name .= '_' . $lang;
            $posts_per_page_option_name .= '_' . $lang;
        }

        static::renderArchiveField($page_option_name, $posts_per_page_option_name, $lang);
    }

    /**
     * Render a single archive page dropdown + posts-per-page input.
     *
     * @param string      $page_option_name           Page option key (already language-suffixed when applicable).
     * @param string      $posts_per_page_option_name  Posts-per-page option key (already language-suffixed when applicable).
     * @param string|null $lang                        Language slug for the field, or null for the global field.
     */
    protected static function renderArchiveField($page_option_name, $posts_per_page_option_name, $lang)
    {
        $cpt_page = (int) get_option($page_option_name, 0);
        $posts_per_page = (int) get_option($posts_per_page_option_name, 10);
        if ($posts_per_page <= 0) {
            $posts_per_page = 10;
        }

        $dropdown_args = array(
            'name' => $page_option_name,
            'id' => $page_option_name,
            'echo' => 1,
            'show_option_none' => __('&mdash; Select &mdash;', 'pigment'),
            'option_none_value' => '0',
            'selected' => $cpt_page,
        );
        if ($lang) {
            $dropdown_args['lang'] = $lang;
        }

        wp_dropdown_pages($dropdown_args);

        // Input field for setting posts per page
        echo '<p style="margin-bottom:16px;"><input type="number" name="' . esc_attr($posts_per_page_option_name) . '" id="' . esc_attr($posts_per_page_option_name) . '" value="' . esc_attr($posts_per_page) . '" step="1" min="1" class="small-text" /><label for="' . esc_attr($posts_per_page_option_name) . '">' . __(' posts', 'pigment') . '</label></p>';
    }


    public static function postPerPageSetting()
    {
        $page_option_base = 'page_for_' . static::NAME;
        $posts_option_base = 'posts_per_page_for_' . static::NAME;

        $register_page_option = static function ($option_name) {
            register_setting('reading', $option_name);
        };

        $register_posts_option = static function ($option_name) {
            register_setting('reading', $option_name, array(
                'type' => 'integer',
                'sanitize_callback' => 'absint',
                'default' => 10
            ));
        };

        // IMPORTANT: WordPress's options.php sets EVERY registered option to
        // null when it is absent from $_POST. The Reading form only submits the
        // field for the language currently being edited, so registering all
        // language keys up front would wipe the other languages on every save.
        //
        // To prevent that, on a save request we register ONLY the keys that are
        // actually submitted. On a normal page render we register the key for
        // the language being displayed so the field is whitelisted.
        $is_save_request = (isset($_SERVER['REQUEST_METHOD']) && strtoupper($_SERVER['REQUEST_METHOD']) === 'POST')
            || !empty($_POST);

        if ($is_save_request) {
            foreach (array_keys($_POST) as $posted_key) {
                if (!is_string($posted_key) || $posted_key === '') {
                    continue;
                }

                if ($posted_key === $page_option_base || strpos($posted_key, $page_option_base . '_') === 0) {
                    $register_page_option($posted_key);
                } elseif ($posted_key === $posts_option_base || strpos($posted_key, $posts_option_base . '_') === 0) {
                    $register_posts_option($posted_key);
                }
            }

            return;
        }

        // Page render: register the keys matching the language currently shown.
        $lang = static::currentLanguageSlug();
        $page_option_name = $page_option_base . ($lang ? '_' . $lang : '');
        $posts_option_name = $posts_option_base . ($lang ? '_' . $lang : '');

        $register_page_option($page_option_name);
        $register_posts_option($posts_option_name);
    }

    /**
     * Modify the main query to use the selected page for CPT archive
     */
    public static function setPageQuery($query)
    {
        if (!is_admin() && $query->is_main_query() && is_post_type_archive(static::NAME)) {
            $cpt_page = static::getArchivePageId();
            if ($cpt_page) {
                $query->set('page_id', $cpt_page);
                $query->set('post_type', 'page');
            }
        }
    }

    /**
     * Add post state to the post title in admin
     */
    public static function customizePostState($post_states, $post)
    {
        $custom_post_types = get_post_types(array('public' => true, '_builtin' => false), 'objects');

        // Check the global option plus every per-language option when Polylang is active.
        $suffixes = array('');
        if (function_exists('pll_languages_list')) {
            foreach (pll_languages_list() as $lang) {
                $suffixes[] = '_' . $lang;
            }
        }

        foreach ($custom_post_types as $post_type) {
            foreach ($suffixes as $suffix) {
                $option_name = 'page_for_' . $post_type->name . $suffix;
                $page_id = (int) get_option($option_name);

                if ($page_id && $page_id == $post->ID) {
                    // Key by label text to avoid duplicate badges when both
                    // legacy and language-suffixed options point to this page.
                    $label = $post_type->labels->singular_name . ' Archive Page';
                    $post_states[$label] = $label;
                    break;
                }
            }
        }

        return $post_states;
    }

    /**
     * Show the post type in the admin bar
     */
    public static function showInAdminBar($wp_admin_bar)
    {
        if (static::PUBLIC) {
            $wp_admin_bar->add_menu([
                'id'    => static::NAME,
                'parent' => 'site-name',
                'title' => static::TITLE,
                'href'  => admin_url('edit.php?post_type=' . static::NAME),
            ]);
        }
    }
}
