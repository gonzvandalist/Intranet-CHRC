<?php

namespace LambAgency\Department
{
    const DEPARTMENT_META_KEY = 'active_directory_department_title';


    /**
     * Sync the department title to other departments in the database
     *
     * @param string $title
     * @return int|\WP_Error|null
     */
    function getDepartmentByTitle($title = '') {
        $title          = trim($title);
        $id             = 0;

        if($title) {
            $key            = formatDepartmentKey($title);
            $department     = findDepartmentByKey($key);

            if($department) {
                $id = $department->ID;

            } else {
                $id = createDepartment($title, $key);
            }
        }

        return $id;
    }


    /**
     * Find a relevant department that matches the key in the database
     *
     * @param string $key
     * @return \WP_Post|null
     */
    function findDepartmentByKey($key) {
        if(!$key) {
            return null;
        }


        $departments = get_posts([
            'post_type'         => \LambAgency\PostTypes\DEPARTMENTS_POST_TYPE,
            'posts_per_page'    => 1,
            'meta_key'		    => DEPARTMENT_META_KEY,
            'meta_value'	    => $key,
        ]);

        return isset($departments[0]) && !is_wp_error($departments[0]) ? $departments[0] : null;
    }


    /**
     * Create a new department based on the title provided
     *
     * @param $title
     * @param $key
     * @return int|\WP_Error
     */
    function createDepartment($title, $key) {
        if(!$title) {
            return null;
        }


        $id = wp_insert_post(array(
            'post_type'     => \LambAgency\PostTypes\DEPARTMENTS_POST_TYPE,
            'post_title'    => trim($title),
            'post_status'   => 'publish'
        ));

        if($id || !is_wp_error($id)) {
            update_field(DEPARTMENT_META_KEY, $key, $id);
            return $id;
        }

        return $id;
    }


    /**
     * Format the department title into a key that can be properly matched in the database.
     *
     * @param string $title
     * @return string
     */
    function formatDepartmentKey($title = '') {
        return sanitize_title($title);
    }

}