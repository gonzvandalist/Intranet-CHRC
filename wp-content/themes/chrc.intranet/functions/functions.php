<?php

// Miniorange add-on for IDP redirection
require_once(dirname(__FILE__) . '/idp-redirect.php');

require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once(ABSPATH . 'wp-admin/includes/media.php');
require_once(ABSPATH . 'wp-admin/includes/file.php');
require_once(ABSPATH . 'wp-admin/includes/image.php');


/**
 * Ensure 'Lamb Functions' plugin is activated
 */
function activateLambPlugins()
{
    $plugins = [
        'lamb-functions'
    ];

    foreach ($plugins as $plugin) {
        if (!is_plugin_active($plugin)) {
            activate_plugin(WP_PLUGIN_DIR . '/' . $plugin . '/' . $plugin . '.php');
        }
    }
}
add_action('init', 'activateLambPlugins');


add_filter('image_sideload_extensions', 'custom_sideload_extensions', 10, 2);
function custom_sideload_extensions($allowed_extensions, $file) {
    $allowed_extensions[] = 'pdf';
    $allowed_extensions[] = 'doc';
    $allowed_extensions[] = 'docx';
    update_option('test_sideload_extensions', $allowed_extensions);
    return $allowed_extensions;
}

/**
 * Include any custom function files here.
 * If you have suggestions for adding new features to the 'Lamb Functions' plugin, please raise as a team.
 */

 function chrc_admin_notice() {
    global $pagenow;
    if ( 'plugins.php' === $pagenow ) {
        echo '
        <div class="notice notice-error" style="background-color: #d63638; color: #fff;">
            <p><span class="dashicons dashicons-warning" style="margin-right: .25rem;"></span> Please do not perform any updates without checking with Vandalist Marketing first. Doing so may cause the website to malfunction. Thank you.</p>
        </div>
    ';
    }
}
add_action( 'admin_notices', 'chrc_admin_notice' );

require_once(dirname(__FILE__) . '/acf.php');
require_once(dirname(__FILE__) . '/admin.php');
require_once(dirname(__FILE__) . '/AutomatedEmail.php');
require_once(dirname(__FILE__) . '/breadcrumbs.php');
require_once(dirname(__FILE__) . '/config.php');
require_once(dirname(__FILE__) . '/createpost.php');
require_once(dirname(__FILE__) . '/editprofile.php');
require_once(dirname(__FILE__) . '/jobvacancies.php');
require_once(dirname(__FILE__) . '/menus.php');
require_once(dirname(__FILE__) . '/misc.php');
require_once(dirname(__FILE__) . '/posts.php');
require_once(dirname(__FILE__) . '/resources.php');
require_once(dirname(__FILE__) . '/search.php');
require_once(dirname(__FILE__) . '/theme.php');
require_once(dirname(__FILE__) . '/weekly-activity.php');
require_once(dirname(__FILE__) . '/widgets.php');
