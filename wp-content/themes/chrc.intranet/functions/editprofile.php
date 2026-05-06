<?php


/**
 * Functionality for pages that allow users to update their profiles.
 */
namespace LambAgency\EditProfile
{

    /**
     * Provide the current thumbnail profile image url for the user for a Gravity Forms field.
     *
     * @param $value
     * @return mixed|null|void
     */
    function gformCurrentProfileImage($value) {
        $user = wp_get_current_user();
        $profileImage = get_field('profile_image', 'user_' . $user->ID);
        return $profileImage['sizes']['thumbnail'];
    }

    add_filter('gform_field_value_current_profile_image', __NAMESPACE__ . '\gformCurrentProfileImage');



    /**
     * Update the user profile image once a profile is updated.
     *
     * @param $user_id
     * @param $feed
     * @param $entry
     */
    function gformUpdateProfileImage($user_id, $feed, $entry) {

        if(!isset($entry[3])) {
            return;
        }

        $imageUrl = $entry[3];



        // Remove the image
        if(!$imageUrl) {
            update_field('profile_image', '', 'user_' . $user_id);
            return;
        }



        // If the image is the same as the last image, don't do anything
        $profileImage = get_field('profile_image', 'user_' . $user_id);
        if($profileImage && isset($profileImage['url']) && $profileImage['url'] == $imageUrl) {
            return;
        }



        // Add the image as an attachment
        $filename       = ABSPATH . str_replace(get_bloginfo('url') . '/', '', $imageUrl);
        $filetype       = wp_check_filetype( basename( $filename ), null );
        $wp_upload_dir  = wp_upload_dir();

        $attachment = array(
            'guid'           => $wp_upload_dir['url'] . '/' . basename( $filename ),
            'post_mime_type' => $filetype['type'],
            'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $filename ) ),
            'post_content'   => '',
            'post_status'    => 'inherit'
        );

        $attach_id = wp_insert_attachment( $attachment, $filename );

        require_once( ABSPATH . 'wp-admin/includes/image.php' );

        $attach_data = wp_generate_attachment_metadata( $attach_id, $filename );
        wp_update_attachment_metadata( $attach_id, $attach_data );



        // Update the image for the user profile
        update_field('profile_image', $attach_id, 'user_' . $user_id);

    }

    add_action('gform_user_updated', __NAMESPACE__ . '\gformUpdateProfileImage', 10, 3);


}