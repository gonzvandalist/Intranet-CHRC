<?php

namespace LambAgency\Widgets
{

    class staffSearch extends \WP_Widget
    {
        /**
         * Sets up the widgets name etc
         */
        public function __construct()
        {
            $widget_ops = array(
                'classname'   => 'staff_search',
                'description' => 'Staff search box',
            );
            parent::__construct('staff_search_widget', 'Staff Search', $widget_ops);
        }

        /**
         * Outputs the content of the widget
         *
         * @param array $args
         * @param array $instance
         */
        public function widget($args, $instance)
        {
            ob_start();
            include(locate_template('layouts/sidebar/staff-search/staff-search.php'));

            $output = ob_get_contents();
            ob_end_clean();

            echo $output;
        }
    }

    add_action('widgets_init', function () {
        register_widget(__NAMESPACE__ . '\staffSearch');
    });
}