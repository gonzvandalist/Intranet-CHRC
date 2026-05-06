<?php

namespace LambAgency\Component
{
    class Link extends Component
    {
        protected $linkType;
        protected $link;
        protected $title;
        protected $newTab;
        protected $url;
        protected $email;
        protected $phone;
        protected $download;

        public function __construct($component)
        {
            parent::__construct();

            $this->linkType = isset($component['link_type']) ? $component['link_type'] : '';
            $this->title    = isset($component['title']) ? $component['title'] : '';
            $this->newTab   = isset($component['new_tab']) ? $component['new_tab'] : '';
            $this->url      = isset($component['url']) ? $component['url'] : '';
            $this->email    = isset($component['email']) ? $component['email'] : '';
            $this->phone    = isset($component['phone']) ? $component['phone'] : '';
            $this->download = isset($component['file_download']) ? $component['file_download'] : '';

            $this->initLink();
        }

        /**
         * Initialise the link field
         */
        private function initLink()
        {
            switch ($this->linkType) {

                case 'internal' :
                case 'external' :
                    $url = $this->url;
                    break;

                case 'email' :
                    $url    = 'mailto:' . antispambot($this->email);
                    break;

                case 'phone' :
                    $url    = 'tel:' . preg_replace('/[^0-9]/', '', $this->phone);
                    break;

                case 'download' :
                    $url    = wp_get_attachment_url($this->download);
                    break;

                default :
                    $url    = '';
            }

            $this->link = $url;
        }


        /**
         * Render link as anchor element
         *
         * @param bool $includeTitle include anchor title
         */
        public function getLink($includeTitle = true)
        {
            $linkString = '<a href="' . $this->link . '"';
            $linkString .= ($this->newTab) ? ' target="_blank"' : '';
            $linkString .= ' class="link">';

            if ($includeTitle) {
                $linkString .= ($this->title) ? $this->title : '';
            }

            $linkString .= '</a>';

            echo $linkString;
        }


        /**
         * Render link as anchor without title
         */
        public function getSimpleLink()
        {
            $this->getLink(false);
        }
    }
}