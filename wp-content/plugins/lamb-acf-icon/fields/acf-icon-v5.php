<?php

class lamb_acf_icon extends acf_field
{
    protected $iconsDir;


    function __construct()
    {
        $this->name     = 'icon';
        $this->label    = 'Icon';
        $this->category = 'Custom';
        $this->defaults = [
            'return_format'	=> 'array',
            'library' 		=> 'all',
            'min_size'		=> 0,
            'max_size'		=> 0,
            'mime_types'	=> ''
        ];
        
        $this->settings = [
            'path'    => WP_PLUGIN_URL . '/lamb-acf-icon/',
            'dir'     => WP_PLUGIN_DIR . '/lamb-acf-icon/',
            'version' => '1.0.0'
        ];

        $this->iconsDir = get_stylesheet_directory() . '/interface/build/icons';

        add_filter('get_media_item_args',			array($this, 'get_media_item_args'));
        add_filter('wp_prepare_attachment_for_js',	array($this, 'wp_prepare_attachment_for_js'), 10, 3);

        parent::__construct();
    }



    /*
    *  render_field_settings()
    *
    *  Create extra settings for your field. These are visible when editing a field
    *
    *  @type	action
    *  @since	3.6
    *  @date	23/01/13
    *
    *  @param	$field (array) the $field being edited
    *  @return	n/a
    */
    function render_field_settings($field)
    {

    }


    /*
	*  render_field()
	*
	*  Create the HTML interface for your field
	*
	*  @param	$field (array) the $field being rendered
	*
	*  @type	action
	*  @since	3.6
	*  @date	23/01/13
	*
	*  @param	$field (array) the $field being edited
	*  @return	n/a
	*/
    function render_field($field)
    {
        $field              = array_merge($this->defaults, $field);

        $fieldName          = esc_attr($field['name']);

        $iconType   = isset($field['value']['icon-type']) ? esc_attr($field['value']['icon-type']) : '';
        $icon       = isset($field['value']['icon']) ? $field['value']['icon'] : '';
        $customIcon = isset($field['value']['custom']) ? esc_attr($field['value']['custom']) : '';

        $icons      = $this->getIcons();

        $uploader = acf_get_setting('uploader');

        if ($uploader == 'wp') {
            acf_enqueue_uploader();
        }


        // vars
        $o = array(
            'icon'		=> '',
            'title'		=> '',
            'url'		=> '',
            'filesize'	=> '',
            'filename'	=> '',
        );

        $div = array(
            'class'				=> 'acf-file-uploader acf-cf',
            'data-library' 		=> $field['library'],
            'data-mime_types'	=> $field['mime_types'],
            'data-uploader'		=> $uploader
        );

        if ($customIcon) {

            $file = get_post($customIcon);

            if ($file) {
                $o['icon'] = wp_mime_type_icon($file->ID);
                $o['title']	= $file->post_title;
                $o['filesize'] = @size_format(filesize(get_attached_file($file->ID)));
                $o['url'] = wp_get_attachment_url($file->ID);

                $explode = explode('/', $o['url']);
                $o['filename'] = end($explode);
            }


            // url exists
            if ($o['url']) {
                $div['class'] .= ' has-value';
            }
        }
        
        ?>

        <div class="lamb-acf-icon">
            <div class="acf-label all">
                <div class="acf-input-prepend">Icon Type</div>
                <div class="acf-input-wrap">
                    <div class="acf-input">
                        <select name="<?php echo $fieldName . '[icon-type]'; ?>" class="icon-type">
                            <option value="">-- Select --</option>
                            <?php if ($icons) : ?><option value="icon"<?php echo $iconType == 'icon' ? ' selected="selected"' : ''; ?>>Icon Set</option><?php endif; ?>
                            <option value="custom"<?php echo $iconType == 'custom' ? ' selected="selected"' : ''; ?>>Custom Icon</option>
                        </select>
                    </div>
                </div>
            </div>

            <?php if ($icons) : ?>
                <div class="acf-label<?php echo $iconType == 'icon' ? '' : ' hidden'; ?>" data-type="icon">
                    <div class="acf-input-prepend">
                        Icon
                        <a href="#TB_inline?&width=600&height=400&inlineId=iconList" class="thickbox question-icon" title="View Icon List">?</a>
                    </div>
                    <div class="acf-input-wrap">
                        <div class="acf-input">
                            <select name="<?php echo $fieldName . '[icon]'; ?>" class="icon">
                                <option value="">-- Select --</option>
                                <?php foreach ($icons as $currIcon) :
                                    $selected = $currIcon['val'] == $icon ? ' selected="selected"' : '';
                                    echo '<option value="' . $currIcon['val'] . '" data-icon="' . $currIcon['val'] . '"' . $selected . '>' . $currIcon['label'] . '</option>';
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            <?php endif; ?>


            <div class="acf-label<?php echo $iconType == 'custom' ? '' : ' hidden'; ?>" data-type="custom">
                <div class="acf-input-prepend">Custom Icon</div>
                <div class="acf-input-wrap">
                    <div class="acf-input">
                        <div <?php acf_esc_attr_e($div); ?>>
                            <div class="acf-hidden">
                                <?php acf_hidden_input(array('name' => $fieldName . '[custom]', 'value' => $customIcon, 'data-name' => 'id')); ?>
                            </div>
                            <div class="show-if-value file-wrap acf-soh">
                                <div class="file-icon">
                                    <img data-name="icon" src="<?php echo $o['url']; ?>" alt=""/>
                                </div>
                                <div class="file-info">
                                    <p>
                                        <strong data-name="title"><?php echo $o['title']; ?></strong>
                                    </p>
                                    <p>
                                        <strong><?php _e('File name', 'acf'); ?>:</strong>
                                        <a data-name="filename" href="<?php echo $o['url']; ?>" target="_blank"><?php echo $o['filename']; ?></a>
                                    </p>
                                    <p>
                                        <strong><?php _e('File size', 'acf'); ?>:</strong>
                                        <span data-name="filesize"><?php echo $o['filesize']; ?></span>
                                    </p>

                                    <ul class="acf-hl acf-soh-target">
                                        <?php if ($uploader != 'basic') : ?>
                                            <li><a class="acf-icon -pencil dark" data-name="edit" href="#"></a></li>
                                        <?php endif; ?>
                                        <li><a class="acf-icon -cancel dark" data-name="remove" href="#"></a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="hide-if-value">
                                <?php if ($uploader == 'basic') : ?>

                                    <?php if ($field['value'] && !is_numeric($field['value'])) : ?>
                                        <div class="acf-error-message"><p><?php echo $field['value']; ?></p></div>
                                    <?php endif; ?>

                                    <input type="file" name="<?php echo $fieldName . '[custom]'; ?>" id="<?php echo $field['id']; ?>" />

                                <?php else: ?>

                                    <p style="margin:0;"><?php _e('No file selected','acf'); ?> <a data-name="add" class="acf-button button" href="#"><?php _e('Add File', 'acf'); ?></a></p>

                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <?php if ($icons) : ?>
                <div class="modal">

                    <?php
                    add_thickbox();

                    echo '
                        <div id="iconList" class="wrap" style="display: none;">
                            <ul class="iconset">
                    ';

                    foreach ($icons as $icon) : ?>
                        <li><?php echo LambAgency\SVG\svgIcon($icon['val']); ?><span><?php echo $icon['label']; ?></span></li>
                    <?php endforeach;


                    echo '                        
                            </ul>
                        </div>
                    ';

                    ?>


                </div>
            <?php endif; ?>


        </div>
        
        <?php
    }


    /*
	*  validate_value()
	*
	*  This filter is used to perform validation on the value prior to saving.
	*  All values are validated regardless of the field's required setting. This allows you to validate and return
	*  messages to the user if the value is not correct
	*
	*  @type	filter
	*  @date	11/02/2014
	*  @since	5.0.0
	*
	*  @param	$valid (boolean) validation status based on the value and the field's required setting
	*  @param	$value (mixed) the $_POST value
	*  @param	$field (array) the field array holding all the field options
	*  @param	$input (string) the corresponding input name for $_POST value
	*  @return	$valid
	*/
    function validate_value($valid, $value, $field, $input)
    {
        $iconType = $value['icon-type'];

        if ($iconType == '') {
            return 'Icon type is required';
        }

//        if ($iconType == 'icon-set' && $value['icon-set'] == '') {
//            return 'Please specify an icon';
//        }
//
//        if ($iconType == 'custom' && $value['custom'] == '') {
//            return 'Please specify an icon';
//        }

        return $valid;
    }


    /*
	*  update_value()
	*
	*  This filter is applied to the $value before it is saved in the db
	*
	*  @type	filter
	*  @since	3.6
	*  @date	23/01/13
	*
	*  @param	$value (mixed) the value found in the database
	*  @param	$post_id (mixed) the $post_id from which the value was loaded
	*  @param	$field (array) the field array holding all the field options
	*  @return	$value
	*/
    function update_value($value, $post_id, $field)
    {
        $value['html'] = '';

        $supportedIconFormats = array(
            'svg' => 'image/svg+xml',
            'jpg' => 'image/jpeg',
            'png' => 'image/png'
        );

        if ($value['icon-type'] == 'custom') {

            $file = get_post((int)$value['custom']);

            $iconCustomType   = array_search($file->post_mime_type, $supportedIconFormats) ? : false;

            if ($iconCustomType == 'svg') {
                $iconURL = wp_get_attachment_url($file->ID);
                $value['html'] = \LambAgency\SVG\getSVG($iconURL);
            }
            else if ($iconCustomType) {
                $iconURL = wp_get_attachment_image_src($file->ID, 'square-medium')[0];
                $value['html'] = '<img class="custom-icon" src="' . $iconURL . '" />';
            }
        }
        elseif ($value['icon-type'] == 'icon') {
            $value['html'] = \LambAgency\SVG\svgIcon($value['icon']);
        }

        return $value;
    }


    /*
	*  get_media_item_args
	*
	*  description
	*
	*  @type	function
	*  @date	27/01/13
	*  @since	3.6.0
	*
	*  @param	$vars (array)
	*  @return	$vars
	*/

    function get_media_item_args($vars)
    {
        $vars['send'] = true;
        return($vars);
    }


    /*
	*  wp_prepare_attachment_for_js
	*
	*  this filter allows ACF to add in extra data to an attachment JS object
	*
	*  @type	function
	*  @date	1/06/13
	*
	*  @param	{int}	$post_id
	*  @return	{int}	$post_id
	*/

    function wp_prepare_attachment_for_js($response, $attachment, $meta)
    {
        // default
        $fs = '0 kb';

        // supress PHP warnings caused by corrupt images
        if ($i = @filesize(get_attached_file($attachment->ID))) {
            $fs = size_format($i);
        }

        // update JSON
        $response['filesize'] = $fs;

        return $response;
    }


    /*
	*  input_admin_enqueue_scripts()
	*
	*  This action is called in the admin_enqueue_scripts action on the edit screen where your field is created.
	*  Use this action to add CSS + JavaScript to assist your render_field() action.
	*
	*  @type	action (admin_enqueue_scripts)
	*  @since	3.6
	*  @date	23/01/13
	*
	*  @param	n/a
	*  @return	n/a
	*/
    function input_admin_enqueue_scripts()
    {
        // register ACF scripts
        wp_register_script('lamb-acf-icon', $this->settings['path'] . 'js/input.js', array('acf-input'), $this->settings['version']);
        wp_register_style('lamb-acf-icon', $this->settings['path'] . 'css/input.css', array('acf-input'), $this->settings['version']);

        // Chosen
        wp_register_script('chosen', $this->settings['path'] . 'js/chosen.jquery.min.js', array('acf-input', 'jquery'), $this->settings['version']);
        wp_register_style('chosen', $this->settings['path'] . 'css/chosen.min.css', array('acf-input'), $this->settings['version']);

        // scripts
        wp_enqueue_script(array(
            'lamb-acf-icon',
            'chosen',
        ));

        // styles
        wp_enqueue_style(array(
            'lamb-acf-icon',
            'chosen',
        ));
    }


    function getIcons()
    {
        $icons = [];
        $files = scandir($this->iconsDir);

        if ($files) {
            foreach ($files as $icon) {

                // check for '.svg' file extension
                $fileParts = pathinfo($this->iconsDir . '/' . $icon);

                if ($fileParts['extension'] == 'svg') {
                    $icons[] = [
                        'val'   => $fileParts['filename'],
                        'label' => ucwords(str_replace('-', ' ', $fileParts['filename']))
//                        'label' => LambAgency\SVG\getSVG($this->iconsDir . '/' . $icon)
                    ];
                }
            }
        }

        return $icons;
    }
}

// create field
new lamb_acf_icon();