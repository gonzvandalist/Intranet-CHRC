<?php

namespace LambAgency\Framework
{

    /**
     * Renders out layouts from specified flexible content field
     *
     * @param      $flexibleContent
     * @param bool $tabs
     * @param bool $postID
     */
    function getFlexibleContent($flexibleContent, $tabs = false, $postID = false)
    {
        global $layoutIndex;

        $layouts = [];

        // Setup appropriate postID if on taxonomy page
        if (!$postID && is_tax()) {
            $term = get_term_by( 'slug', get_query_var('term'), get_query_var('taxonomy') );
            $postID = $term->taxonomy . '_' . $term->term_id;
        }

        if (have_rows($flexibleContent, $postID)) {

            if (!$tabs) {

                $layoutIndex = 0;

                // get array of layouts
                while (have_rows($flexibleContent, $postID)) {
                    the_row();
                    list($name, $key) = getRowLayoutComponents(get_row_layout());
                    $layouts[] = $name;
                }
            }


            // loop through each layout and render
            while (have_rows($flexibleContent, $postID)) {
                the_row();
                list($name, $key) = getRowLayoutComponents(get_row_layout());
                getLayout($name, $key);

                if (!$tabs) {
                    $layoutIndex++;
                }
            }


        } else {

            // exclude banner and empty layout if no modules been added to the page
            if (!$tabs) {

                if (defined('DEV_ENVIRONMENT') && DEV_ENVIRONMENT) {
                    getLayout('empty');
                }
            }
        }
    }


    /**
     * Returns an array of name/key values for a specified layout
     *
     * @param string $layout
     *
     * @return array
     */
    function getRowLayoutComponents($layout)
    {
        // split layout name by underscore
        $layoutComponents = explode('_', $layout, 2);

        $name = $layoutComponents[0];

        // if layout key defined in layout name
        if (count($layoutComponents) > 1) {
            $key = $layoutComponents[1];
        } else {
            // Get type from select box
            $type = get_sub_field('type');
            $key = $type ? strtolower(trim($type)) : 'default';
        }

        return [
            $name,
            $key
        ];
    }


    /**
     * Looks at the layout folder and picks out the data requested
     *
     * @param null  $name
     * @param null  $key
     * @param array $params
     */
    function getLayout($name = null, $key = null, $params = [])
    {
        do_action('get_layout', $name);

        $templates = [];
        $name = (string)$name;

        if ('' !== $name) {

            if ('' !== $key) {
                $templates[] = "layouts/{$name}/{$name}-{$key}/{$name}-{$key}.php";
                $templates[] = "layouts/{$name}/{$name}-{$key}.php";
            }

            if (strpos($name, '-') && (empty($key) || $key == 'default')) {
                $templates[] = "layouts/" . substr($name, 0, strpos($name, '-')) . "/" . $name . ".php";
            }

            $templates[] = "layouts/{$name}/{$name}-default.php";
            $templates[] = "layouts/{$name}/{$name}.php";

            if ('' !== $key) {
                $templates[] = "layouts/{$name}-{$key}.php";
            }

            $templates[] = "layouts/{$name}.php";
        }

        locate_template($templates, true, false);
    }
}