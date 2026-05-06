<?php

namespace LambAgency\Util
{
    /**
     * Get link set in theme settings by name
     *
     * @param $linkName - The link identifying name
     *
     * @return string - The link URL
     */
    function getLink($linkName)
    {
        $linkURL = '';

        if (isset($linkName) && $linkName != '') {

            $links = get_field('links', 'option') ? : [];

            foreach ($links as $link) {

                if ($link['name'] == $linkName) {
                    $linkURL = $link['link'];

                    break;
                }
            }
        }

        return $linkURL;
    }


    /**
     * Generate anchor link for email address
     *
     * @param string $emailAddress       - The email address
     * @param string $innerHTML          - Inner HTML to prepend to the anchor content
     * @param string $innerHTMLPlacement - The placement of the optional inner html (prepend|append|override)
     *
     * @return string   - The email address anchor html
     */
    function emailAnchor($emailAddress = '', $innerHTML = '', $innerHTMLPlacement = 'prepend')
    {
        $emailHTML = '<a href="mailto:' . antispambot($emailAddress) . '" target="_blank" rel="noopener noreferrer" class="email">';

        // Override Inner HTML
        if ($innerHTMLPlacement == 'override') {
            $emailHTML .= $innerHTML;
        }
        // Append Inner HTML
        else {
            if ($innerHTMLPlacement == 'append') {
                $emailHTML .= antispambot($emailAddress) . $innerHTML;
            }
            // Prepend Inner HTML
            else {
                $emailHTML .= $innerHTML . antispambot($emailAddress);
            }
        }

        $emailHTML .= '</a>';

        return $emailHTML;
    }


    /**
     * Echo generated email anchor
     *
     * @param string $emailAddress       - The email address
     * @param string $innerHTML          - Inner HTML to prepend to the anchor content
     * @param string $innerHTMLPlacement - The placement of the optional inner html (prepend|append|override)
     *
     * @return string   - Echo out email address anchor html
     */
    function theEmailAnchor($emailAddress = '', $innerHTML = '', $innerHTMLPlacement = 'prepend')
    {
        $emailHTML = $emailAddress ? emailAnchor($emailAddress, $innerHTML, $innerHTMLPlacement) : '';

        echo $emailHTML;
    }


    /**
     * Remove all characters except digits from a phone number
     *
     * @param string $phoneNumber
     *
     * @return mixed
     */
    function formatPhone($phoneNumber = '')
    {
        return preg_replace('/[^0-9]/', '', $phoneNumber);
    }


    /**
     * Generate anchor link for phone number
     *
     * @param string $phoneNumber        - The phone number
     * @param string $innerHTML          - Inner HTML to prepend to the anchor content
     * @param string $innerHTMLPlacement - The placement of the optional inner html (prepend|append|override)
     *
     * @return string   - The phone number anchor html
     */
    function phoneAnchor($phoneNumber = '', $innerHTML = '', $innerHTMLPlacement = 'prepend')
    {
        $phoneHTML = '<a href="tel:' . formatPhone($phoneNumber) . '" class="phone">';

        // Override Inner HTML
        if ($innerHTMLPlacement == 'override') {
            $phoneHTML .= $innerHTML;
        }
        // Append Inner HTML
        else {
            if ($innerHTMLPlacement == 'append') {
                $phoneHTML .= $phoneNumber . $innerHTML;
            }
            // Prepend Inner HTML
            else {
                $phoneHTML .= $innerHTML . $phoneNumber;
            }
        }

        $phoneHTML .= '</a>';

        return $phoneHTML;
    }


    /**
     * Echo generated phone number anchor
     *
     * @param string $phoneNumber        - The phone number
     * @param string $innerHTML          - Inner HTML to prepend to the anchor content
     * @param string $innerHTMLPlacement - The placement of the optional inner html (prepend|append|override)
     *
     * @return string   - Echo out phone number anchor html
     */
    function thePhoneAnchor($phoneNumber = '', $innerHTML = '', $innerHTMLPlacement = 'prepend')
    {
        $phoneHTML = $phoneNumber ? phoneAnchor($phoneNumber, $innerHTML, $innerHTMLPlacement) : '';

        echo $phoneHTML;
    }

    
    /**
     * Renders a template of a button/array of buttons 
     * 
     * @param array $data
     */
    function getButton(array $data = [])
    {
        if (isset($data['buttons']) && $data['buttons']) {

            $defaultAnimation = [
                'effect'    => 'fadeIn',
                'delay'     => 0,
                'interval'  => 200
            ];

            $templateData = [
                'buttons'   => [],
                'container' => true
            ];


            foreach ($data['buttons'] as $index => $button) {

                if (!$button) {
                    continue;
                }

                if (isset($button['button'])) {
                    $button = $button['button'];
                }

                $button['animation']    = isset($button['animation']) ? $button['animation'] : $defaultAnimation['effect'];
                $button['delay']        = isset($button['delay']) ? $button['delay'] : ($defaultAnimation['delay'] + ($index * $defaultAnimation['interval']));
                $button['hold']         = false;

                $data['buttons'][$index] = $button;
            }


            $templateData = array_merge($templateData, $data);

            include(locate_template('layouts/components/buttons/buttons.php'));
        }
    }


    /**
     * Renders a template of the gallery component
     *
     * @param array $data
     */
    function getGallery($data = [])
    {
        if (!is_null($data) && isset($data['gallery'])) {

            $templateData = [
                'images'  => []
            ];

            if ($data['gallery']) {

                $images = [];
                $galleryData = $data['gallery'];

                foreach ($galleryData as $galleryDatum) {

                    $images['title']              = $galleryDatum['title'];
                    $images['caption']            = $galleryDatum['caption'];
                    //image alt text here if needed
                    $images['alt']                = ($galleryDatum['alt']) ? $galleryDatum['alt'] : $galleryDatum['title'];
                    $images['sizes']['small']     = $galleryDatum['sizes']['square-small'];
                    $images['sizes']['medium']    = $galleryDatum['sizes']['square-medium'];
                    $images['sizes']['large']     = $galleryDatum['sizes']['square-large'];

                    array_push($templateData['images'], $images);
                }
            }

            $templateData = array_merge($templateData, $data);

            include(locate_template('layouts/components/gallery/gallery.php'));
        }
    }


    /**
     * Renders a template of a the social icons component
     *
     * @param array $data
     */
    function getSocialIcons($data = [])
    {
        $templateData = [
            'circles'           => false,
            'platforms'         => [
                'facebook',
                'google',
                'instagram',
                'linkedin',
                'twitter',
                'youtube'
            ],
            'social-platforms' => []
        ];

        if (!is_null($data)) {

            // Unset icons from default if set in data
            if (isset($data['platforms'])) {
                unset($templateData['platforms']);
            }

            $templateData = array_merge($templateData, $data);
        }

        for ($i = 0; $i < count($templateData['platforms']); ++$i) {
            $socialURL = get_field($templateData['platforms'][$i], 'option');

            if ($socialURL) {
                $templateData['social-platforms'][$templateData['platforms'][$i]] = $socialURL;
            }
        }

        include(locate_template('layouts/components/social-media/social-media.php'));
    }
}