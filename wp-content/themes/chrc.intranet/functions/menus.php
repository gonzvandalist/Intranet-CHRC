<?php

namespace LambAgency\Custom
{

    if(class_exists('\LambAgency\Menus\LambNavWalker')) {
        class CustomNavWalker extends \LambAgency\Menus\LambNavWalker
        {
            public function start_lvl(&$output, $depth = 0, $args = [])
            {
                parent::start_lvl($output, $depth, $args);
            }


            public function end_lvl(&$output, $depth = 0, $args = [])
            {
                parent::end_lvl($output, $depth, $args);
            }


            public function start_el(&$output, $item, $depth = 0, $args = [], $id = 0) {
                parent::start_el($output, $item, $depth, $args, $id);
            }


            public function end_el(&$output, $item, $depth = 0, $args = []) {
                parent::end_el($output, $item, $depth, $args);
            }
        }


        class HeaderNavWalker extends \LambAgency\Menus\LambNavWalker
        {
            public function start_lvl(&$output, $depth = 0, $args = [])
            {
                parent::start_lvl($output, $depth, $args);
            }


            public function end_lvl(&$output, $depth = 0, $args = [])
            {
                parent::end_lvl($output, $depth, $args);
            }


            public function start_el(&$output, $item, $depth = 0, $args = [], $id = 0) {
                $test = '';
                parent::start_el($output, $item, $depth, $args, $id);

                if($item->type == 'post_type_archive' || $item->object == 'news_articles_category') {
                    
                    $archiveColours = get_field('archive_colours', 'options');

                    foreach ($archiveColours as $archiveColour) {
                        if($archiveColour['post_types'] == $item->object) {
                            $colour = $archiveColour['page_colour'];
                        }
                    }

                } else {
                    $colour = get_field('page_colour', $item->object_id);
                }


                $output .= "<div class='hover" . (!empty($colour) ? ' bg-'. $colour : '') . "'></div>";
            }


            public function end_el(&$output, $item, $depth = 0, $args = []) {
                parent::end_el($output, $item, $depth, $args);
            }
        }
    }
}