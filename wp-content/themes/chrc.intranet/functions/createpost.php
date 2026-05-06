<?php


/**
 * Functionality for pages that allow non administrator users to submit new posts.
 */

namespace LambAgency\CreatePost
{

    /** The Gravity Forms form ID for the create post form. */
    const CREATE_POST_TYPE_FORM_ID = 3;


    /**
     * Get the current post that can be edited
     *
     * @return array|null|\WP_Post
     */
    function getEditablePost()
    {

        // Get the form post type
        $currentPostType = get_field('category_post_type');


        // Gather fields based on their post type, so that they can be populated for "edit" pages.
        $postID = isset($_GET['item']) ? (int)$_GET['item'] : 0;
        $post = $postID ? get_post($postID) : null;
        $editUrl = $currentPostType ? \LambAgency\PostTypes\postTypeEditPageUrl($currentPostType, $postID) : '';

        return $currentPostType &&
        $editUrl &&
        $post &&
        !is_wp_error($post) &&
        $post->post_type == $currentPostType &&
        $post->post_status == 'publish' ? $post : null;
    }


    /**
     * Show a 404 page if the current post is not editable and a request has been made.
     */
    function editPostRedirection()
    {

        if (is_page() && get_field('category_post_type')) {
            $postID = isset($_GET['item']) ? $_GET['item'] : '';
            $post = getEditablePost();

            if ($postID && !$post) {
                wp_redirect(home_url('/404/'));
                exit();
            }
        }
    }

    add_action('template_redirect', __NAMESPACE__ . '\editPostRedirection');


    /**
     * Update the 'form post type' hidden field on the page. This allows for certain fields to conditionally show and
     * hide depending on the post_type of the current page.
     *
     * @param $value
     *
     * @return mixed|null|void
     */
    function gformFormPostType($value)
    {

        if (is_page()) {

            $postType = get_field('category_post_type');
            if ($postType) {
                $value = $postType;
            }
        }

        return $value;
    }

    add_filter('gform_field_value_form_post_type', __NAMESPACE__ . '\gformFormPostType');


    /**
     * Provide the current thumbnail feature image url for the post for a Gravity Forms field.
     *
     * @param $value
     *
     * @return mixed|null|void
     */
    function gformCurrentFeatureImage($value)
    {
        $post = getEditablePost();

        return $post ? get_the_post_thumbnail_url($post->ID, 'thumbnail') : '';
    }

    add_filter('gform_field_value_current_feature_image', __NAMESPACE__ . '\gformCurrentFeatureImage');


    /**
     * Provide the current editable post id to the form so it is submittable.
     *
     * @param $value
     *
     * @return mixed|null|void
     */
    function gformCurrentEditPostID($value)
    {
        $post = getEditablePost();

        return $post ? $post->ID : 0;
    }

    add_filter('gform_field_value_edit_post_id', __NAMESPACE__ . '\gformCurrentEditPostID');


    /**
     * Update the category form to show the correct categories for the desired post_type
     *
     * @param $form
     *
     * @return mixed
     */
    function gformCustomPostCategories($form)
    {

        // Get the form post type
        $currentPostType = get_field('category_post_type');


        // Editable fields
        $post = getEditablePost();

        if ($post) {
            $postID = $post->ID;


            // We assume here that the page is setup to be edited, so default fields are prepared
            $form['title'] = str_replace("Create", "Edit", $form['title']);

            $postData['Title'] = $post->post_title;
            $postData['Content'] = $post->post_content;
            $postData['Feature Image'] = get_the_post_thumbnail_url($post->ID, 'thumbnail');


            // Prepare post type custom fields
            switch ($currentPostType) {

                case \LambAgency\PostTypes\MARKETPLACES_POST_TYPE:
                    $postData['Price'] = get_field('price', $postID);
                    $postData['Name'] = get_field('contact_name', $postID);
                    $postData['Contact Number'] = get_field('contact_number', $postID);
                    $postData['Email'] = get_field('contact_email', $postID);
                    break;
            }
        } else {
            $postID = 0;
            $post = null;
            $postData = [];
        }


        // Update fields
        $postDataKeys = array_keys($postData);

        foreach ($form['fields'] as &$field) {

            // Default post data form updates
            if ($postID && in_array($field->label, $postDataKeys)) {
                $field->defaultValue = $postData[$field->label];
            }


            // Update category
            if ($field->type == 'select' && strpos($field->cssClass, 'categories') !== false) {

                $choices = [];
                if ($currentPostType) {
                    $args = [
                        'hide_empty' => false,
                        'orderby'    => 'name',
                    ];

                    $taxonomy = \LambAgency\PostTypes\postTypeTaxonomy($currentPostType);
                    if ($taxonomy) {
                        $terms = get_terms($taxonomy, $args);

                        if ($terms && !($terms instanceof \WP_Error)) {
                            foreach ($terms as $term) {
                                // Exclude Toolbox Talking point category from the drop-down options
                                if (!in_array($term->term_id, [51])) {
                                    $choices[] = [
                                        'text'  => $term->name,
                                        'value' => $term->term_id,
                                    ];
                                }
                            }
                        }
                    }
                }


                $field->choices = $choices;
            }
        }

        return $form;
    }

    add_filter('gform_pre_render_' . CREATE_POST_TYPE_FORM_ID, __NAMESPACE__ . '\gformCustomPostCategories');
    add_filter('gform_pre_validation_' . CREATE_POST_TYPE_FORM_ID, __NAMESPACE__ . '\gformCustomPostCategories');
    add_filter('gform_pre_submission_filter_' . CREATE_POST_TYPE_FORM_ID, __NAMESPACE__ . '\gformCustomPostCategories');
    add_filter('gform_admin_pre_render_' . CREATE_POST_TYPE_FORM_ID, __NAMESPACE__ . '\gformCustomPostCategories');


    /**
     * Force a new post from a Gravity Forms created post to be a certain post_type
     *
     * @param $data
     *
     * @return mixed
     */
    function gformPostTypeSubmission($data)
    {

        if (is_page()) {

            $postType = get_field('category_post_type');
            if ($postType) {
                $data['post_type'] = $postType;
            }
        }

        return $data;
    }

    add_filter('gform_post_data_' . CREATE_POST_TYPE_FORM_ID, __NAMESPACE__ . '\gformPostTypeSubmission');


    /**
     * Run events to complete each post_type with the data from the form submission.
     *
     * @param $post_id
     * @param $lead
     * @param $form
     */
    function gformAfterCreatePost($post_id, $lead, $form)
    {

        //
        // Create the post
        //

        // Automatically publish posts

        if (in_array(get_post_type($post_id), ['post', 'tribe_events', 'news_articles', 'resources', 'marketplaces'])) {

            wp_update_post([
                'ID'          => $post_id,
                'post_status' => 'publish',
            ]);
        }

        // Attach the required category/taxonomy term
        wp_set_post_terms($post_id, [(int)$lead[5]], \LambAgency\PostTypes\postTypeTaxonomy($lead[8]));


        // Checking if the Toolbox meeting point checkbox is checked or not
        if ($lead[8] == \LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE) {
            // Attach the required category/taxonomy term
            wp_set_post_terms($post_id, [(int)$lead[5], (int)$lead['19']], \LambAgency\PostTypes\postTypeTaxonomy($lead[8]));
        }

        update_option( 'test_form', $form );

        // Checking if there is an attachment
        if (!empty($lead[21]) && $lead[21]) {
            //Getting the attachments from the GF field
            $array_file_urls = json_decode( $lead[21], true );

            
            update_option( 'test_array_file_urls', $array_file_urls );

            //Looping through the attachment and adding them to WP media library
            foreach( $array_file_urls as $key => $file_url ) {

                // $sideload = wp_handle_sideload([
                //     'name' => basename( $file_url ),
                //     'type' => wp_check_filetype( $file_url ),
                //     'tmp_name' => $file_url,
                //     'size' => filesize( $file_url ),
                //   ],
                //   [ 'test_form' => false ]
                // );
                // $attachment_id = wp_insert_attachment([
                //     'guid' => $sideload[ 'url' ],
                //     'post_mime_type' => $sideload[ 'type' ],
                //     'post_title' => basename( $sideload[ 'file' ] ),
                //     'post_content' => '',
                //     'post_status' => 'inherit',
                //   ],
                //   $sideload[ 'file' ]
                // );

                $attachment_id = media_sideload_image( $file_url, $post_id, '', 'id' );
                $attachment_title = basename( $file_url );


                $response = wp_remote_get($file_url);
                if (is_wp_error($response)) {
                    update_option( 'test_remote_get', $response->get_error_message() );
                }

                wp_update_post([
                  'ID' => $attachment_id,
                  'post_title' => $attachment_title
                ]);

                $files[] = [
                  'title' => $attachment_title,
                  'file_url' => wp_get_attachment_url( $attachment_id, 'full' )
                ];

                update_option( 'test_file_url', $file_url );
                update_option( 'test_mime', get_allowed_mime_types() );

                update_field( 'file_attachments', $files, $post_id );

                // Attaching the file
                // $filename = basename($file_url);
                // $upload_file = wp_upload_bits($filename, null, file_get_contents($file_url));

                // if (!$upload_file['error']) {
                //     $wp_filetype = wp_check_filetype($filename, null );
                //     $attachment = array(
                //         'post_mime_type' => $wp_filetype['type'],
                //         'post_parent' => $post_id,
                //         'post_title' => preg_replace('/\.[^.]+$/', '', $filename),
                //         'post_content' => '',
                //         'post_status' => 'inherit'
                //     );
                //     $attachment_id = wp_insert_attachment( $attachment, $upload_file['file'], $post_id );
                //     if (!is_wp_error($attachment_id)) {
                //         require_once(ABSPATH . "wp-admin" . '/includes/image.php');
                //         $attachment_data = wp_generate_attachment_metadata( $attachment_id, $upload_file['file'] );
                //         wp_update_attachment_metadata( $attachment_id,  $attachment_data );
                //     }

                //     //Updating the ACF field
                //     $files[] = array("title" => $filename, "file_url" => $upload_file['url']);
                // }
            }

            //Updating the relevant ACF field for the post
            // if(!empty($files)) {
            //     update_field('file_attachments', $files, $post_id);
            // }
        }

        // If this is an event, add post meta
        if ($lead[8] == \LambAgency\PostTypes\EVENT_POST_TYPE) {
            $date = strtotime($lead[6]);

            update_post_meta($post_id, '_EventOrigin', 'events-calendar');
            update_post_meta($post_id, '_EventRecurrence', 'a:3:{s:5:"rules";a:0:{}s:10:"exclusions";a:0:{}s:11:"description";N;}');
            update_post_meta($post_id, '_yoast_wpseo_content_score', '30');
            update_post_meta($post_id, '_EventShowMapLink', '1');
            update_post_meta($post_id, '_EventShowMap', '1');
            update_post_meta($post_id, '_EventAllDay', 'yes');
            update_post_meta($post_id, '_EventStartDate', date('Y-m-d', $date) . ' 00:00:00');
            update_post_meta($post_id, '_EventEndDate', date('Y-m-d', $date) . ' 23:59:59');
            update_post_meta($post_id, '_EventStartDateUTC', gmdate('Y-m-d', $date - 86400) . ' 14:00:00');
            update_post_meta($post_id, '_EventEndDateUTC', gmdate('Y-m-d', $date) . ' 13:59:00');
            update_post_meta($post_id, '_EventDuration', '86399');
            update_post_meta($post_id, '_EventCurrencySymbol', '');
            update_post_meta($post_id, '_EventCurrencyPosition', 'prefix');
            update_post_meta($post_id, '_EventCost', '');
            update_post_meta($post_id, '_EventURL', '');
            update_post_meta($post_id, '_EventTimezone', 'Australia/Brisbane');
            update_post_meta($post_id, '_EventTimezoneAbbr', 'AEST');
            update_post_meta($post_id, '_yoast_wpseo_primary_tribe_events_cat', '21');

            update_field('where', $lead[17], $post_id);
            update_field('general_contact', $lead[18], $post_id);

            tribe_update_event($post_id, []);
        }


        // If this is a marketplace item, add post meta
        if ($lead[8] == \LambAgency\PostTypes\MARKETPLACES_POST_TYPE) {

            update_field('price', $lead[13], $post_id);
            update_field('contact_name', $lead[9], $post_id);
            update_field('contact_number', $lead[10], $post_id);
            update_field('contact_email', $lead[11], $post_id);
        }


        //
        // Editing the post - Includes deleting the previous post and transferring any attached images
        //

        $previousPostID = isset($lead[15]) ? (int)$lead[15] : 0;
        $previousPost = $previousPostID ? get_post($previousPostID) : null;

        if ($previousPost && !is_wp_error($previousPost)) {


            // Remove the previous post
            $slug = $previousPost->post_name;  
            $attachmentID = get_post_thumbnail_id($previousPostID);
            wp_delete_post($previousPostID, true);


            // Set the slug of the previous post, and publish
            wp_update_post([
                'ID'          => $post_id,
                'post_name'   => $slug,
                'post_status' => 'publish',
            ]);

            $previousImageUrl = isset($lead[14]) ? $lead[14] : '';
            if ($attachmentID && $previousImageUrl) {
                set_post_thumbnail($post_id, $attachmentID);
            }
        }
    }

    add_action('gform_after_create_post_' . CREATE_POST_TYPE_FORM_ID, __NAMESPACE__ . '\gformAfterCreatePost', 10, 3);

    function addAttachment($lead)
    {

    }


    /**
     * Once a form submission is complete, remove the lead from the database as a trash collection method.
     *
     * @param $confirmation
     * @param $form
     * @param $lead
     * @param $ajax
     *
     * @return mixed
     */
    function gformAfterSubmissionDeleteLead($confirmation, $form, $lead, $ajax)
    {
        \GFFormsModel::delete_lead($lead['id']);

        return $confirmation;
    }

    add_filter('gform_confirmation_' . CREATE_POST_TYPE_FORM_ID, __NAMESPACE__ . '\gformAfterSubmissionDeleteLead', 500, 4);
}