<?php

namespace LambAgency\Menus
{
    function registerMenus()
    {
        register_nav_menus(array(
            'header-main'   => __('Header - Main', 'header-main'),
            'footer-main'   => __('Footer - Main', 'footer-main'),
            'quick-links'   => __('Quicklinks', 'quick-links'),
        ));
    }
    add_action('after_setup_theme', __NAMESPACE__ . '\registerMenus');


    /**
     * Add Lamb Agency link to footer legals menu
     *
     * @param $items
     * @param $args
     *
     * @return string
     */
    function addLambLinkToLegalsMenu($items, $args)
    {
        if (in_array($args->theme_location, ['footer-legals'])) {
            $items .= '<li><a href="http://www.lambagency.com.au" target="_blank"' . (!is_front_page() ? ' rel="nofollow"' : '') . '>Lamb Agency</a></li>';
        }

        return $items;
    }
    add_filter('wp_nav_menu_items', __NAMESPACE__ . '\addLambLinkToLegalsMenu', 10, 2);



    class LambNavWalker extends \Walker_Nav_Menu
    {
        private $cpt;
        private $archive;
        private $taxonomy = '';

        public function __construct()
        {
            add_filter('nav_menu_css_class', array(&$this, 'cssClasses'), 10, 2);
            add_filter('nav_menu_item_id', '__return_null');

            $cpt            = get_post_type();
            $this->cpt      = in_array($cpt, get_post_types(array('_builtin' => false)));
            $this->archive  = get_post_type_archive_link($cpt);

            if (is_tax()) {
                $taxonomy = get_queried_object();
                $this->taxonomy = get_term_link($taxonomy);
            }
        }


        public function start_lvl(&$output, $depth = 0, $args = [])
        {
            $output .= '<span class="sub-menu-toggle"></span><ul class="sub-menu">';
        }


        public function end_lvl(&$output, $depth = 0, $args = [])
        {
            $output .= '</ul>';
        }


        public function start_el(&$output, $item, $depth = 0, $args = [], $id = 0)
        {
            parent::start_el($output, $item, $depth, $args, $id);
        }


        public function end_el(&$output, $item, $depth = 0, $args = [])
        {
            parent::end_el($output, $item, $depth, $args);
        }


        public function checkCurrent($classes)
        {
            return preg_match('/(current[-_])|active/', $classes);
        }


        public function display_element($element, &$children_elements, $max_depth, $depth = 0, $args = [], &$output = [])
        {
            $element->is_subitem = ((!empty($children_elements[$element->ID]) && (($depth + 1) < $max_depth || ($max_depth === 0))));

            if ($element->is_subitem) {
                foreach ($children_elements[$element->ID] as $child) {
                    if ($child->current_item_parent || url_compare($this->archive, $child->url)) {
                        $element->classes[] = 'active';
                    }
                }
            }

            $element->is_active = (!empty($element->url) && strpos($this->archive, $element->url));

            if ($element->is_active) {
                $element->classes[] = 'active';
            }

            if ($this->taxonomy) {
                if (strpos($this->taxonomy, $element->url) !== false && strtolower($element->title) != 'home') {
                    $element->classes[] = 'active';
                }
            }

            parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
        }


        public function cssClasses($classes, $item)
        {
            $slug = sanitize_title($item->title);

            // Fix core `active` behavior for custom post types
            if ($this->cpt) {
                $classes = str_replace('current_page_parent', '', $classes);

                if (url_compare($this->archive, $item->url)) {
                    $classes[] = 'active';
                }
            }

            // Remove most core classes
            $classes = preg_replace('/(current(-menu-|[-_]page[-_])(item|parent|ancestor))/', 'active', $classes);
            $classes = preg_replace('/^((menu|page)[-_\w+]+)+/', '', $classes);

            // Re-add core `menu-item` class
            $classes[] = 'menu-item';

            // Re-add core `menu-item-has-children` class on parent elements
            if ($item->is_subitem) {
                $classes[] = 'menu-item-has-children';
            }

            // Add `menu-<slug>` class
            $classes[] = 'menu-' . $slug;

            $classes = array_unique($classes);
            $classes = array_map('trim', $classes);

            return array_filter($classes);
        }
    }


    function url_compare($url, $rel) {
        $url = trailingslashit($url);
        $rel = trailingslashit($rel);
        return ((strcasecmp($url, $rel) === 0));
    }

    add_filter('nav_menu_item_id', '__return_null');
}


