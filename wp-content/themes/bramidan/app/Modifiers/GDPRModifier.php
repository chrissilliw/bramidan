<?php

namespace App\Modifiers;

/**
 * Customizes the oEmbed output to be compliant with the GDPR.
 *
 * This class allows you to make the oEmbed output for Youtube and Vimeo
 * compliant with the GDPR by modifying the source URLs of the embedded videos.
 */
class GDPRModifier
{
    /**
     * @var GDPRModifier|null The singleton instance of the GDPRModifier class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the GDPRModifier class.
     *
     * @return GDPRModifier The singleton instance.
     */
    protected static function instance(): GDPRModifier
    {
        return self::$instance ??= new static;
    }

    /**
     * Initializes the customizations.
     *
     * This method adds the necessary filter to manipulate the oEmbed output
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var GDPRModifier $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        add_filter('embed_oembed_html', [$instance, 'useGDPRCompliantOembed'], 10, 3);
    }

    /**
     * useGDPRCompliantOembeds
     * This function modifies the default url returned by WP embed to be compliant with the GDPR for Youtube and Vimeo.
     * @param {string} $html // The html returbed by WP embed
     * @return {string} $html
     */
    public static function useGDPRCompliantOembed($html)
    {
        preg_match('/src="(.+?)"/', $html, $matches);
        $source = !empty($matches[1]) ? parse_url($matches[1]) : '';
        $host = !empty($source['host']) ? $source['host'] : '';

        // For Youtube embedded videos
        if ($host && ($host == 'www.youtube.com' || $host == 'youtu.be')) {
            $html = str_replace($host, 'www.youtube-nocookie.com', $html);
        }

        // For Vimeo embedded videos
        if ($host && $host == 'player.vimeo.com' && strpos($matches[1], 'dnt=1') === false) {
            $html = str_replace($matches[1], $matches[1] . '&dnt=1', $html);
        }

        return $html;
    }
}
