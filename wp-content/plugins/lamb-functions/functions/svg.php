<?php

namespace LambAgency\SVG
{
    /**
     * Add SVG mime types to allowed list
     *
     * @param $mimes
     *
     * @return mixed
     */
    function addSVGMimeType($mimes)
    {
        $mimes['svg']  = 'image/svg+xml';
        $mimes['svgz'] = 'image/svg+xml';

        return $mimes;
    }
    add_filter('upload_mimes', __NAMESPACE__ . '\addSVGMimeType');


    /**
     * Fixes displaying uploaded SVG images in admin
     */
    function svgSize()
    {
        echo '
            <style>
                .media-icon svg, .media-icon img[src*=".svg"] {
                    width: 100% !important;
                }
            </style>
        ';
    }
    add_action('admin_head', __NAMESPACE__ . '\svgSize');



    /**
     * Generates the html for inline svg icon
     *
     * @param           $iconName   - The name of the icon
     *
     * @return string - The icon html
     */
    function svgIcon($iconName = '') {

        $svgHTML = '';

        if ($iconName) {
            $iconID = 'icon-' . $iconName;

            $svgHTML = '<svg class="icon">';
            $svgHTML .= '<use xlink:href="' . BUILD_URI . 'symbol/icons.svg#' . $iconID . '"/>';
            $svgHTML .= '</svg>';
        }

        return $svgHTML;
    }


    /**
     * Render a SVG image
     *
     * @param $icon
     *
     * @return string
     */
    function getSVG($icon)
    {
        $output = '';

        if (strpos($icon, '.svg') !== false) {
            $icon = str_replace(site_url() .'/', '', $icon);

            $iconPath = ABSPATH . $icon;

            if (file_exists($iconPath) && is_readable($iconPath)) {
                $iconXML = file_get_contents($iconPath); // Suppress warnings
                $output = $iconXML ? : '';

                $output = str_replace('<svg', '<svg class="icon" ', $output);
            }
        }

        return $output;
    }
}