<?php

namespace LambAgency\User {

    const DEPARTMENTS_KEY = 'departments';

    /**
     * Get the users departments. Allows limiting of the department count.
     *
     * @param  int $userID
     * @return array|null
     */
    function currentUserDepartments($userID = 0, $limit = -1)
    {

        // Detect user
        $userID = (int)$userID;
        if (!$userID) {
            $userID = get_current_user_id();

            if (!$userID) {
                return null;
            }
        }

        $departmentList = [];
        if (!function_exists('get_field')) {
            return;
        }
        $departments = get_field(DEPARTMENTS_KEY, 'user_' . $userID);

        if ($departments) {
            $index = 0;
            foreach ($departments as $department) {
                $departmentList[] = $department;

                ++$index;
                if ($index == $limit) {
                    break;
                }
            }
        }

        return $departmentList;
    }


    /**
     * Force the user to show the induction page if they have not agreed to the terms.
     */
    function induction_redirection()
    {
        $currentUser            = wp_get_current_user();
        $inductionComplete      = $currentUser->ID ? get_user_meta($currentUser->ID, 'induction_complete', true) : 'ignore';
        $inductionCompleteEmail = sanitize_email(isset($_GET['induction_complete_email']) ? $_GET['induction_complete_email'] : '');

        
        if (!$inductionComplete && $inductionCompleteEmail == $currentUser->user_email) {
            update_user_meta($currentUser->ID, 'induction_complete', date('Y-m-d H:i:s'));
            wp_redirect(site_url());
            exit;
        }

        if (!$inductionComplete) {
            $inductionPage          = (int)get_field('induction_page', 'options');

            if ($inductionPage && get_the_ID() != $inductionPage) {
                wp_redirect(get_permalink($inductionPage));
                exit;
            }
        }
    }
    add_action('template_redirect', __NAMESPACE__ . '\induction_redirection');



    /**
     * Start a basic cleanup of the user profile page
     */
    function ns_clean_user_profile()
    {
        remove_action('admin_color_scheme_picker', 'admin_color_scheme_picker');
        add_filter('user_contactmethods', function () {
            return [];
        }, 50);

        if (get_option('show_avatars')) {
            update_option('show_avatars', false, true);
        }

        add_filter('additional_capabilities_display', function () {
            return false;
        }, 50);
    }

    add_action('admin_init', __NAMESPACE__ . '\ns_clean_user_profile', 50);


    /**
     * Enqueue custom JS scripts for profile page to remove unnecessary fields
     *
     * @param $hook
     */
    function enqueueProfileScripts($hook)
    {
        if (!in_array($hook, ['profile.php', 'user-edit.php', 'user-new.php'])) {
            return;
        }

        wp_enqueue_script(
            'profileScripts',
            plugin_dir_url(__FILE__) . '../profile.js',
            'jquery'
        );
    }
    add_action('admin_enqueue_scripts', __NAMESPACE__ . '\enqueueProfileScripts');


    /**
     * Sync Active Directory attributes into WordPress user profile fields
     * when a user logs in via SSO.
     *
     * Triggered by set_logged_in_cookie, which fires whenever WordPress sets
     * an auth cookie — including logins initiated by the miniOrange SAML plugin.
     * This replaces the previous init-hook approach, which ran on every page
     * load and was tightly coupled to a specific user meta key.
     *
     * All coupling to the SAML plugin's internals is isolated inside
     * SamlAttributeService. To adapt to a new plugin version that stores
     * attributes under a different meta key, add a filter in wp-config.php:
     *
     *   add_filter( 'lamb_saml_attribute_meta_keys', function( $keys ) {
     *       array_unshift( $keys, 'new_meta_key_from_plugin_v6' );
     *       return $keys;
     *   });
     *
     * @param string $logged_in_cookie Unused — required by WordPress hook signature.
     * @param int    $expire           Unused.
     * @param int    $expiration       Unused.
     * @param int    $user_id          The ID of the user who just logged in.
     * @return void
     */
    function syncSamlAttributesOnLogin(
        string $logged_in_cookie,
        int $expire,
        int $expiration,
        int $user_id
    ): void {
        \LambAgency\Saml\SamlAttributeService::sync( $user_id );
    }
    add_action( 'set_logged_in_cookie', __NAMESPACE__ . '\syncSamlAttributesOnLogin', 10, 4 );


    function add_subscribers_to_dropdown($query_args, $r)
    {
        $query_args['who'] = '';
        return $query_args;
    }
    add_filter('wp_dropdown_users_args', __NAMESPACE__ . '\add_subscribers_to_dropdown', 10, 2);
}
