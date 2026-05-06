<?php

namespace LambAgency\Widgets
{

    /**
     * Update the sidebar category widget to show the categories from the correct post type
     *
     * @param array $args
     * @return array
     */
    function widgetCategoriesDropDownArgs($args = [])
    {

        if ( is_post_type_archive()) {
            $postType = get_query_var( 'post_type' );
            if ( is_array( $postType ) ) {
                $postType = reset( $postType );
            }

            if($postType) {
                $args['taxonomy'] = \LambAgency\PostTypes\postTypeTaxonomy($postType);
            }

        } else if ( is_tax() || is_tag() || is_category() ) {
            $term = get_queried_object();

            if ( $term ) {
                $args['taxonomy'] = $term->taxonomy;
            }

        } else if ( is_page() ) {

            $postType = get_field('category_post_type');
            if($postType) {
                $args['taxonomy'] = \LambAgency\PostTypes\postTypeTaxonomy($postType);
            }

        }
        else if ( is_single() ) {
            $postType = get_post_type();

            if($postType) {
                $args['taxonomy'] = \LambAgency\PostTypes\postTypeTaxonomy($postType);
            }
        }


        return $args;
    }
    add_filter('widget_categories_args', __NAMESPACE__ . '\widgetCategoriesDropDownArgs', 10, 1);


    /**
     * Initialise Specific widget areas
     */
    function widgets_init() {
        register_sidebar( array(
            'name'          => __( 'Page' ),
            'id'            => 'page',
            'description'   => __( 'Add widgets here to appear in your sidebar.' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        ) );
    }
    add_action( 'widgets_init', __NAMESPACE__ . '\widgets_init' );


    require_once(dirname(__FILE__) . '/widgets/icon-matrix.php');
    require_once(dirname(__FILE__) . '/widgets/staff-search.php');
}

