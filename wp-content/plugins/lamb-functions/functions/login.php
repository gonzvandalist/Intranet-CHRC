<?php

namespace LambAgency\Login
{
    /**
     * Update labels on login page
     */
    function updateLoginRegisterLabels()
    {
        add_filter('gettext', __NAMESPACE__ . '\usernameChange', 20, 3);

        function usernameChange($translatedText, $text, $domain)
        {
            if (!(array_key_exists('action', $_GET) && $_GET['action'] == 'register')) {
                if ($text === 'Username') {
                    $translatedText = 'Email';
                }
            }

            return $translatedText;
        }
    }
    add_action('login_head', __NAMESPACE__ . '\updateLoginRegisterLabels');


    /**
     * Replace WP logo on login screen with NS logo
     */
    function customLoginLogo()
    {
        if (function_exists('get_field')) {
            $logo           = get_field('header_logo', 'option');
            $logoUrl        = $logo ? $logo['sizes']['square-small'] : '';
            $logoWidth      = $logo ? $logo['sizes']['square-small-width'] : '';
            $logoHeight     = $logo ? $logo['sizes']['square-small-height'] : '';

            $primaryColour  = '#477dca';

            echo '<style type="text/css">
               ' . ($logo ? '.login h1 a { width: ' . $logoWidth . 'px; height: ' . $logoHeight . 'px; background-image: url(' . $logoUrl . '); background-size: cover; }' : '') . '
    
                .login #backtoblog a:hover, .login #nav a:hover { color: ' . $primaryColour . '; }
                .wp-core-ui .button-primary, .wp-core-ui .button-primary:hover, .wp-core-ui .button-primary:focus { background: ' . $primaryColour . '; border-color: ' . $primaryColour . '; box-shadow: none !important; text-shadow: none !important; }
                .login label { color: #000; }
                .login .message { border-left-color: ' . $primaryColour . '; color: #000; }
                .login form { color: #000; }
            </style>';
        }
    }
    add_action('login_head', __NAMESPACE__ . '\customLoginLogo');


    /**
     * Change WP URL on login page to home page
     *
     * @return string
     */
    function customLoginLogoURL()
    {
        return BASE_URL;
    }
    add_filter('login_headerurl', __NAMESPACE__ . '\customLoginLogoURL');


    /**
     * Hide admin bar for non-admin users
     */
    function removeAdminBar()
    {
        $roles = wp_get_current_user()->roles;

        if (!in_array('administrator', $roles) && !in_array('editor', $roles)) {
            show_admin_bar(false);
        }
    }
    add_filter('after_setup_theme', __NAMESPACE__ . '\removeAdminBar');


    /**
     * Sets redirect to home page after registration
     *
     * @return string
     */
    function registrationRedirect()
    {
        return BASE_URL;
    }
    //add_filter('registration_redirect', __NAMESPACE__ . '\registrationRedirect');


    /**
     * Remove access to admin unless administrator
     */
    function dashboardAccessRestriction()
    {
        if (!in_array('administrator', wp_get_current_user()->roles) && !defined('DOING_AJAX')) {
            wp_redirect(BASE_URL);
            exit;
        }
    }
    //add_action('admin_init', __NAMESPACE__ . '\dashboardAccessRestriction');


    /**
     * Adds a unique token to the user's meta.
     *
     * @param $user_id
     */
    function newRegistrationToken($user_id)
    {
        add_user_meta($user_id, 'token', uniqid('', true), false);
    }
    //add_action('user_register', __NAMESPACE__ . '\newRegistrationToken', 10, 1);

    /**
     * Force all users to login before viewing the website.
     * Source: https://github.com/kevinvess/wp-force-login/blob/master/wp-force-login.php
     */
    function forceLogin() {
        // Exceptions for AJAX, Cron, or WP-CLI requests
        if ( ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ( defined( 'DOING_CRON' ) && DOING_CRON ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
            return;
        }
        // Redirect unauthorized visitors
        if ( !is_user_logged_in() ) {
            // Get URL
            $url  = isset( $_SERVER['HTTPS'] ) && 'on' === $_SERVER['HTTPS'] ? 'https' : 'http';
            $url .= '://' . $_SERVER['HTTP_HOST'];
            // port is prepopulated here sometimes
            if ( strpos( $_SERVER['HTTP_HOST'], ':' ) === FALSE ) {
                $url .= in_array( $_SERVER['SERVER_PORT'], array('80', '443') ) ? '' : ':' . $_SERVER['SERVER_PORT'];
            }
            $url .= $_SERVER['REQUEST_URI'];
            // Apply filters
            $bypass = apply_filters ( 'v_forcelogin_bypass', false );
            $whitelist = apply_filters( 'v_forcelogin_whitelist', array() );
            $redirect_url = apply_filters( 'v_forcelogin_redirect', $url );
            // Redirect visitors
            if ( preg_replace('/\?.*/', '', $url) != preg_replace('/\?.*/', '', wp_login_url()) && !in_array($url, $whitelist) && !$bypass ) {
                wp_safe_redirect( wp_login_url( $redirect_url ), 302 ); exit();
            }
        }
        else {
            // Only allow Multisite users access to their assigned sites
            if ( function_exists('is_multisite') && is_multisite() ) {
                $current_user = wp_get_current_user();
                if ( !is_user_member_of_blog( $current_user->ID ) && !is_super_admin() )
                    wp_die( __( "You're not authorized to access this site.", 'wp-force-login' ), get_option('blogname') . ' &rsaquo; ' . __( "Error", 'wp-force-login' ) );
            }
        }
    }

//    add_action('template_redirect', __NAMESPACE__ . '\forceLogin');
}

