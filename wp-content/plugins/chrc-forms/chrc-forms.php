<?php
/*
Plugin Name: CHRC Forms
Plugin URI: https://intranet.chrc.qld.gov.au/
Description: Custom frontend forms for CHRC Intranet.
Version: 1.0
Author: Vandalist
Author URI: https://vandalist.com.au/
*/

if ( !function_exists( 'add_action' ) ) {
    // prevent direct access	
	exit;
}


add_shortcode('chrc-form', 'chrc_form_shortcode');

function chrc_form_shortcode() {    

    $current_user = wp_get_current_user();
    $taxonomy = 'news_articles_category';

    $submitted = isset($_POST['submitted']) ? 1 : 0;
    $no_error = 0;
    $has_error = array(
        'title' => 0,
        'content' => 0,
        'important' => 0
    );

    $post_title = isset($_POST['title']) ? $_POST['title'] : '';
    $content = isset($_POST['editor_content']) ? $_POST['editor_content'] : ''; 
    $category = isset($_POST['category']) ? $_POST['category'] : 0;
    $important = isset($_POST['input-important']) ? $_POST['input-important'] : -1;
    $featured = isset($_POST['featured']) ? $_POST['featured'] : '';
    $attachment_id = isset($_POST['featured_id']) ? $_POST['featured_id'] : '';
    

    $output = '';

    // if form is submitted
    if( $submitted ) {
        if($post_title != '') {
            $no_error = 1;
        } else {
            $has_error['title'] = 1;            
        }

        if($content != '') {
            $no_error = 1;
        } else {
            $has_error['content'] = 1;
        }

        if($important >= 0) {
            $no_error = 1;
        } else {
            $has_error['important'] = 1;
        }
    } 

    if( $no_error ) {

        $post_data = array(
            'post_title'    => $post_title,
            'post_content'  => $content,
            'post_status'   => 'pending',
            'post_author'   => $current_user->ID, 
            'post_type'     => 'news_articles', 
            'post_category' => array($category)
        );
    
        // Insert the post into the database
        $post_id = wp_insert_post($post_data);
    
        if (is_wp_error($post_id)) {
            // There was an error inserting the post
            $output = 'Error: ' . $post_id->get_error_message();
        } else {
            
            if($important) {
                add_post_meta($post_id, '_yoast_wpseo_primary_news_articles_category', 51, true);
            }                    
            
            if($attachment_id) {
                set_post_thumbnail($post_id, $attachment_id);
            }

            // success message
            $output = '<p>Your action has been completed. Please navigate to your next appropriate page via the navigation.</p>';
        }        

    } else {   

        $editor_id = 'frontend_editor';
        $settings = array(
            'textarea_name' => 'editor_content',
            'editor_height' => 300,
            'tinymce'       => true,
            'quicktags'     => true,
        );

        $categories = get_terms(array(
            'taxonomy'   => $taxonomy,
            'hide_empty' => false
        ));

        global $post;

        $current_permalink = get_permalink($post->ID);

        ob_start();

        wp_editor($content, $editor_id, $settings);

        $editor = ob_get_clean();        

        $output = '<form method="post" action="'. $current_permalink .'">';
        $output .= '<div id="chrc-form">';
        $output .= '<div class="gfield"><label for="input-title">Title <span class="required">*</span></label>';    
        $output .= '<input id="input-title" name="title" type="text" value="'. $post_title .'">';

        if($has_error['title']) {
            $output .= '<div class="error">Please add a title to this update.</div>';
        }

        $output .='</div>';
        $output .= '<label>Content <span class="required">*</span></label>';
        $output .= $editor;

        if($has_error['content']) {
            $output .= '<div class="error content">This update should include content.</div>';
        }

        $output .= '<div class="gfield"><label>Featured Image</label>';

        $featured_image = ($featured != '') ? '<img src="'. $featured .'" alt="">' : '';

        $output .= '<div id="featured-image">'. $featured_image .'</div>';
        $output .= '<input id="input-featured" name="featured" type="hidden" value="'. $featured .'">';
        $output .= '<input id="input-attachment-id" name="featured_id" type="hidden" value="'. $attachment_id .'">';
        $class = ($featured != '') ? ' class="hidden" ' : '';
        $output .= '<a href="#" id="link-set-featured"'. $class .'>Set featured image</a>';
        $class = ($featured != '') ? '': ' class="hidden" ';
        $output .= '<a href="#" id="link-remove-featured"'. $class .'>Remove featured image</a>';

        $output .= '</div>';
        $output .= '<div class="gfield"><label for="select-category">Category</label><div class="ginput_container ginput_container_select select-wrap"><select id="select-category" name="category">';
            foreach($categories as $cat) {
                $selected = ($cat->term_id == $category) ? ' selected ' : '';
                $output .= '<option value="'. $cat->term_id .'"'. $selected .'>'. $cat->name .'</option>';
            }
        $output .= '</select></div></div>';
        $output .= '<div class="gfield"><label>Is this an important organisational update to be discussed in toolbox meetings? <span class="required">*</span></label>';
            $output .= '<ul class="gfield_radio">';   
                $output .= '<li><input id="radio-important-1" name="input-important" type="radio" value="51"><label for="radio-important-1">Yes</label></li>';
                $output .= '<li><input id="radio-important-2" name="input-important" type="radio" value="0"><label for="radio-important-2">No</label></li>';
            $output .= '</ul>';
        
        if($has_error['important']) {
            $output .= '<div class="error">Please choose your response to this question.</div>';
        }

        $output .= '</div>';
        $output .= '<div class="gform_footer"><input type="submit" class="button bg-primary bg-hover" value="Submit"><input type="hidden" name="submitted" value="1"></div>';
        $output .= '</div>';
        $output .= '</form>';    
    }

    return $output;
    
}

function enqueue_gutenberg_frontend() {
     wp_enqueue_style('chrc-form-style', plugin_dir_url(__FILE__) . 'style.css', array(), '202409031038');
     wp_enqueue_script('wp-editor');
     wp_enqueue_script('chrc-form-script',  plugin_dir_url(__FILE__) . 'script.js', array('jquery'), '202409031038', true);

}

add_action('wp_enqueue_scripts', 'enqueue_gutenberg_frontend');
