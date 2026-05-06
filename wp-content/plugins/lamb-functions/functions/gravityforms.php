<?php

namespace LambAgency\GravityForms
{

    /**
     * Forces Gravity Forms inline scripts to footer (after jQuery has been initialised)
     */
    add_filter('gform_init_scripts_footer', '__return_true');


    /**
     * Modify form tag
     * Force row class
     * Disable HTML5 Validation on Gravity Forms
     *
     * @param string $formTag Original form tag
     *
     * @return mixed Modified form tag
     */
    function updateGFFormTag($formTag)
    {
        // Forced Classes
        $classes = array('row');

        // Match existing classes
        $re = "/(<form[^>]*?)class='([^>]*?)'([^>]*?>)/";
        preg_match_all($re, $formTag, $matches);


        // If class match
        if ($matches[2]) {
            $existingClasses = explode(' ', $matches[2][0]);

            $classes = array_unique(array_merge($classes, $existingClasses));

            $formTag = $matches[1][0] . $matches[3][0];
        }

        // Add classes to form tag
        $tagInjectedData = ' class="' . implode(' ', $classes) . '"';

        // Add no validate to form tag
        $tagInjectedData .= ' novalidate="novalidate">';

        return str_replace('>', $tagInjectedData, $formTag);
    }

    add_filter('gform_form_tag', __NAMESPACE__ . '\updateGFFormTag');


    /**
     * Adjusting the HTML of the submit button to match design
     *
     * @param       $button
     * @param array $form
     *
     * @return string
     */
    function styleSubmitButton($button, array $form)
    {
        $formID     = $form['id'];
        $formLabel  = $form['button']['text'];
        $formClass  = 'button bg-primary bg-hover';

        return '<button type="submit" id="gform_submit_button_' . $formID . '" role="button" class="' . $formClass. '">' . $formLabel . '</button>';
    }

    add_filter('gform_submit_button', __NAMESPACE__ . '\styleSubmitButton', 10, 2);



    /**
     * Specify custom ajax spinner image
     */
    function spinnerURL($imageSrc, $form)
    {
        //	return THEME_IMAGES . 'icons/ajax-loader.gif';
        return '';
    }

    //add_filter('gform_ajax_spinner_url', __NAMESPACE__ . '\spinnerURL', 10, 2);


    /**
     * Disables the automatic scroll to the confirmation anchor
     */
    //add_filter('gform_confirmation_anchor', create_function('', 'return false;'));


    /**
     * Add australian states to the GForms address
     *
     * @param array $addressTypes
     * @param int   $formID
     *
     * @return array
     */
    function addGFAustralianStates(array $addressTypes, $formID)
    {
        $addressTypes['au'] = array(
            'label'       => esc_html__('Australia', 'gravityforms'),
            'zip_label'   => gf_apply_filters('gform_address_zip', $formID, esc_html__('Postcode', 'gravityforms'), $formID),
            'state_label' => gf_apply_filters('gform_address_state', $formID, esc_html__('State', 'gravityforms'), $formID),
            'country'     => 'Australia',
            'states'      => array_merge(array(''), getAUStates())
        );

        return $addressTypes;
    }

    add_filter('gform_address_types', __NAMESPACE__ . '\addGFAustralianStates', 15, 2);


    /**
     * Create array to Australia states
     *
     * @return mixed
     */
    function getAUStates()
    {
        return apply_filters(
            'gform_au_states', array(
                esc_html__('Australian Capital Territory', 'gravityforms'),
                esc_html__('New South Wales', 'gravityforms'),
                esc_html__('Northern Territory', 'gravityforms'),
                esc_html__('Queensland', 'gravityforms'),
                esc_html__('Southern Australia', 'gravityforms'),
                esc_html__('Victoria', 'gravityforms'),
                esc_html__('Tasmania', 'gravityforms'),
                esc_html__('Western Australia', 'gravityforms'),
            )
        );
    }


    /**
     * Update all notification emails before sending.
     * If live site, add backup@lambagency.com.au as BCC recipient
     *
     * @param $notification
     * @param $form
     * @param $entry
     *
     * @return mixed
     */
    function updateNotificationEmails($notification, $form, $entry)
    {
        $notification['subject'] = (isset($notification['fromName']) ? $notification['fromName'] : get_bloginfo('name'))  . ' - ' . $notification['subject'];

        if (defined('DEV_ENVIRONMENT') && !DEV_ENVIRONMENT) {
            $notification['bcc'] = 'archive@lambagency.com.au';
        }

        return $notification;
    }

    add_filter('gform_notification', __NAMESPACE__ . '\updateNotificationEmails', 10, 3);


    /**
     * If field type is 'select', add 'select-wrap' CSS class
     *
     * @param $fieldContent
     * @param $field
     *
     * @return mixed
     */
    function modifyFormInputContent($fieldContent, $field)
    {
        if ($field->type == 'select') {
            $fieldContent = str_replace('ginput_container_select', 'ginput_container_select select-wrap', $fieldContent);
        }

        return $fieldContent;
    }

    add_filter('gform_field_content', __NAMESPACE__ . '\modifyFormInputContent', 10, 2);


    /**
     * Applies a custom CSS class for any matching fields
     *
     * @param array $form
     *
     * @return mixed
     */
    function addCustomCSSClass(array $form)
    {
        foreach ($form['fields'] as &$field) {

            if (isset($field['columnValue'])) {
                $field->cssClass .= ' ' . $field['columnValue'];
            }

            switch ($field->type) {

                case 'select' :
                    $field->cssClass .= ' select-field';
                    break;

                case 'checkbox' :
                    $field->cssClass .= ' checkbox-field';
                    break;

                case 'radio' :
                    $field->cssClass .= ' radio-field';
                    break;

                default :
                    $field->cssClass .= '';
            }
        }

        return $form;
    }

    add_filter('gform_pre_render', __NAMESPACE__ . '\addCustomCSSClass');


    /**
     * Add custom options to gravity form fields
     * Columns - dropdown of column sizes for field (1,2,3)
     *
     * @param $position
     * @param $formID
     */
    function formFieldCustomOptions($position, $formID) {

        // create settings on position 25 (right after Description)
        if ($position == 25) {
            ?>
            <li class="column_setting field_setting">
                <label for="field_column" class="section_label"><?php _e("Columns", "gravityforms"); ?></label>
                <select id="field_column" onchange="SetFieldProperty('columnValue', this.value);">
                    <option value="col col-1-1">1 (Single)</option>
                    <option value="col col-1-2">2 (Double)</option>
                    <option value="col col-1-3">3 (Triple)</option>
                </select>
            </li>
            <?php
        }
    }
    add_action('gform_field_standard_settings', __NAMESPACE__ . '\formFieldCustomOptions', 10, 2);


    /**
     * Add support script for field custom options
     * Initialises fields and loading values
     */
    function editorScript() {
        ?>
        <script type="text/javascript">

            // Add custom field setting to all fields
            jQuery.each(fieldSettings, function(index, value) {
                fieldSettings[index] += ', .column_setting';
            });

            jQuery(document).bind('gform_load_field_settings', function(event, field, form) {

                if (typeof field['columnValue'] !== 'undefined') {
                    jQuery('#field_column').attr('value', field['columnValue']);
                } else {
                    jQuery('#field_column').val(jQuery('#field_column option:first').val());
                    SetFieldProperty('columnValue', jQuery('#field_column').val());
                }
            });
        </script>
        <?php
    }
    add_action('gform_editor_js', __NAMESPACE__ . '\editorScript');


    /**
     * Render the gravity form, handle the generated gravity form string to make fixes for ajax
     *
     * Ajax content removed from gravity form and injected into footer instead. This ensures ajax
     * code is loaded after jQuery.
     *
     * @param array $form        Gravity form variables
     * @param array $fieldValues Populate fields dynamically
     *
     * @return mixed|string|void
     */
    function renderGravityForm($form = [], array $fieldValues = []) {

        global $gravityFormFooterContent;

        $gravityFormString = gravity_form($form['id'], false, false, false, $fieldValues, $form['ajax'], 1, false);

        // Add space to list items to fix grid margin right bug
        $gravityFormString = str_replace('<li', ' <li', $gravityFormString);

        // Additional logic to handle ajax content
        if ($form['ajax']) {

            $regexAjaxTags = "/<iframe.+?<\\/iframe>|<script.+?<\\/script>/"; // Match iframe and script tags
            preg_match_all($regexAjaxTags, $gravityFormString, $matches);

            foreach ($matches[0] as $match) {
                $gravityFormFooterContent .= $match;
            }

            // Remove matching tags from gravity form string
            $gravityFormString = preg_replace ($regexAjaxTags, '', $gravityFormString);

            // Replace ".load(function()" with ".on('load', function()" for Jquery 3 support
            $re = "/.load\\([^f]*function\\(\\)/"; // Match ".load(function()"
            $gravityFormFooterContent = preg_replace ($re, '.on(\'load\', function()', $gravityFormFooterContent);
        }

        return $gravityFormString;
    }


    /**
     * Render gravity form content in footer after jquery loaded
     */
    function gravityFormFooterContent() {
        global $gravityFormFooterContent;
        echo $gravityFormFooterContent;
    }
    add_action( 'wp_footer', __NAMESPACE__ . '\gravityFormFooterContent', 20, 1 );


    /**
     * Fix Gravity Form Tabindex Conflicts
     * http://gravitywiz.com/fix-gravity-form-tabindex-conflicts/
     *
     * @param      $tabIndex
     * @param bool $form
     *
     * @return int
     */
    function gformTabIndexer($tabIndex, $form = false)
    {
        $startingIndex = 1000;

        if ($form && isset($form['id'])) {
            add_filter('gform_tabindex_' . $form['id'], __NAMESPACE__ . '\gformTabIndexer');
        }

        return \GFCommon::$tab_index >= $startingIndex ? \GFCommon::$tab_index : $startingIndex;
    }

    add_filter('gform_tabindex', __NAMESPACE__ . '\gformTabIndexer', 10, 2);


    /**
     * Add custom settings to form
     *
     * @param array $settings
     * @param array $form
     *
     * @return mixed
     */
    function customFormSettings($settings, $form)
    {
        // Gated Content
        $currValue  = (int)rgar($form, 'gated_content');
        $selected   = $currValue == 1 ? ' checked="checked"' : '';

        $settings['Gated Content']['gated_content'] = '
            <tr>
                <th>
                    Gated Content <a href="#" onclick="return false;" onkeypress="return false;" class="gf_tooltip tooltip tooltip_form_honeypot" title="<h6>Gated Content</h6>If checked, a file will be made available to the user once the form is submitted."><i class="fa fa-question-circle"></i></a>
                </th>
                <td>
                    <input type="checkbox" id="gformIsGatedContent" name="gated_content" value="1"' . $selected. ' />
                    <label for="gformIsGatedContent">Gated Content?</label>
                </td>
            </tr>
        ';

        return $settings;
    }
    add_filter('gform_form_settings', __NAMESPACE__ . '\customFormSettings', 10, 2);


    /**
     * Save custom settings when saving form settings
     *
     * @param array $form
     *
     * @return mixed
     */
    function saveCustomSettings($form)
    {
        // force Honeypot to be enabled
        $form['enableHoneypot'] = true;

        // save checkbox value of gated content
        $form['gated_content'] = (int)rgpost('gated_content');

        return $form;
    }
    add_filter('gform_pre_form_settings_save', __NAMESPACE__ . '\saveCustomSettings');


    /**
     * Update confirmation for Gated Content forms
     *
     * @param $confirmation
     * @param $form
     * @param $entry
     * @param $ajax
     *
     * @return string
     */
    function customGatedContentConfirmation($confirmation, $form, $entry, $ajax)
    {
        if (isset($form['gated_content']) && $form['gated_content']) {

            list($attachmentID, $postID) = getAttachmentAndPostID($entry, $form);

            // if ajax submission, update confirmation message to include button to download file
            if ($ajax) {

                $confirmationMessage = getAjaxConfirmationMessage($postID, $form);

                $button = [
                    'button-type'   => 'download',
                    'text'          => 'Download File',
                    'download'      => $attachmentID,
                    'new_tab'       => true
                ];

                $confirmation = $confirmationMessage . '<div class="actions">' . \lamb_acf_button::renderButton($button, false) . '</div>';
            }
            // if redirect, append query string values
            elseif (isset($confirmation['redirect'])) {

                $queryString = 'attID=' . $attachmentID . '&_wpnonce=' .  wp_create_nonce('gatedContent');

                // check for existing query string values
                if (strpos($confirmation['redirect'], '?') !== false) {
                    $appendSymbol = '&';
                }
                else {
                    $appendSymbol = '?';
                }

                $confirmation['redirect'] .= $appendSymbol . $queryString;
            }
        }

        return $confirmation;
    }
    add_filter('gform_confirmation', __NAMESPACE__ . '\customGatedContentConfirmation', 10, 4);


    /**
     * Check for gated content attachment ID field/value
     *
     * @param $entry
     * @param $form
     *
     * @return int|mixed|null|string
     */
    function getAttachmentAndPostID($entry, $form)
    {
        $attachmentID = 0;
        $postID = 0;

        foreach ($form['fields'] as $formField) {
            if ($formField->label == 'AttachmentID') {
                $attachmentID = rgar($entry, $formField->id);
            }

            if ($formField->label == 'PostID') {
                $postID = rgar($entry, $formField->id);
            }
        }

        return [
            $attachmentID,
            $postID
        ];
    }


    /**
     * Returns the confirmation message to show for a gated content ajax submission
     *
     * @param $postID
     * @param $form
     *
     * @return bool|mixed|null|void
     */
    function getAjaxConfirmationMessage($postID, $form)
    {
        if (have_rows('modules', $postID)) {

            while (have_rows('modules', $postID)) {

                the_row();

                $layout = get_row_layout();

                if ($layout == 'form') {
                    // return confirmation message defined in the form module
                    return get_sub_field('confirmation_message');
                }
            }
        }

        // return default confirmation message defined in GF form's settings
        return $form['confirmation']['message'];
    }
}