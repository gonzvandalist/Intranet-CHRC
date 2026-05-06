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
     * Sync particular Active Directory provided details
     */
    function syncMOSAMLUserAttributes()
    {

        // Validate User
        $user = wp_get_current_user();
        if (!$user || !($user instanceof \WP_User)) {
            return;
        }


        // Get and apply the attributes
        $attributes = get_user_meta($user->ID, 'mo_saml_user_attributes');

        if ($attributes && isset($attributes[0])) {
            foreach ($attributes[0] as $key => $data) {
                $key    = strtolower(trim($key));
                $value  = isset($data[0]) ? trim($data[0]) : '';

                switch ($key) {

                    case 'department':
                        $postID = \LambAgency\Department\getDepartmentByTitle($value);

                        if ($postID) {
                            update_field(DEPARTMENTS_KEY, [$postID], 'user_' . $user->ID);
                        }

                        break;

                    case 'position':
                        update_field('job_title', $value, 'user_' . $user->ID);
                        break;

                    case 'location':
                        update_field('location', $value, 'user_' . $user->ID);
                        break;
                }
            }
        }


        // Make profile searchable
        if (function_exists('get_field') && !get_field('public_profile_initialised', 'user_' . $user->ID)) {
            update_field('public_profile', true, 'user_' . $user->ID);
            update_field('public_profile_initialised', true, 'user_' . $user->ID);
        }
    }
    add_action('init', __NAMESPACE__ . '\syncMOSAMLUserAttributes', 10, 2);


    function add_subscribers_to_dropdown($query_args, $r)
    {
        $query_args['who'] = '';
        return $query_args;
    }
    add_filter('wp_dropdown_users_args', __NAMESPACE__ . '\add_subscribers_to_dropdown', 10, 2);
}
