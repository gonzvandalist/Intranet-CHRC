<?php

namespace LambAgency\Module
{
    class Wayfinder extends Module
    {

        /**
         * Returns the wayfinder items for the specified type
         *
         * @return array|bool|mixed|null|void
         */
        public function getWayfinderItems()
        {
            switch ($this->getType()) {

                case 'links' :
                    return get_sub_field('wayfinder_items');

                case 'child' :
                    return get_children([
                        'post_type'         => 'page',
                        'post_status'       => 'publish',
                        'posts_per_page'    => -1,
                        'post_parent'       => get_the_ID(),
                        'orderby'           => 'ID',
                        'order'             => 'ASC'
                    ]);

                default :
                    return [];
            }
        }


        /**
         * @param array|\WP_Post $item
         *
         * @return array
         */
        public function getWayfinderFields($item)
        {
            switch ($this->getType()) {

                case 'links' :
                    return [
                        isset($item['image']) && $item['image'] ? $item['image']['sizes']['square-medium'] : false,
                        isset($item['title']) && $item['title'] ? $item['title'] : false,
                        isset($item['content']) && $item['content'] ? $item['content'] : false,
                        isset($item['link']) && $item['link'] ? $item['link'] : ''
                    ];

                case 'child' :
                    $img = get_field('wayfinder_image', $item->ID);

                    return [
                        $img ? $img['sizes']['square-medium'] : false,
                        $item->post_title,
                        get_field('wayfinder_summary', $item->ID),
                        get_the_permalink($item->ID)
                    ];

                default :
                    return [];
            }
        }
    }
}