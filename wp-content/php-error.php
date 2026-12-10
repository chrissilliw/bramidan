<?php

/**
 * PHP FATAL ERROR HANDLER
 * This file handles and customizes the fatal error page.
 */
register_shutdown_function("fatal_handler");
function fatal_handler()
{
    $errfile = "unknown file";
    $errstr  = "shutdown";
    $errline = 0;
    $is_wpengine = !empty($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'] ?: '', 'wpengine') !== false;

    $error = error_get_last();

    if ($error !== null) {
        $html    = '';
        $errfile = $error["file"] ?? '';
        $errline = $error["line"] ?? '';
        $errstr  = $error["message"] ?? '';

        $html .= "<p><strong>Message:</strong> $errstr</p>";
        $html .= "<p><strong>File:</strong> $errfile</p>";
        $html .= "<p><strong>Line:</strong> $errline</p>";

        // Get the path of the page that caused the error
        $error_path = !empty($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : false;

        if (!empty($error_path)) {
            $html .= "<p><strong>Path: </strong> $error_path</p>";
        }

        if ($is_wpengine) {
            $html .= "<p style='color: #fff; background: #333; padding: 1rem; border-radius: 5px; margin-top: 1rem;'><strong>DEVELOPMENT</strong> WPENGINE</p>";
        }

        // Check the user agent
        $user_agent = !empty($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : false;
        if (!empty($user_agent)) {
            $html .= "<p><strong>User Agent: </strong> $user_agent</p>";
        }

        // Get the referer
        $referer = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : false;
        if (!empty($referer)) {
            $html .= "<p><strong>Referer: </strong> $referer</p>";
        }

        // If is in prod environment, send email to pigment
        if (!(defined('ENVIRONMENT') && ENVIRONMENT == 'DEV')) {
            wp_mail('dev@pigment.se', '!! ERROR ON ' . ($is_wpengine ? ' (ACTIVELY_UNDER_DEVELOPMENT) ' : '') . get_home_url() . ' !!', $html, ['Content-Type: text/html; charset=UTF-8']);
        }
    }
}

/**
 * Fatal Error Page Content
 */
$title = (get_locale() == 'sv_SE' ? 'TILLFÄLLIGT FEL' : 'FATAL ERROR') . ' | ' . get_bloginfo('name');
$logo = function_exists('get_field') ? get_field('logo', 'option') : false;
$logo_url = !empty($logo['url']) ? $logo['url'] : false;

if (!$logo_url) {
    $logo_url = get_template_directory_uri() . '/build/images/logo/pigment_logo.png';
}

$error_message = get_locale() == 'sv_SE' ? 'Hoppsan, något gick fel. Sidan du försöker nå fungerar för tillfället inte.<br>Vi jobbar på att lösa detta inom kort!' : 'Oops, something went wrong. The page you are trying to reach is currently not working. <br>We are working on solving this shortly!';
$theme_color = '#eceaea';
$body_bg_color = '#eceaea';

/**
 * Set Page Status Code to 500
 */
global $wp_query;
$wp_query->set_500();
status_header(500);
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="<?php echo !empty($theme_color) ? $theme_color : ''; ?>">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22256%22 height=%22256%22 viewBox=%220 0 100 100%22><text x=%2250%%22 y=%2250%%22 dominant-baseline=%22central%22 text-anchor=%22middle%22 font-size=%2290%22>⚠️</text></svg>" />
    <meta name="msapplication-TileColor" content="#f7f3e8">
    <title><?php echo $title; ?></title>
    <link href="<?php echo get_template_directory_uri(); ?>/build/app.css" rel="stylesheet">
</head>

<body style="display: flex; align-items: center; margin:0;background: <?php echo !empty($body_bg_color) ? $body_bg_color : '#f0f5fb' ?>; color:#000000; text-align: center; font-family: sans-serif; padding: 5rem 2rem; min-height: 100vh;">
    <?php get_template_part('views/components/site-icons'); ?>
    <div style="width: 100%; max-width: 60rem; margin: 0 auto;">
        <div style="text-align: center; width: 16rem; margin: 0 auto 3rem;">
            <svg width="87" height="101" viewBox="0 0 87 101" role="img">
                <title><?php echo bloginfo('name'); ?></title>
                <use href="#site-logo"></use>
            </svg>
        </div>
        <h1 style="text-align: center; font-size: 32px; font-weight:bold; margin: 0 auto; margin-block-start: 0;"><?php echo $error_message; ?></h1>
    </div>
</body>

</html>
