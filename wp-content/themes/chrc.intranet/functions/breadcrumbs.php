<?php

namespace LambAgency\Breadcrumbs
{
    /**
     * Custom breadcrumb implementations for specific pages/archives/post types
     *
     * @param $links
     *
     * @return mixed
     */
    function updateBreadcrumbs($links)
    {
        // if custom permalink is defined for blog page, remove Blog from appearing in breadcrumbs
        if (is_404()) {
            unset($links[1]);
            $links = array_values($links);
        }


        if (is_tax(\LambAgency\PostTypes\RESOURCES_TAXONOMY)) {

            if (isset($links[1]['term']) && $links[1]['term'] instanceof \WP_Term) {
                $resourcesURL = \LambAgency\Util\getLink('resources');

                if ($resourcesURL) {
                    $links[1] = [
                        'url'   => $resourcesURL,
                        'text'  => 'Resources'
                    ];
                }
            }
        }

        return $links;
    }
    add_filter('wpseo_breadcrumb_links', __NAMESPACE__ . '\updateBreadcrumbs');
}