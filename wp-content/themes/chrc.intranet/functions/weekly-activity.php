<?php

namespace LambAgency\WeeklyActivity
{


    /**
     * Set the current and last login for the user upon logging in.
     *
     * @param $login
     * @param $user
     */
    function set_last_login($login, $user) {

        $currentLoginMeta   = 'current_login';
        $lastLoginMeta      = 'last_login';

        $currentLoginTime = current_time('mysql');

        $currentLogin = get_user_meta($user->ID, $currentLoginMeta, true);
        $currentLogin = $currentLogin ? : $currentLoginTime;

        update_user_meta( $user->ID, $lastLoginMeta, $currentLogin);
        update_user_meta( $user->ID, $currentLoginMeta, $currentLoginTime);
    }
//    add_action('wp_login', __NAMESPACE__ . '\set_last_login', 10, 2);


    /**
     * Get the statistics for the current week, to be shown within the new-activity layout.
     *
     * @return array
     */
    function weekActivityStatistics() {
        global $wpdb;


        // Create the post type list
        $postTypes = \LambAgency\PostTypes\allPostTypes();
        if(!$postTypes) {
            return [];
        }


        // Discover the first day of the week
        $day            = date('w');
        $startOfWeek    = date('Y-m-d', strtotime('-'.$day.' days')) . ' 00:00:00';


        // Check for transient data
        ksort($postTypes);
        $transientName  = 'connect-stats-' . implode('-', $postTypes) . '-' . str_replace([' ', ':'], '-', $startOfWeek);
        $transientData  = get_transient($transientName);

        if($transientData) {
            $postTypes = $transientData;

        } else {

            // Get the weekly statistics
            $stats = $wpdb->get_results("
                SELECT post_type, COUNT(*) AS 'count'
                FROM {$wpdb->posts}
                WHERE post_date >= '{$startOfWeek}'
                AND post_type IN ('" . implode("','", $postTypes) . "')
                GROUP BY post_type;");

            $postTypes = array_flip($postTypes);
            foreach($postTypes as $key => $val) {
                $postTypes[$key] = 0;
            }

            if($stats) {
                foreach($stats as $item) {
                    $postTypes[$item->post_type] = (int)$item->count;
                }
            }


            // Set the transient data
            set_transient($transientName, $postTypes, 60 * 60 * 1); // In seconds

        }


        return $postTypes;
    }
}