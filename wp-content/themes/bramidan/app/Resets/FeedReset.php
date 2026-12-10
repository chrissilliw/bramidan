<?php

namespace App\Resets;

use App\Core\Singleton;

/**
 * Class FeedReset
 *
 * This class is responsible for resetting the WordPress default feeds.
 */
class FeedReset
{
    /**
     * @var FeedReset|null The singleton instance of the FeedReset class.
     */
    private static $instance;


    /**
     * Gets the singleton instance of the FeedReset class.
     *
     * @return FeedReset The singleton instance.
     */
    protected static function instance(): FeedReset
    {
        return self::$instance ??= new static;
    }


    /**
     * Initialize the reset process.
     *
     * This function adds actions to disable various feed types, and removes actions that output
     * feed links in the WordPress head section.
     */
    public static function init()
    {
        /**
         * Get the singleton instance of the current class.
         *
         * @var FeedReset $instance The singleton instance of the current class.
         */
        $instance = static::instance();

        /** Add actions: Disable Feed */
        add_action('do_feed', [$instance, 'disableFeed'], 1);
        add_action('do_feed_rdf', [$instance, 'disableFeed'], 1);
        add_action('do_feed_rss', [$instance, 'disableFeed'], 1);
        add_action('do_feed_rss2', [$instance, 'disableFeed'], 1);
        add_action('do_feed_atom', [$instance, 'disableFeed'], 1);
        add_action('do_feed_rss2_comments', [$instance, 'disableFeed'], 1);
        add_action('do_feed_atom_comments', [$instance, 'disableFeed'], 1);

        /*
         * Remove Actions, Clean up wordpress <head>
         */
        remove_action('wp_head', 'rsd_link'); // remove really simple discovery link
        remove_action('wp_head', 'feed_links', 2); // remove rss feed links
        remove_action('wp_head', 'feed_links_extra', 3); // removes all extra rss feed links
        remove_action('wp_head', 'index_rel_link'); // remove link to index page
        remove_action('wp_head', 'wlwmanifest_link'); // remove wlwmanifest.xml (needed to support windows live writer)
        remove_action('wp_head', 'start_post_rel_link', 10, 0); // remove random post link
        remove_action('wp_head', 'parent_post_rel_link', 10, 0); // remove parent post link
        remove_action('wp_head', 'adjacent_posts_rel_link', 10, 0); // remove the next and previous post links
        remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
        remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
        remove_action('wp_head', 'wp_resource_hints', 2);
    }


    /**
     * Disable rss feeds.
     *
     * This function displays a message explaining that feeds are not available, and then terminates
     * the script.
     */
    public static function disableFeed()
    {
        wp_die(__('Vi har tyvärr inget rss-flöde tillgängligt, vänligen besök <a href="' . esc_url(home_url('/')) . '">hemsidan</a>!'));
    }
}
