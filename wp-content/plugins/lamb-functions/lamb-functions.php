<?php
/**
 * Plugin Name: Lamb Functions
 * Version: 0.3
 * Description: Theme functions
 * Author: Lamb Agency
 * Author URI: http://www.lambagency.com.au
 * Text Domain: lamb-functions
 * Domain Path: /languages
 * @package Lamb Functions
 */


// http://w-shadow.com/blog/2010/09/02/automatic-updates-for-any-plugin/
//require 'plugin-update-checker/plugin-update-checker.php';
//$updateChecker = PucFactory::buildUpdateChecker('http://dev.lambagency.com.au/wp-plugins/lamb-functions.json', __FILE__);



require_once('functions/acf.php');
require_once('functions/ajax.php');
require_once('functions/department.php');
require_once('functions/error-logging.php');
require_once('functions/gravityforms.php');
require_once('functions/error-logging.php');
require_once('functions/framework.php');
require_once('functions/login.php');
require_once('functions/media-taxonomy.php');
require_once('functions/menus.php');
require_once('functions/posttype.php');
require_once('functions/register.php');
require_once('functions/shortcodes.php');
require_once('functions/svg.php');
require_once('functions/TaxonomyUrl.php');
require_once('functions/template-tags.php');
require_once('functions/test-live-setup.php');
require_once('functions/thumbnails.php');
require_once('functions/util.php');
require_once('functions/SamlAttributeService.php');
require_once('functions/user.php');


// modules
require_once('functions/modules/module.php');
require_once('functions/modules/banner.php');
require_once('functions/modules/form.php');
require_once('functions/modules/wayfinder.php');


// components
require_once('functions/components/component.php');
require_once('functions/components/link.php');
require_once('functions/components/button.php');
