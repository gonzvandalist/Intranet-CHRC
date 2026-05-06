<?php

/**
Plugin Name: Advanced Custom Fields: Icon
Description: Adds a custom ACF Icon field
Version: 1.0.0
Author: Lamb Agency
Author URI: http://www.lambagency.com.au
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
**/


function include_field_types_icon($version) {
    include_once('fields/acf-icon-v5.php');
}

add_action('acf/include_field_types', 'include_field_types_icon');