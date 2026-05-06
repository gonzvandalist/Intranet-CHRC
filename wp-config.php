<?php
/**
 * WordPress configuration — environment-variable driven.
 *
 * All secrets and environment-specific values are stored in a .env file
 * at the WordPress root (ABSPATH). The .env file is gitignored and must
 * be created on each server from the .env.example template.
 *
 * Required variables are validated on every request. If any are missing
 * the application will fail fast with a clear error rather than silently
 * operating with bad config.
 *
 * @see .env.example  for the full list of required variables.
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 * @package WordPress
 */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

// ---------------------------------------------------------------------------
// Load environment variables from .env (vlucas/phpdotenv v2.x)
// ---------------------------------------------------------------------------
require ABSPATH . 'vendor/autoload.php';

$dotenv = new Dotenv\Dotenv( ABSPATH );
$dotenv->load();
$dotenv->required([
    'DB_HOST',
    'DB_NAME',
    'DB_USER',
    'DB_PASSWORD',
    'AUTH_KEY',
    'SECURE_AUTH_KEY',
    'LOGGED_IN_KEY',
    'NONCE_KEY',
    'AUTH_SALT',
    'SECURE_AUTH_SALT',
    'LOGGED_IN_SALT',
    'NONCE_SALT',
    'WP_CACHE_KEY_SALT',
])->notEmpty();

// ---------------------------------------------------------------------------
// Database settings
// ---------------------------------------------------------------------------
define( 'DB_NAME',     getenv( 'DB_NAME' ) );
define( 'DB_USER',     getenv( 'DB_USER' ) );
define( 'DB_PASSWORD', getenv( 'DB_PASSWORD' ) );
define( 'DB_HOST',     getenv( 'DB_HOST' ) );
define( 'DB_CHARSET',  'utf8' );
define( 'DB_COLLATE',  '' );

$table_prefix = getenv( 'DB_PREFIX' ) ?: 'wp_';

// ---------------------------------------------------------------------------
// Authentication keys and salts
// All values must be set in .env — generate unique values at:
// https://api.wordpress.org/secret-key/1.1/salt/
// ---------------------------------------------------------------------------
define( 'AUTH_KEY',          getenv( 'AUTH_KEY' ) );
define( 'SECURE_AUTH_KEY',   getenv( 'SECURE_AUTH_KEY' ) );
define( 'LOGGED_IN_KEY',     getenv( 'LOGGED_IN_KEY' ) );
define( 'NONCE_KEY',         getenv( 'NONCE_KEY' ) );
define( 'AUTH_SALT',         getenv( 'AUTH_SALT' ) );
define( 'SECURE_AUTH_SALT',  getenv( 'SECURE_AUTH_SALT' ) );
define( 'LOGGED_IN_SALT',    getenv( 'LOGGED_IN_SALT' ) );
define( 'NONCE_SALT',        getenv( 'NONCE_SALT' ) );
define( 'WP_CACHE_KEY_SALT', getenv( 'WP_CACHE_KEY_SALT' ) );

// ---------------------------------------------------------------------------
// Application settings
// ---------------------------------------------------------------------------
define( 'DEV_ENVIRONMENT', (bool)(int) getenv( 'DEV_ENVIRONMENT' ) );
define( 'ERROR_EMAIL',     getenv( 'ERROR_EMAIL' ) );
define( 'LOG_FILE_NAME',   getenv( 'LOG_FILE_NAME' ) );
define( 'LOG_DB',          (bool)(int) getenv( 'LOG_DB' ) );
define( 'LOG_DB_NAME',     getenv( 'LOG_DB_NAME' ) );

// ---------------------------------------------------------------------------
// WordPress debugging — controlled via .env
// ---------------------------------------------------------------------------
define( 'WP_DEBUG',         (bool)(int) getenv( 'WP_DEBUG' ) );
define( 'WP_DEBUG_DISPLAY', (bool)(int) getenv( 'WP_DEBUG_DISPLAY' ) );
define( 'WP_DEBUG_LOG',     (bool)(int) getenv( 'WP_DEBUG_LOG' ) );

// ---------------------------------------------------------------------------
// Environment type — set to 'production' on live server
// ---------------------------------------------------------------------------
define( 'WP_ENVIRONMENT_TYPE', getenv( 'WP_ENVIRONMENT_TYPE' ) ?: 'production' );

/* That's all, stop editing! Happy publishing. */

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
