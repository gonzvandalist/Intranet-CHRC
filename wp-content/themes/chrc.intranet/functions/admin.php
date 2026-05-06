<?php

namespace LambAgency\Admin
{
    /**
     * Enqueue custom CSS files for admin
     */
    function adminStyles()
    {
        if (($_SERVER['SERVER_NAME'] == 'local') && defined('LIVERELOAD_ENABLED') && LIVERELOAD_ENABLED) {
            wp_enqueue_style(
                'admin-css',
                'http://localhost:7777/build/' . ((defined('DEV_ENVIRONMENT') && DEV_ENVIRONMENT) ? 'admin.css' : 'admin.min.css')
            );
        } else {
            wp_enqueue_style(
                'admin-css',
                BUILD_URI . ((defined('DEV_ENVIRONMENT') && DEV_ENVIRONMENT) ? 'admin.css' : 'admin.min.css')
            );
        }
    }
    add_action('admin_enqueue_scripts', __NAMESPACE__ . '\adminStyles');

    function redirect_home() {
        if ( is_user_logged_in() && is_admin() && !current_user_can('editor') && !current_user_can('administrator') ) {
            wp_redirect( home_url() );
            exit;
        }
    }
//    add_action( 'init', __NAMESPACE__ . '\redirect_home' );
}