<?php

namespace App\Resets;

/**
 * The EditorReset class resets the default settings of the WordPress editor
 * and add custom functionality to it
 *
 * @package App\Reset
 */
class EditorReset
{
    /**
     * @var EditorReset|null The singleton instance of the EditorReset class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the EditorReset class.
     *
     * @return EditorReset The singleton instance.
     */
    protected static function instance(): EditorReset
    {
        return self::$instance ??= new static;
    }


    /**
     * Start the class, by adding various actions and filters
     *
     * @return void
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var EditorReset $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        add_action('admin_init', [$instance, 'editorStyles']);
        add_action('mce_buttons_2', [$instance, 'formatEditorMCEButtons']);
        add_filter('tiny_mce_before_init', [$instance, 'removeH1FromEditor']);

        add_action('tiny_mce_before_init', [$instance, 'customEditorFormats']);
        add_action('acf/input/admin_enqueue_scripts', [$instance, 'acfWysiwygAutogrowScript']);
    }

    /**
     * Add a custom stylesheet to the WordPress editor
     *
     * @return void
     */
    public static function editorStyles()
    {
        add_editor_style(get_template_directory_uri() . '/views/admin/editor-styles.css');
    }

    /**
     * Add a "styleselect" button to the second row of the editor's MCE buttons
     *
     * @param array $buttons An array of MCE buttons
     * @return array The modified array of MCE buttons
     */
    public static function formatEditorMCEButtons(array $buttons): array
    {
        array_unshift($buttons, 'styleselect');
        return $buttons;
    }


    /**
     * Add custom styles to the editor
     *
     * @param array $init_array An array of TinyMCE editor settings
     * @return array The modified array of TinyMCE editor settings
     */
    public static function customEditorFormats($init_array)
    {
        $customFormats = [
            [
                'title' => 'Lead text',
                'selector' => 'p',
                'attributes' => [
                    'class' => 'editor__lead-text lead',
                ],
                'exact' => true,
            ],
            [
                'title' => 'Button',
                'block' => 'div',
                'selector' => 'a',
                'classes' => 'editor__button-wrapper button-wrapper',
            ]

        ];

        $init_array['style_formats'] = json_encode($customFormats);

        return $init_array;
    }

    /**
     *Remove the ability to create H1 elements from the editor
     *
     * @param array $settings An array of TinyMCE editor settings
     * @return array The modified array of TinyMCE editor settings
     */
    public static function removeH1FromEditor($settings)
    {
        $settings['block_formats'] = 'Paragraph=p;Heading 2=h2;Heading 3=h3;Heading 4=h4;Heading 5=h5;Heading 6=h6;Preformatted=pre';

        return $settings;
    }


    /**
     * Enqueue admin script to auto-grow ACF WYSIWYG editors.
     *
     * @return void
     */
    public static function acfWysiwygAutogrowScript()
    {
        wp_enqueue_script(
            'acf-wysiwyg-autogrow',
            get_template_directory_uri() . '/views/admin/acf-wysiwyg-autogrow.js',
            ['jquery', 'acf-input'],
            null,
            true
        );
    }
}
