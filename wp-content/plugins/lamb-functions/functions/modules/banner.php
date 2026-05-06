<?php

namespace LambAgency\Module
{
    class Banner extends Module
    {
        public function __construct($type = [], $options = [])
        {
            parent::__construct($type, $options);

            if (isset($this->fields['banner_type']) && $this->fields['banner_type'] == 'video') {

                $slide = [
                    'bannerClass'               => '',
                    'subtitle'                  => '',
                    'title'                     => '',
                    'bgImageURL'                => '',
                    'bgImageMobileURL'          => '',
                    'subtitleAnimationDelay'    => 200,
                    'titleAnimationDelay'       => 200,
                    'hold'                      => '',
                    'buttons'                   => false
                ];


                $slide['subtitle']      = get_sub_field('subtitle');
                $slide['title']         = get_sub_field('title');
                $slide['video_mp4']     = get_sub_field('video_mp4');
                $slide['video_webm']    = get_sub_field('video_webm');
                $slide['video_ogg']     = get_sub_field('video_ogg');

                $this->fields['slides'] = array($slide);
                $this->initSlides();
            }
            elseif (!isset($this->fields['slides'])) {
                $this->fields['slides'] = $this->initDefaultSlide();
            }
            else {
                $this->initSlides();
            }
        }


        /**
         * Add additional banner module classes
         *
         * @param string $type
         */
        protected function addModuleClasses($type = 'default')
        {
            parent::addModuleClasses($type);

            $this->fields['moduleClass'][] = isset($this->fields['size']) && $this->fields['size'] ? 'size-' . $this->fields['size'] : 'size-compact';
            $this->fields['moduleClass'][] = isset($this->fields['banner_type']) && $this->fields['banner_type'] ? $this->fields['banner_type'] : 'image-banner';
        }


        /**
         * Initialises a default image slider
         */
        private function initDefaultSlide()
        {
            global $post;

            $slide = [
                'bannerClass'               => '',
                'subtitle'                  => '',
                'title'                     => '',
                'bgImageURL'                => '',
                'bgImageMobileURL'          => '',
                'subtitleAnimationDelay'    => 200,
                'titleAnimationDelay'       => 200,
                'hold'                      => '',
                'buttons'                   => false
            ];


            // Set the default image
            $bannerImage                = get_field('blog_image', 'option');
            $slide['bgImageURL']        = $bannerImage ? $bannerImage['sizes']['module-bg'] : false;
            $slide['bgImageMobileURL']  = $bannerImage ? $bannerImage['sizes']['module-bg-mobile'] : false;
            $slide['bannerClass']       = $bannerImage ? ' has-bg' : '';



            // Blog listing Page
            if (is_home() || is_category()) {
                $slide['title']  = get_the_title(get_option('page_for_posts')); // Blog listing page title
            }

            // Events Post Type Archive Page
            elseif (is_post_type_archive(\LambAgency\PostTypes\EVENT_POST_TYPE)) {
                $slide['title']  = 'Events';
            }

            // Custom Post Type Archive Page
            elseif (is_post_type_archive()) {
                $slide['title']  = post_type_archive_title('', false);
            }

            // Custom Taxonomy Archive Page
            elseif (is_tax()) {
                $slide['title']  = single_term_title('', false);
            }

            // Single Blog Page
            elseif (is_singular('post')) {

                // Check if feature image should be used
                $useFeatureImage = get_field('feature_image');
                $slide['title'] = get_the_title();

                if (isset($useFeatureImage) && $useFeatureImage) {
                    $slide['bgImageURL']       = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'banner-bg')[0];
                    $slide['bgImageMobileURL'] = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'banner-bg-mobile')[0];
                }
            }

            // Search Results page
            elseif (is_search()) {
                $slide['title'] = 'Search Results';
            }

            // 404 Page
            elseif (is_404()) {
                $slide['title'] = '404';
            }

            // All Other Pages
            else {
                $slide['title'] = get_post_type() == 'tribe_events' ? 'Events' : get_the_title();
                $bannerImage    = get_field('background_image', 'option');
                $slide['bgImageURL']        = $bannerImage ? $bannerImage['sizes']['module-bg'] : false;
                $slide['bgImageMobileURL']  = $bannerImage ? $bannerImage['sizes']['module-bg-mobile'] : false;
                $slide['bannerClass']       = $bannerImage ? ' has-bg' : '';
            }


            $this->fields['slides']     = array($slide);

            return $this->fields['slides'];
        }


        /**
         * Initialises the banner's slides
         */
        private function initSlides()
        {
            if (isset($this->fields['slides']) && $this->fields['slides']) {

                foreach ($this->fields['slides'] as $key => $slide) {

                    $slide['subtitle']       = (isset($slide['subtitle']) && is_string($slide['subtitle'])) ? $slide['subtitle'] : false;
                    $slide['title']          = (isset($slide['title']) && is_string($slide['title'])) ? $slide['title'] : false;
                    $slide['title']          = $slide['title'] && $slide['title'] != '' ? $slide['title'] : get_the_title();


                    // Background Images
                    //---------------------------------

                    $slide['bgImageURL']         = isset($slide['background_image_url']) ? $slide['background_image_url'] : false;
                    $slide['bgImageMobileURL']   = isset($slide['background_image_mobile_url']) ? $slide['background_image_mobile_url'] : false;

                    if (!$slide['bgImageURL'] || !$slide['bgImageMobileURL']) {

                        $bgImage = (isset($slide['background_image']) && is_array($slide['background_image'])) ? $slide['background_image'] : false; // Load background image
                        $bgImage = $bgImage ? : get_field('background_image', 'option'); // Default background image fallback

                        $slide['bgImageURL']         = $slide['bgImageURL'] ? : ($bgImage ? $bgImage['sizes']['module-bg'] : false);
                        $slide['bgImageMobileURL']   = $slide['bgImageMobileURL'] ? : ($bgImage ? $bgImage['sizes']['module-bg-mobile'] : false);
                    }

                    $slide['bannerClass'] = $slide['bgImageURL'] ? ' has-bg' : '';


                    // Video
                    //---------------------------------

                    $slide['bannerMP4URL']   = (isset($slide['video_mp4'])&& is_array($slide['video_mp4'])) ? $slide['video_mp4']['url'] : '';
                    $slide['bannerWEBMURL']  = (isset($slide['video_webm'])&& is_array($slide['video_webm'])) ? $slide['video_webm']['url'] : '';
                    $slide['bannerOGGURL']   = (isset($slide['video_ogg'])&& is_array($slide['video_ogg'])) ? $slide['video_ogg']['url'] : '';


                    // Animation
                    //---------------------------------

                    $slide['subtitleAnimationDelay'] = 200;
                    $slide['titleAnimationDelay']    = $slide['subtitle'] ? 400 : 200;
                    $slide['hold']                   = sizeof($this->fields['slides']) > 1 ? 'data-animate-hold' : '';


                    // Buttons
                    //---------------------------------

                    if (isset($slide['buttons']) && $slide['buttons']) {

                        $delay = $slide['subtitle'] ? 700 : 500;

                        foreach ($slide['buttons'] as $index => $button) {
                            $slide['buttons'][$index]['delay'] = ($delay + ($index * 200));
                            $slide['buttons'][$index]['hold']  = $slide['hold'] ? true : false;
                        }
                    }
                    else {
                        $slide['buttons'] = false;
                    }


                    $this->fields['slides'][$key] = $slide;
                }
            }
        }
    }
}