<?php


/**
 * Functionality for pages that allow users to view resources.
 */
namespace LambAgency\Resources
{

    /**
     * Redirect the template to the appropriate link.
     */
    function link_redirection()
    {
        $obj        = get_queried_object();
        if($obj && isset($obj->post_type) && $obj->post_type == \LambAgency\PostTypes\RESOURCES_POST_TYPE && is_single()) {

            $type   = get_field('type');
            $link   = $type ? get_field($type . '_link') : '';

            if($link) {
                wp_redirect( $link );
            } else {
                wp_redirect( home_url( '/404/' ) );
            }

            exit();
        }

    }
    add_action( 'template_redirect', __NAMESPACE__ . '\link_redirection' );

}