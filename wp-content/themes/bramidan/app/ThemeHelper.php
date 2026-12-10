<?php

namespace App;

/*
|--------------------------------------------------------------------------
| ThemeHelper Class.
|--------------------------------------------------------------------------
|
|
*/

class ThemeHelper
{
    /**
     * getMenuArray
     *
     * @param  mixed $menu - Menu
     * @return Array - Array of WP menu items
     */
    public static function getMenuArray($menu)
    {
        $current_url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

        $menu_items = wp_get_nav_menu_items($menu);
        if (empty($menu_items)) return [];

        // Initialize an array to hold the hierarchy
        $menu_array = [];

        // Prepare an array with the ID as the key for easy reference
        foreach ($menu_items as $item) {
            $menu_array[$item->ID] = $item;
            $menu_array[$item->ID]->children = [];  // Initialize children array
        }

        // Populate children array for each item, effectively creating the hierarchy
        foreach ($menu_array as $id => $item) {
            $is_current = (untrailingslashit($item->url) == untrailingslashit($current_url));
            $menu_array[$id]->current_active = $is_current;
            $menu_array[$id]->ancestor_active = false;

            if ($item->menu_item_parent) {
                $menu_array[$item->menu_item_parent]->ancestor_active = $is_current;
                $menu_array[$item->menu_item_parent]->children[] = &$menu_array[$id];
            }
        }

        // Mark ancestors after the initial pass
        foreach ($menu_array as $id => $item) {
            if ($item->current_active) {
                $current_id = $id;
                while ($menu_array[$current_id]->menu_item_parent) {
                    $parent_id = $menu_array[$current_id]->menu_item_parent;
                    $menu_array[$parent_id]->ancestor_active = true;
                    $current_id = $parent_id; // Move up to the next parent
                }
            }
        }

        // Filter out non-top-level items
        foreach ($menu_array as $id => $item) {
            if ($item->menu_item_parent) {
                unset($menu_array[$id]);
            }
        }

        // Return the hierarchical menu
        return array_values($menu_array);
    }

    /**
     * getMenuItemClassArray
     *
     * @param  Object $menu_item - Menu items
     * @return Array - Array classes
     */
    public static function getMenuItemClassArray($menu_item, $wp_menu_conditional_classes = false, $wp_menu_default_classes = false)
    {
        $item_classes = [];
        // Add conditional classes
        if ($wp_menu_conditional_classes) {
            // Add 'menu-item-has-children' class if item has children
            if ($menu_item->children) {
                $item_classes[] = 'menu-item-has-children';
            }
            // Add 'current-menu-item' class if item is current
            if ($menu_item->current_active) {
                $item_classes[] = 'current-menu-item';
            }

            // Add 'current-menu-ancestor' class if it child is current item
            if ($menu_item->ancestor_active) {
                $item_classes[] = 'current-menu-ancestor';
            }
        }

        // Add conditional classes
        if ($wp_menu_default_classes) {
            $item_classes[] = 'menu-item-type-' . $menu_item->type;
            $item_classes[] = 'menu-item-type-' . $menu_item->type;
            $item_classes[] = 'menu-item-object' . $menu_item->object;
            $item_classes[] = 'menu-item-object' . $menu_item->object;
            $item_classes[] = 'menu-item-' . $menu_item->ID;
        }

        $item_classes =  array_merge($menu_item->classes, $item_classes);
        // Remove empty classes from array
        $item_classes = array_filter($item_classes, fn($value) => !is_null($value) && $value !== '');

        // Return array $item_classes;
        return $item_classes;
    }

    /**
     * Get menu item attributes
     * -------------------------
     * @param object $menu_item The menu item object
     */
    public static function getMenuItemAttributes($menu_item)
    {
        $link_attributes = '';

        if (empty($menu_item) && !is_object($menu_item)) {
            return $link_attributes;
        }

        // Link attributes
        $link_attributes_data = [
            'target' => !empty($menu_item->target) ? esc_attr($menu_item->target) : false,
            'rel' => !empty($menu_item->xfn) ? esc_attr($menu_item->xfn) : false,
            'title' => !empty($menu_item->attr_title) ? esc_attr($menu_item->attr_title) : false,
            'aria-current' => $menu_item->current_active ? 'page' : false,
        ];

        // Build the link attributes
        foreach ($link_attributes_data as $attr => $value) {
            if (!$value) continue;
            $link_attributes .= ' ' . esc_attr($attr) . '="' . esc_attr(strip_tags($value)) . '"';
        }

        return $link_attributes;
    }

    /**
     * attributeString
     *
     * attribute helper function
     */
    public static function attributeString($attributeArray)
    {
        return empty($attributeArray) ? null : implode(' ', array_map(fn($attr, $val) => esc_attr($attr) . '="' . esc_attr($val) . '"', array_keys($attributeArray), $attributeArray));
    }

    /**
     * stringTrim
     *
     * string trim helper function
     */
    public static function stringTrim($string, $length = 100, $append = "&hellip;")
    {
        return (mb_strlen($string) > $length && ($pos = mb_strpos($string, ' ', $length)))
            ? mb_substr($string, 0, $pos) . $append
            : $string;
    }

    /**
     * This function takes an img tag as a string and returns the preload tag with the given image tag data.
     *
     * @param string $image The img tag as a string.
     * @return string The preload tag as a string, or an empty string if the src attribute is not found.
     */
    public static function getImagePreloadLinkTag(string $image)
    {
        if (empty($image)) return;
        preg_match_all('/<img[^>]+>/i', $image, $result);
        if (!empty($result)) {
            preg_match('/src="([^"]+)"/', $result[0][0], $src);
            $href = !empty($src[1]) ? $src[1] : '';
            preg_match('/srcset="([^"]+)"/', $result[0][0], $srcset);
            $imagesrcset = !empty($srcset[1]) ? $srcset[1] : '';
            preg_match('/sizes="([^"]+)"/', $result[0][0], $sizes);
            $imagesizes = !empty($sizes[1]) ? $sizes[1] : '';

            if (!empty($href)) {
                $preload_tag = '<link rel="preload" as="image" href="' . $href . '"';
                if (!empty($imagesrcset)) {
                    $preload_tag .= ' imagesrcset="' . $imagesrcset . '"';
                }
                if (!empty($imagesizes)) {
                    $preload_tag .= ' imagesizes="' . $imagesizes . '"';
                }
                $preload_tag .= '>';
                return $preload_tag;
            }
        }
        return '';
    }

    /**
     * getImageAltText
     *
     * get image alt text helper function
     * @return array
     */
    public static function getImageAltText($attachment_id = '', $fallback_alt = '')
    {
        $alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
        if (!$alt) {
            if ($fallback_alt) {
                $alt = $fallback_alt;
            } else {
                $alt = get_the_title($attachment_id);
                if (!get_the_title($attachment_id)) {
                    $alt = 'alt text';
                }
            }
        }
        return $alt;
    }

    /**
     * getBlockSettings
     *
     * getBlockSettings helper function
     * @param string $block_id
     * @param string $padding_option
     * @param string $background
     * @param string $container_width
     * @param string $container_padding
     */
    public static function getBlockSettings($block_id = '', $padding_option = 'both', $background = 'white', $container_align = 'mx-auto', $container_width = 'max-w-[1440px]', $container_padding = 'px-5 lg:px-16')
    {
        $map_colors = [
            'white' => [
                'background_color' => 'bd-bg-white',
                'text_primary' => 'text-ink',
                'text_secondary' => 'text-ink-muted',
            ],
            'surface' => [
                'background_color' => 'bd-bg-surface',
                'text_primary' => 'text-ink',
                'text_secondary' => 'text-ink-muted',
            ],
            'yellow' => [
                'background_color' => 'bd-bg-yellow',
                'text_primary' => 'text-ink',
                'text_secondary' => 'text-ink-muted',
            ],
            'dark' => [
                'background_color' => 'bd-bg-dark bd-on-dark',
                'text_primary' => 'text-white',
                'text_secondary' => 'text-blue-25',
            ],
        ];
        // Older starter values
        $map_colors['gray'] = $map_colors['surface'];
        $map_colors['black'] = $map_colors['dark'];
        $colors = $map_colors[$background] ?? $map_colors['white'];

        $map_padding = [
            'none' => '',
            'both' => 'py-14 md:py-20 lg:py-22',
            'top' => 'pt-14 md:pt-20 lg:pt-22',
            'bottom' => 'pb-14 md:pb-20 lg:pb-22',
        ];
        $padding = $map_padding[$padding_option] ?? '';


        return [
            'block_id' => $block_id,
            'block_padding' => $padding,
            'background_name' => $background,
            'background_color' => $colors['background_color'],
            'theme_name' => str_replace('_', '-', $background),
            'text_primary' => $colors['text_primary'],
            'text_secondary' => $colors['text_secondary'],
            'container_align' => $container_align,
            'container_width' => $container_width,
            'container_padding' => $container_padding,
        ];
    }
}
