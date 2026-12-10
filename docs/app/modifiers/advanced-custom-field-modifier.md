#  Advanced Custom Field Modifier

In case of block editor, all ACF fields are stored as content of post/page. If we need to store certain field as postmeta, we can add custom class inside `app\Modifier` called `AdvancedCustomFieldModifier.php` and add this code snippet. This code will add feature to save ACF field as postmeta.

```PHP
<?php

namespace App\Modifiers;

/**
 * Customizes the default functions and behavior of ACF plugin
 */
class AdvancedCustomFieldModifier
{
    /**
     * @var AdvancedCustomFieldModifier|null The singleton instance of the AdvancedCustomFieldModifier class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the AdvancedCustomFieldModifier class.
     *
     * @return AdvancedCustomFieldModifier The singleton instance.
     */
    protected static function instance(): AdvancedCustomFieldModifier
    {
        return self::$instance ??= new static;
    }


    /**
     * Adds actions and filters to manage post meta data.
     *
     * @since 1.0.0
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var AdvancedCustomFieldModifier $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        add_action('acf/render_field_settings', [$instance, 'addCustomAcfFieldSetting']);
        add_action('save_post', [$instance, 'savePostMetaOnSavePost'], 10, 2);
        add_filter('posts_where', [$instance, 'customBlockMetaWhereQuery'], 10);
    }


    /**
     * Saves post meta data when a post is saved.
     *
     * This function loops through the blocks in the post content and saves block data as post meta data
     * if the corresponding ACF field is set to be save as post meta.
     *
     * @param int    $post_id The ID of the post being saved.
     * @param object $post    The post object being saved.
     *
     * @since 1.0.0
     */
    public static function savePostMetaOnSavePost($post_id, $post)
    {
        /** Get the post content and parse it into blocks */
        $content = $post->post_content;
        $content_json = parse_blocks($content);


        /** Loop through each block in the post content */
        foreach ($content_json as $block_index => $block) {
            /** Check if the block has data attributes and if the data attribute is set */
            if (isset($block['attrs']['data']) && $block['attrs']['data']) {
                /** Loop through each data attribute of the block */
                foreach ($block['attrs']['data'] as $key => $value) {
                    /** Check if the data attribute is not an ACF field and if the corresponding ACF field key is set */
                    if (gettype($value) === 'string' && strpos($value, 'field_') === false && isset($block['attrs']['data']["_{$key}"])) {
                        $field_key = $block['attrs']['data']["_{$key}"];
                        $field_object = get_field_object($field_key, $post_id);
                        /** Check if the ACF field is set to be saved as post meta */
                        if ($field_object && isset($field_object['save_as_meta']) && $field_object['save_as_meta']) {
                            $meta_key = "acf_block_{$block_index}_$key";
                            /** Save the block data as post meta */
                            update_post_meta($post_id, $meta_key, $value);
                        }
                    }
                }
            }
        }
    }


    /**
     * Add custom ACF field setting to save certain block value as postmeta
     *
     * @param object $field
     * @return void
     */
    public static function addCustomAcfFieldSetting($field)
    {
        acf_render_field_setting($field, [
            'label'        => __('Save As Meta Value', 'pigment'),
            'instructions' => 'Store this field value in postmeta table, which can be used for meta_query.',
            'name'         => 'save_as_meta',
            'type'         => 'true_false',
            'ui'           => 1,
        ], true);
    }


    /**
     * Add cstuom block meta where query
     *
     * @param string $where
     * @return string
     */
    public static function customBlockMetaWhereQuery($where)
    {
        $where = str_replace("meta_key = 'acf_block_$", "meta_key LIKE 'acf_block_%", $where);

        return $where;
    }
}

```
