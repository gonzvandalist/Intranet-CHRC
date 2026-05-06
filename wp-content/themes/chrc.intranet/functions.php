<?php

require_once('functions/functions.php');
date_default_timezone_set('UTC');

add_action( 'acf/init', 'register_acf_blocks' );
function register_acf_blocks() {
  register_block_type( get_template_directory() . '/layouts/blocks/chrc-polls' );
}

add_filter('acf/load_field/name=poll_question', 'custom_acf_poll_choices');
function custom_acf_poll_choices( $field ) {
  global $wpdb;

  $field['choices'] = [];
  $questions = $wpdb->get_results('select * from lamb_wp_pollsq where pollq_active = 1 order by pollq_timestamp desc');

  foreach ( $questions as $question ) {
    $field['choices'][ $question->pollq_id ] = stripslashes( $question->pollq_question );
  }

  return $field;  
}


function disable_htaccess_for_uploads() {
    $htaccess_file = ABSPATH . '/wp-content/uploads/.htaccess';
    if (file_exists($htaccess_file)) {
        $backup_file = ABSPATH . '/wp-content/uploads/.htaccess_backup';
        if (!rename($htaccess_file, $backup_file)) {
            echo "Error: Failed to disable .htaccess file.";
            return false;
        }
    } else {
        //echo "Error: .htaccess file not found.";
        return false;
    }
    return true;
}

function enable_htaccess_after_uploads() {
    $htaccess_file = ABSPATH . '/wp-content/uploads/.htaccess';
    $backup_file = ABSPATH . '/wp-content/uploads/.htaccess_backup';
    if (file_exists($backup_file)) {
        if (!rename($backup_file, $htaccess_file)) {
            echo "Error: Failed to enable .htaccess file.";
            return false;
        }
    } else {
        echo "Error: Backup .htaccess file not found.";
        return false;
    }
    return true;
}

add_action('gform_pre_submission', 'test_submission', 10, 1);
function test_submission($form) {
    disable_htaccess_for_uploads();
}

add_action('gform_after_create_post_3', 'test_submission_2', 10, 3);
function test_submission_2($form) {
    enable_htaccess_after_uploads();
}

add_filter('template_include', function ($template) {
    if (!is_tax('news_articles_category', 'toolbox-talking-points')) {
        return $template;
    }

    $week = isset($_GET['week']) ? sanitize_text_field(wp_unslash($_GET['week'])) : '';

    if (empty($week)) {
        return $template;
    }

    $weekly_template = get_stylesheet_directory() . '/index-toolbox-weekly.php';

    if (file_exists($weekly_template)) {
        return $weekly_template;
    }

    return $template;
});


add_action('template_redirect', function () {

    // Only allow public access when:
    // - it's the Toolbox Talking Points category
    // - AND it has ?week=YYYY-MM-DD
    if (
        is_tax('news_articles_category', 'toolbox-talking-points') &&
        isset($_GET['week']) &&
        !empty($_GET['week'])
    ) {
        // Stop the SSO redirect for this request
        remove_action('template_redirect', 'redirect_to_microsoft_idp');
    }

}, 0);