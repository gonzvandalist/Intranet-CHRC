<?php

namespace LambAgency\Component
{
    class Button extends Link
    {

        protected $buttonColour;
        protected $buttonClass;
        protected $animation;

        public function __construct($component)
        {
            parent::__construct($component);

            $this->buttonColour = $component['button_colour'];

            $this->animation  = [
                'effect'    => isset($component['animation']) && $component['animation'] ? $component['animation'] : '',
                'delay'     => isset($component['delay']) && $component['delay'] ? $component['delay'] : 0,
                'hold'      => isset($component['hold']) && $component['hold'] ? ' data-animate-hold' : ''
            ];

            $this->buttonClass();
        }

        private function buttonClass() {
            $this->buttonClass = isset($this->buttonColour) && $this->buttonColour != '' ? ' bg-' . $this->buttonColour : ' bg-primary';

            if ($this->animation['effect'] != '') {
                $this->buttonClass .= ' animated';
            }
        }

        public function getButton()
        {

            $linkString = '<a href="' . $this->link . '"';
            $linkString .= ($this->newTab) ? ' target="_blank"' : '';
            $linkString .= ' class="button bg-hover ' . $this->buttonClass . '"';
            $linkString .= $this->animation['hold'] . ' ' . \LambAgency\Module\Module::addAnimation($this->animation['effect'], $this->animation['delay']);
            $linkString .= ' role="button">';
            $linkString .= $this->title;
            $linkString .= '</a>';

            echo $linkString;
        }
    }
}