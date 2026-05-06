<?php

namespace LambAgency\Widgets
{

    class iconMatrixWidget extends \WP_Widget
    {
        /**
         * Sets up the widgets name etc
         */
        public function __construct()
        {
            $widget_ops = array(
                'classname'   => 'icon_matrix',
                'description' => 'Icon matrix wayfinder',
            );
            parent::__construct('icon_matrix_widget', 'Icon Matrix', $widget_ops);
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
            include(locate_template('layouts/sidebar/icon-matrix/icon-matrix.php'));

            $output = ob_get_contents();
            ob_end_clean();

            echo $output;
        }
    }

    add_action('widgets_init', function () {
        register_widget(__NAMESPACE__ . '\iconMatrixWidget');
    });
}