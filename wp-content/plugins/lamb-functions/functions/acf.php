<?php

namespace LambAgency\ACF
{
    /**
     *  Hide ACF menu for users not in 'Lamb Agency' role
     */
    function removeACFMenu()
    {
        if (!in_array('administrator', wp_get_current_user()->roles)) {
            remove_menu_page('edit.php?post_type=acf-field-group');
        }
    }

    add_action('admin_menu', __NAMESPACE__ . '\removeACFMenu', 100);


    /**
     * Create ACF option pages
     */
    function addAdminOptionsPages()
    {
        if (function_exists('acf_add_options_page') && in_array('administrator', wp_get_current_user()->roles)) {

            acf_add_options_page(array(
                'page_title'  => 'Theme General Settings',
                'menu_title'  => 'Theme Settings',
                'menu_slug'   => 'theme-settings',
                'capability'  => 'edit_posts',
                'redirect'    => false
            ));

            acf_add_options_sub_page(array(
                'page_title'  => 'Module Settings',
                'menu_title'  => 'Module Settings',
                'slug'        => 'module-settings',
                'parent_slug' => 'theme-settings',
            ));

            acf_add_options_sub_page(array(
                'page_title'  => 'Config',
                'menu_title'  => 'Config',
                'slug'        => 'config',
                'parent_slug' => 'theme-settings',
            ));
        }
    }
    add_action('init', __NAMESPACE__ . '\addAdminOptionsPages');


    /**
     * Dynamically populates colour options for any field with the name 'colour'
     *
     * @param array $field
     *
     * @return array
     */
    function colourChoices(array $field)
    {
        $field['choices'] = array();

        if (have_rows('colours', 'option')) {

            while (have_rows('colours', 'option')) {

                the_row();

                $value = get_sub_field('value');
                $label = get_sub_field('label');

                $field['choices'][$value] = $label;
            }
        }

        return $field;
    }

    add_filter('acf/load_field/name=button_colour', __NAMESPACE__ . '\colourChoices');


    /**
     * Dynamically populates colour options for any field with the name 'background_colour'
     *
     * @param array $field
     *
     * @return array
     */
    function backgroundColourChoices(array $field)
    {
        $field['choices'] = array();

        if (have_rows('background_colours', 'option')) {

            while (have_rows('background_colours', 'option')) {

                the_row();

                $value = get_sub_field('value');
                $label = get_sub_field('label');

                $field['choices'][$value] = $label;
            }
        }

        return $field;
    }

    add_filter('acf/load_field/name=page_colour', __NAMESPACE__ . '\backgroundColourChoices');
    add_filter('acf/load_field/name=background_colour', __NAMESPACE__ . '\backgroundColourChoices');


    /**
     * Dynamically populates icon options for any field with the name 'button_icon'
     *
     * @param array $field
     *
     * @return array
     */
    function buttonIconChoices(array $field)
    {
        $field['choices'] = array();

        if (have_rows('button_icons', 'option')) {

            while (have_rows('button_icons', 'option')) {

                the_row();

                $value = get_sub_field('value');
                $label = get_sub_field('label');

                $field['choices'][$value] = $label;
            }
        }

        if (empty($field['choices'])) {
            $field['choices']['fa-arrow-right'] = 'Arrow Right';
        }

        return $field;
    }

    add_filter('acf/load_field/name=button_icon', __NAMESPACE__ . '\buttonIconChoices');


    /**
     * Dynamically populates button icon position options for any field with the name 'button_icon_position'
     *
     * @param array $field
     *
     * @return array
     */
    function buttonIconPositionChoices(array $field)
    {
        $field['choices']['left']      = 'Left';
        $field['choices']['far-left']  = 'Far Left';
        $field['choices']['right']     = 'Right';
        $field['choices']['far-right'] = 'Far Right';

        return $field;
    }

    add_filter('acf/load_field/name=button_icon_position', __NAMESPACE__ . '\buttonIconPositionChoices');


    /**
     * Dynamically populates form options
     *
     * @param array $field
     *
     * @return array
     */
    function formTypeChoices(array $field)
    {
        $field['choices'] = array();
        if (have_rows('forms', 'option')) {

            while (have_rows('forms', 'option')) {

                the_row();

                $value = get_sub_field('form_id');
                $label = ucwords(str_replace('-', ' ', $value));

                $field['choices'][$value] = $label;
            }
        }

        return $field;
    }

    add_filter('acf/load_field/name=form_type', __NAMESPACE__ . '\formTypeChoices');




    function updateCategoryChoices(array $field)
    {
        $field['choices'] = array();

        $taxonomy = 'news_articles_category';
        $terms = get_terms($taxonomy);


        foreach ( $terms as $term ):

                $field['choices'][$term->term_id] = $term->name;

        endforeach;


        return $field;
    }

    add_filter('acf/load_field/name=update_categories', __NAMESPACE__ . '\updateCategoryChoices');
}