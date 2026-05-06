<?php

namespace LambAgency\Module
{
    class Module
    {
        protected $type;
        protected $fields = [];


        /**
         * Module constructor.
         *
         * @param array $type    - The module's type. Defaults to 'default'
         * @param array $options - An associative array of additional options fields to be retrieved.
         *                         This array follows the structure $fieldName => $acfFieldKey
         */
        public function __construct($type = [], $options = [])
        {
            $this->type = $type ? $type : (get_sub_field('type') ? get_sub_field('type') : 'default');

            $this->initFields();
            $this->addOptions($options);
            $this->addBackgroundImages();
            $this->addModuleClasses($this->type);
        }


        /**
         * Dynamically populate fields array based on current layout's fields
         */
        public function initFields()
        {
            $row = acf_get_loop('active');

            if ($row && isset($row['value'])) {

                $layouts = acf_extract_var($row['field'], 'layouts');
                $current = get_row_layout();

                // loop through each layout on the page to find current layout
                foreach ($layouts as $layout) {

                    if ($current && $current !== $layout['name']) {
                        continue;
                    }

                    $subFields = acf_extract_var($layout, 'sub_fields');

                    if (!empty($subFields)) {
                        foreach ($subFields as $subField) {

                            if (!in_array($subField['type'], ['tab', 'message'])) {
                                $this->fields[$subField['name']] = get_sub_field($subField['name']);
                            }
                        }
                    }
                }
            }

            // ensure that a type is added
            if (!isset($this->fields['type'])) {
                $this->fields['type'] = $this->type;
            }
        }


        /**
         * Adds the desktop and mobile background images to the $fields array
         */
        private function addBackgroundImages()
        {
            if (isset($this->fields['background_image']) && $this->fields['background_image']) {
                $this->fields['bgImageURL']       = $this->fields['background_image']['sizes']['module-bg'];
                $this->fields['bgImageMobileURL'] = $this->fields['background_image']['sizes']['module-bg-mobile'];
                $this->fields['moduleClass'][]    = 'has-bg';
            }
        }


        /**
         * Adds additional module classes to the $fields array
         *
         * @param string $type
         */
        protected function addModuleClasses($type = 'default')
        {
            // array of field key and prefix
            $cssFields = [
                ['style_type', ''],
                ['background_colour', 'bg-'],
                ['hide_mobile', '']
            ];

            foreach ($cssFields as $cssField) {
                if (isset($this->fields[$cssField[0]]) && $this->fields[$cssField[0]]) {
                    $this->fields['moduleClass'][] = $cssField[1] . $this->fields[$cssField[0]];
                }
            }

            if (empty($this->fields['moduleClass']['background_colour'])) {
                $this->fields['moduleClass'][] = 'no-bg-colour';
            }

            $this->fields['moduleClass'][] = $type;
        }


        /**
         * Returns the module's classes in string format
         *
         * @param array|string $addClasses
         *
         * @return string
         */
        public function getModuleClasses($addClasses = '')
        {
            if (is_array($addClasses)) {
                $addClasses = ' ' . implode(' ', $addClasses);
            }

            return implode(' ', $this->fields['moduleClass']) . $addClasses;
        }


        /**
         * Adds additional fields to the $field array

         * @param array $addFields
         */
        private function addOptions(array $addFields)
        {
            foreach ($addFields as $key => $addField) {

                // Ensure associative array
                if (is_string($key)) {
                    $this->fields[(string)$key] = get_sub_field($addField);
                }
            }
        }


        /**
         * Outputs animation string
         *
         * @param string $effect
         * @param int    $delay
         * @param int    $duration
         * @param int    $vertOffset
         *
         * @return string
         */
        public static function addAnimation($effect = 'fadeIn', $delay = 0, $duration = 0, $vertOffset = 0)
        {
            $animateStr = 'data-animate="' . $effect . '"';
            $animateStr .= $delay != 0 ? ' data-animate-delay="' . $delay . '"' : '';
            $animateStr .= $duration != 0 ? ' data-animate-duration="' . $duration . '"' : '';
            $animateStr .= $vertOffset != 0 ? ' data-appear-top-offset=" ' . $vertOffset . '"' : '';

            return $animateStr;
        }


        /**
         * Returns the icon class for the specified file type
         *
         * @param string $mimeType
         *
         * @return string
         */
        public function getIconClass($mimeType)
        {
            switch ($mimeType) {

                case 'application/pdf' :
                    return 'licon-file-pdf';

                case 'text/plain' :
                    return 'licon-file-text';

                case 'doc' :
                case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' :
                    return 'licon-file-word';

                case 'application/zip' :
                    return 'licon-file-zip';

                default :
                    return 'licon-download';
            }
        }


        /**
         * Renders out a layout's title block field or the supplied data title block
         *
         * @param array $data
         */
        public function getTitleBlock($data = [])
        {
            if (empty($data) && isset($this->fields['title_block'])) {
                $data = $this->fields['title_block'];
            }

            if (!is_null($data)) {

                $templateData = [
                    'subtitle'  => false,
                    'title'     => false,
                    'intro'     => false
                ];

                $templateData = array_merge($templateData, $data);

                include(locate_template('layouts/components/title-block/title-block.php'));
            }
        }


        /**
         * Renders out a layout's content field or the supplied data content
         *
         * @param array $data
         */
        public function getContent($data = [])
        {
            if (empty($data) && isset($this->fields['content']) && $this->fields['content'] != '') {
                $data['content'] = $this->fields['content'];
            }

            if (!is_null($data) && isset($data['content'])) {

                $templateData = [
                    'content '  => false
                ];

                $templateData = array_merge($templateData, $data);

                if ($templateData['content']) {
                    echo '
                        <div class="content">
                            ' . $templateData['content'] . '
                        </div>
                    ';
                }
            }
        }


        public function getBackgroundImage()
        {
            if (isset($this->fields['background_image']) && is_array($this->fields['background_image'])) {

                $bgImageURL         = $this->fields['bgImageURL'];
                $bgImageMobileURL   = $this->fields['bgImageMobileURL'];

                echo '
                    <div class="module-bg lazy-image" data-src="' . $bgImageURL . '" data-src-mobile="' . $bgImageMobileURL . '"></div>
                ';
            }
        }


        /**
         * @return bool|mixed|null|void
         */
        public function getType()
        {
            return $this->type;
        }


        /**
         * @param bool|mixed|null|void $type
         */
        public function setType($type)
        {
            $this->type = $type;
        }


        /**
         * @return array
         */
        public function getFields()
        {
            return $this->fields;
        }


        /**
         * @param bool|mixed|null|void $fields
         */
        public function setFields($fields)
        {
            $this->fields = $fields;
        }
    }
}


