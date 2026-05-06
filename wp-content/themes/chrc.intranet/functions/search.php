<?php

namespace LambAgency\Search
{

    function search($arg = [], $return = false)
    {
        $response = [];

        if (!empty($_POST['s']) || !empty($arg['s'])) {
            $searchQuery = !empty($arg['s']) ? $arg['s'] : $_POST['s'];
            $postPerPage = !empty($arg['posts_per_page']) ? $arg['posts_per_page'] : 5;


            // Resources
            //----------------------------------------------------

            $query_args = array(
                'post_status'               => array('publish'),
                'post_type'                 => array(\LambAgency\PostTypes\RESOURCES_POST_TYPE),
                'posts_per_page'            => $postPerPage,
                'posts_per_archive_page'    => $postPerPage,
                's'                         => $searchQuery
            );

            $query = new \WP_Query($query_args);

            if (!empty($query->posts)) {
                $response['resources'] = array(
                    'title'     => 'Resources',
                    'results'   => []
                );

                foreach ($query->posts as $post) {
                    $type   = get_field('type', $post->ID);
                    $link   = $type ? get_field($type . '_link', $post->ID) : '';

                    $response['resources']['results'][] = array(
                        'ID'    => $post->ID,
                        'title' => $post->post_title,
                        'url'   => $link
                    );
                }
            }


            // Resource Categories
            //----------------------------------------------------

            $parentResourceCategories = get_terms(array(
                'taxonomy'   => array(\LambAgency\PostTypes\RESOURCES_TAXONOMY),
                'hide_empty' => true,
                'parent' => 0
            ));

            $excludeCategories = [];
            foreach ($parentResourceCategories as $category) {
                $excludeCategories[] = $category->term_id;
            }

            $query_args = array(
                'taxonomy'      => array(\LambAgency\PostTypes\RESOURCES_TAXONOMY),
                'hide_empty'    => true,
                'exclude'       => $excludeCategories,
                'number'        => $postPerPage,
                'search'        => $searchQuery
            );

            $resourceCategories = \get_terms($query_args);

            if (!empty($resourceCategories)) {
                $response['resources-categories'] = array(
                    'title'     => 'Resource Categories',
                    'results'   => []
                );

                foreach ($resourceCategories as $category) {
                    $response['resources-categories']['results'][] = array(
                        'ID'    => $category->term_id,
                        'title' => $category->name,
                        'url'   => get_term_link($category->term_id)
                    );
                }
            }

            // News
            //----------------------------------------------------

            $userID = get_current_user_id();
            $departments = get_field('departments', 'user_' . $userID);

            $metaQueries = array(
                'relation'  => 'OR'
            );

            if ($departments) {
                foreach ($departments as $department) {
                    $metaQueries[] = array(
                        'key'       => 'departments',
                        'value'     => '"' . $department->ID . '"',
                        'compare'   => 'LIKE'
                    );
                }
            }

            $metaQueries[] = array(
                'relation'  => 'OR',
                array(
                    'key'       => 'departments',
                    'compare'   => 'NOT EXISTS'
                ),
                array(
                    'key'       => 'departments',
                    'value'     => '',
                    'compare'   => '='
                )
            );

            $query_args = array(
                'post_status'               => array('publish'),
                'post_type'                 => array(\LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE),
                'posts_per_page'            => $postPerPage,
                'posts_per_archive_page'    => $postPerPage,
                's'                         => $searchQuery,
                'meta_query'                => $metaQueries
            );

            $newsQuery = new \WP_Query($query_args);


            if (!empty($newsQuery->posts)) {
                $response['news'] = array(
                    'title'     => 'Updates',
                    'results'   => []
                );

                foreach ($newsQuery->posts as $post) {
                    $response['news']['results'][] = array(
                        'ID'    => $post->ID,
                        'title' => $post->post_title,
                        'url'   => get_the_permalink($post->ID)
                    );
                }
            }

            // Posts
            //----------------------------------------------------

            $query_args = array(
                'post_status'               => array('publish'),
                'post_type'                 => array(\LambAgency\PostTypes\BLOG_POST_TYPE),
                'posts_per_page'            => $postPerPage,
                'posts_per_archive_page'    => $postPerPage,
                's'                         => $searchQuery
            );
            $query = new \WP_Query($query_args);

            if (!empty($query->posts)) {
                $response['posts'] = array(
                    'title'     => 'Blog Posts',
                    'results'   => []
                );

                foreach ($query->posts as $post) {
                    $response['posts']['results'][] = array(
                        'ID'    => $post->ID,
                        'title' => $post->post_title,
                        'url'   => get_the_permalink($post->ID)
                    );
                }
            }

            // Pages
            //----------------------------------------------------

            $query_args = array(
                'post_status'               => array('publish'),
                'post_type'                 => array('page'),
                'posts_per_page'            => $postPerPage,
                'posts_per_archive_page'    => $postPerPage,
                's'                         => $searchQuery
            );
            $query = new \WP_Query($query_args);

            if (!empty($query->posts)) {
                $response['pages'] = array(
                    'title'     => 'Pages',
                    'results'   => []
                );

                foreach ($query->posts as $post) {
                    $response['pages']['results'][] = array(
                        'ID'    => $post->ID,
                        'title' => $post->post_title,
                        'url'   => get_the_permalink($post->ID)
                    );
                }
            }

            // Events
            //----------------------------------------------------

            $query_args = array(
                'post_status'               => array('publish'),
                'post_type'                 => array(\LambAgency\PostTypes\EVENT_POST_TYPE),
                'posts_per_page'            => $postPerPage,
                'posts_per_archive_page'    => $postPerPage,
                's'                         => $searchQuery
            );

            $query = new \WP_Query($query_args);

            if (!empty($query->posts)) {
                $response['events'] = array(
                    'title'     => 'Events',
                    'results'   => []
                );

                foreach ($query->posts as $post) {
                    $response['events']['results'][] = array(
                        'ID'    => $post->ID,
                        'title' => $post->post_title,
                        'url'   => get_the_permalink($post->ID)
                    );
                }
            }
        }

        if ($return) {
            return $response; // Return response
        } else {
            echo json_encode($response); // Echo JSON response
        }

        exit;
    }
}
