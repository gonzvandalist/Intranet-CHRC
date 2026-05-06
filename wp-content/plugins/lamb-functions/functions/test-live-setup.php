<?php

function liveEnvironmentCheck()
{
    $option     = 'checkLiveEnvironment';
    $currValue  = get_option($option);
    $currTime   = time();
    $frequency  = '+2 hours';
    $nextCheck  = strtotime(date('G:i', strtotime($frequency)));


    // check that the option exists
    if (false !== $currValue) {

        // check that the current time is after the saved time
        if ($currTime > $currValue) {

            switch(isset($_SERVER['SERVER_NAME']) ? strtolower($_SERVER['SERVER_NAME']) : '') {

                case 'local' :
                case 'dev.lambagency.com.au' :
                    break;

                default :
                    liveEnvironment();
                    break;
            }

            // update the option for the next time to check
            update_option($option, $nextCheck, false);
        }
    }
    else {
        add_option($option, $nextCheck, false);
    }
}
add_action('init', 'liveEnvironmentCheck');


/**
 * Check the environment constant value to check whether the site is running in DEV mode
 *
 * Only the live server should be hitting this function
 */
function liveEnvironment()
{
    $devEnv = DEV_ENVIRONMENT;

    if ($devEnv) {

        // set up email
        $to         = 'dev@lambagency.com.au';
        $subject    = home_url('/') . ' is not currently set to live!';
        $message    = '<p>' . $subject . ' If this isn\'t the live site, please add the server to the switch statement above</p>';
        $headers[]  = 'From: dev@lambagency.com.au';
        $headers[]  = 'Cc: ian@lambagency.com.au';
        $headers[]  = 'Content-Type: text/html; charset=UTF-8';

        wp_mail($to, $subject, $message, $headers);
    }
}
