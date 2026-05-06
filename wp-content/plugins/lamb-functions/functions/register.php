<?php

namespace LambAgency\Register
{
    /**
     * Hides username field
     */
    function registrationStyling()
    {
        echo '
        <style>
            #registerform > p:first-child{
                display: none;
            }
        </style>
    ';
    }
    add_action('login_head', __NAMESPACE__ . '\registrationStyling');


//    /**
//     * Remove error for username, only show error for email only.
//     *
//     * @param $wpError
//     * @param $sanitizedUserLogin
//     * @param $userEmail
//     *
//     * @return mixed
//     */
//    function validateRegistration($wpError, $sanitizedUserLogin, $userEmail)
//    {
//        if (isset($wpError->errors['empty_username'])){
//            unset($wpError->errors['empty_username']);
//        }
//
//        if (isset($wpError->errors['username_exists'])){
//            unset($wpError->errors['username_exists']);
//        }
//
//        return $wpError;
//    }
//    add_filter('registration_errors', __NAMESPACE__ . '\validateRegistration', 10, 3);
//
//
//    /**
//     * Set username as the specified email address
//     */
//    function setUsernameAsEmail()
//    {
//        if (isset($_POST['user_login']) && isset($_POST['user_email']) && !empty($_POST['user_email'])){
//            $_POST['user_login'] = $_POST['user_email'];
//        }
//    };
//    add_action('login_form_register', __NAMESPACE__ . '\setUsernameAsEmail');
}