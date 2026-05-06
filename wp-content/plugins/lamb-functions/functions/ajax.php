<?php

namespace LambAgency\Ajax
{

    use const LambAgency\PostTypes\EVENT_POST_TYPE;
    use const LambAgency\PostTypes\BLOG_POST_TYPE;
    use const LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE;


    /**
     * Get blog posts ajax action. Either echos JSON or returns response
     *
     * @param array      $args         - Array of post arguments
     * @param array      $searchFields - An array of key/value fields to search meta data.
     * @param bool|false $return       - True to return response, false will echo response as JSON
     *
     * @return array        - Returns array containing blog posts html, max pages, next_page
     */
    function blogPosts($args = array(), $searchFields = array(), $return = false)
    {
        $defaultArgs = array(
            'post_type'         => 'post',
            'posts_per_page'    => get_option('posts_per_page') // Default set in wordpress admin
        );

        $ajaxConfig = array(
            'templateURL'   => 'layouts/blog/blog-partial.php',
            'emptyMessage'  => 'Sorry, we could\'t find any posts.'
        );

        $postType = !empty($args['post_type']) ? $args['post_type'] : 'post';

        switch ($postType) :
            case 'marketplaces':
                $ajaxConfig['templateURL'] = 'layouts/marketplace/marketplace-partial.php';
                break;
            default:
                $ajaxConfig['templateURL'] = 'layouts/blog/blog-partial.php';
        endswitch;


        if (!empty($args['templateURL'])) {
            $ajaxConfig['templateURL'] =  $args['templateURL'];
        }

        if (!empty($args['post_type'])) {
            $defaultArgs['post_type'] =  $args['post_type'];
        }

        if (isset($_POST['post_type'])) {
            $defaultArgs['post_type']  = $_POST['post_type'];
        }

        if (isset($_POST['taxonomy'])) {
            $defaultArgs['taxonomy'] = $_POST['taxonomy'];
        }

        if (isset($_POST['term'])) {
            $defaultArgs['term'] = intval($_POST['term']);
        }

        return ajaxPostsHTML($defaultArgs, $args, $searchFields, $ajaxConfig, $return);
    }


    /**
     * Get blog posts ajax action. Either echos JSON or returns response
     *
     * @param array      $args         - Array of post arguments
     * @param array      $searchFields - An array of key/value fields to search meta data.
     * @param bool|false $return       - True to return response, false will echo response as JSON
     *
     * @return array        - Returns array containing blog posts html, max pages, next_page
     */
    function featuredPosts($args = array(), $searchFields = array(), $return = false)
    {
        $defaultArgs = array(
            'post_type'         => [BLOG_POST_TYPE, NEWS_ARTICLES_POST_TYPE, EVENT_POST_TYPE],
            'posts_per_page'    => -1
        );

        $searchFields = array(
            array(
                'name'  => 'featured_post',
                'value' => true
            )
        );

        $ajaxConfig = array(
            'templateURL'   => 'layouts/blog/blog-featured-posts/blog-featured-posts-partial.php',
            'emptyMessage'  => 'Sorry, we could\'t find any posts matching your search.'
        );

        return ajaxPostsHTML($defaultArgs, $args, $searchFields, $ajaxConfig, $return);
    }

    /**
     * Get blog posts ajax action. Either echos JSON or returns response
     *
     * @param array      $args         - Array of post arguments
     * @param array      $searchFields - An array of key/value fields to search meta data.
     * @param bool|false $return       - True to return response, false will echo response as JSON
     *
     * @return array        - Returns array containing blog posts html, max pages, next_page
     */
    function updatesSlider($args = array(), $categories = array(), $searchFields = array(), $return = false)
    {
        $defaultArgs = array(
            'post_type'         => [NEWS_ARTICLES_POST_TYPE],
            'posts_per_page'    => 6,
            'tax_query' => array(
                array(
                    'taxonomy' => 'news_articles_category',
                    'field'    => 'term_id',
                    'terms'    => $categories,
                    'operator' => 'IN',
                ),
            ),
        );

        $ajaxConfig = array(
            'templateURL'   => 'layouts/updates-slider/updates-slider-partial.php',
            'emptyMessage'  => 'Sorry, we could\'t find any posts matching your search.'
        );

        return ajaxPostsHTML($defaultArgs, $args, $searchFields, $ajaxConfig, $return);
    }


    /**
     * Main function for returning html output for the requested ajax loaded post type
     *
     * @param array      $defaultArgs   - Array of default post arguments
     * @param array      $args          - Array of optional post arguments
     * @param array      $searchFields  - Array of optional search fields, will be used to construct meta query array({name => value})
     * @param array      $ajaxConfig    - The config for the php get posts call, include template url and empty message.
     * @param bool|false $return        - True to return response, false will echo response as JSON
     *
     * @return array|string - Returns array containing blog posts html, max pages, next_page
     */
    function ajaxPostsHTML($defaultArgs = array(), $args = array(), $searchFields = array(), $ajaxConfig = array(), $return = false)
    {
        $defaultPostsPerPage = 6;

        // Arguments Setup
        //---------------------------------

        $postArgs = array(
            'post_status'       => 'publish',
            'paged'             => 1,
            'posts_per_page'    => $defaultPostsPerPage,
            'order'             => 'DESC',
            'tax_query'         => array(),
        );

        if (is_array($defaultArgs)) {
            $postArgs = array_merge($postArgs, $defaultArgs); // Merge default post arguments with post arguments
        }

        if (is_array($args)) {
            $postArgs = array_merge($postArgs, $args); // Merge optional post arguments with post arguments
        }


        // POST Variables Setup
        //---------------------------------

        if (isset($_POST['page'])) {
            $postArgs['paged']  = intval($_POST['page']);
        }

        if (isset($_POST['posts_per_page'])) {
            $postArgs['posts_per_page'] = intval($_POST['posts_per_page']);
        }

        if (isset($_POST['order'])) {
            $postArgs['order'] = $_POST['order'];
        }

        if (isset($_POST['orderby'])) {
            $postArgs['orderby'] = $_POST['orderby'];
        }

        if (isset($_POST['cat'])) {
            $postArgs['cat'] = intval($_POST['cat']);
        }

        if (isset($_POST['search_fields'])) {
            $searchFields = $_POST['search_fields'];
        }


        // Taxonomy
        //---------------------------------

        if (!empty($postArgs['taxonomy']) && !empty($postArgs['term'])) {
            $taxQuery[] = array(
                'taxonomy' => $postArgs['taxonomy'],
                'field'    => 'term_id',
                'terms'    => array( $postArgs['term'] ),
            );

            $postArgs['tax_query'] = $taxQuery;
        }

        unset($postArgs['taxonomy']);
        unset($postArgs['term']);


        // Custom Search Fields
        //---------------------------------

        if ($searchFields) {

            $metaQuery = array(
                'relation' => 'AND'
            );

            foreach ($searchFields as $searchField) {

                if (!empty($searchField['fields'])) {
                    $relation = !empty($searchField['relation']) ? $searchField['relation'] : 'AND';

                    $subQuery = array(
                        'relation' => $relation
                    );

                    foreach ($searchField['fields'] as $field) {

                        $subQueryValues = [];
                        !empty($field['name']) ? $subQueryValues['key'] = $field['name'] : false;
                        isset($field['value']) ? $subQueryValues['value'] = $field['value'] : false;
                        $subQueryValues['compare'] = !empty($field['compare']) ? $field['compare'] : '=';

                        $subQuery[] = $subQueryValues;
                    }

                    $metaQuery[] = $subQuery;
                }
                else {

                    $metaQueryValues = [];
                    !empty($searchField['name']) ? $metaQueryValues['key'] = $searchField['name'] : false;
                    isset($searchField['value']) ? $metaQueryValues['value'] = $searchField['value'] : false;
                    $metaQueryValues['compare'] = !empty($searchField['compare']) ? $searchField['compare'] : '=';


                    $metaQuery[] = $metaQueryValues;
                }
            }

            $postArgs['meta_query'] = $metaQuery;
        }


        // Posts Query
        //---------------------------------

        $query = new \WP_Query($postArgs);
        $maxPages = $query->max_num_pages;
        $nextPage = intval($postArgs['paged']) + 1;

        $count = 0;

        ob_start();

        if ($query->have_posts()) {

            // Start index bases on page number, index will match post index
            $index = ($postArgs['paged'] - 1) * $postArgs['posts_per_page'];

            while ($query->have_posts()) {
                $query->the_post();

                if (isset($ajaxConfig['templateURL'])) {
                    include(locate_template($ajaxConfig['templateURL']));
                }
                $index++;
                $count++;
            }
        }
        else {
            if ($ajaxConfig['emptyMessage']) {
                echo '<div class="empty-results">' . $ajaxConfig['emptyMessage'] . '</div>';
            }
        }
        wp_reset_postdata();

        $response = ob_get_contents();
        ob_end_clean();


        $response = array(
            'count'     => $count,
            'nextPage'  => $nextPage,
            'maxPages'  => $maxPages,
            'html'      => $response
        );

        if ($return) {
            return $response; // Return response
        } else {
            echo json_encode($response); // Echo JSON response
        }

        exit;
    }
}

namespace
{
    // Posts Ajax
    add_action('wp_ajax_blogPosts', 'LambAgency\Ajax\blogPosts', 10, 2);
    add_action('wp_ajax_nopriv_blogPosts', 'LambAgency\Ajax\blogPosts', 10, 2);

    // Featured Ajax
    add_action('wp_ajax_featuredPosts', 'LambAgency\Ajax\featuredPosts', 10, 2);
    add_action('wp_ajax_nopriv_featuredPosts', 'LambAgency\Ajax\featuredPosts', 10, 2);
}