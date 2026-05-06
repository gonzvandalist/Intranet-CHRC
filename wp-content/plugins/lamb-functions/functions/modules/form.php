<?php

namespace LambAgency\Module
{
    class Form extends Module
    {
        private $formType;
        private $form;


        public function __construct($type = [])
        {
            $type = $type ? : get_sub_field('form_type');
            $this->formType = get_sub_field('form_style');

            parent::__construct($type);

            if ($this->formType === 'standard') {
                $this->setFormOptionFields($type);
            }

            if ($this->formType == 'gated') {
                $this->setupGatedForm();
            }
        }


        /**
         * Assigns module's form values defined in the module settings based on the
         * specified form type
         *
         * @param $formType
         */
        public function setFormOptionFields($formType)
        {
            if (have_rows('forms', 'option')) {

                while (have_rows('forms', 'option')) {

                    the_row();

                    $formID = get_sub_field('form_id');

                    // Check for matching form
                    if ($formType == $formID) {

                        $this->form = [
                            'id'               => $formID,
                            'form'             => get_sub_field('form'),
                            'ajax'             => get_sub_field('form_ajax')
                        ];

                        $this->fields['moduleClass'][] = $this->fields['form']['ajax'] ? 'form-ajax' : '';

                        $this->fields['title_block'] = [
                            'subtitle'         => get_sub_field('form_subtitle'),
                            'title'            => get_sub_field('form_title'),
                            'intro'            => get_sub_field('form_intro')
                        ];

                        $this->fields['background_image'] = get_sub_field('form_background_image');

                        if ($this->fields['background_image']) {
                            $this->fields['bgImage']          = $this->fields['background_image'];
                            $this->fields['bgImageURL']       = $this->fields['bgImage'] ? $this->fields['bgImage']['sizes']['module-bg'] : '';
                            $this->fields['bgImageMobileURL'] = $this->fields['bgImage'] ? $this->fields['bgImage']['sizes']['module-bg-mobile'] : '';

                            $this->fields['moduleClass'][] = 'has-bg';
                        }

                        $fields['background_colour'] = get_sub_field('background_colour');

                        if ($fields['background_colour']) {
                            $this->fields['moduleClass'][] = 'bg-' . $fields['background_colour'];
                        }
                    }
                }
            }
        }


        /**
         * Assigns the form's settings for a gated content form
         */
        public function setupGatedForm()
        {
            $this->form = [
                'id'               => 'gated',
                'form'             => get_sub_field('form'),
                'ajax'             => get_sub_field('ajax')
            ];
        }


        /**
         * Sets up any fields to dynamically populate the values
         *
         * @return array
         */
        public function getFieldValues()
        {
            $fieldValues = [];

            if ($this->formType == 'gated') {
                if (isset($this->fields['file']) && isset($this->fields['file']['id'])) {
                    $gatedFileID = $this->fields['file']['id'];

                    if ($gatedFileID) {
                        $fieldValues['attachment-id'] = $gatedFileID;
                    }
                }
            }

            return $fieldValues;
        }


        /**
         * @return mixed
         */
        public function getFormType()
        {
            return $this->formType;
        }

        /**
         * @param mixed $formType
         */
        public function setFormType($formType)
        {
            $this->formType = $formType;
        }

        /**
         * @return mixed
         */
        public function getForm()
        {
            return $this->form;
        }

        /**
         * @param mixed $form
         */
        public function setForm($form)
        {
            $this->form = $form;
        }
    }
}