<?php

namespace LambAgency\Saml;

/**
 * SamlAttributeService
 *
 * Decouples the lamb-functions SAML integration from the internals of any
 * specific miniOrange plugin version. All coupling points (meta key name,
 * attribute map) are exposed as WordPress filters so they can be changed
 * via configuration rather than code edits.
 *
 * Tested against:
 *   - miniOrange SAML 2.0 SSO v4.9.28 (free)
 *   - miniOrange SAML 2.0 SSO v5.4.2 (free)
 *
 * To override the meta key when a new plugin version changes it, add this
 * to wp-config.php or a mu-plugin — no changes to this file required:
 *
 *   add_filter( 'lamb_saml_attribute_meta_keys', function( $keys ) {
 *       array_unshift( $keys, 'new_plugin_meta_key' );
 *       return $keys;
 *   });
 *
 * @package LambFunctions
 * @since   1.0.0
 */
class SamlAttributeService
{
    /**
     * WordPress user meta keys to try, in order of priority.
     * The first key that returns a non-empty value is used.
     *
     * Add new keys at the front of this array when upgrading the SAML plugin
     * and the storage key changes — without removing old ones (for backwards
     * compatibility with existing user data).
     *
     * Filterable via: lamb_saml_attribute_meta_keys
     *
     * @var string[]
     */
    private static $defaultMetaKeys = [
        'mo_saml_user_attributes', // miniOrange SAML free/premium v4.x – v5.x
    ];

    /**
     * Maps raw Active Directory attribute names (lowercase) to WordPress
     * field actions. Each entry is:
     *   'ad_attribute_name' => callable( string $value, int $userId )
     *
     * Filterable via: lamb_saml_attribute_map
     *
     * @var array<string, callable>
     */
    private static function defaultAttributeMap(): array
    {
        return [
            'department' => function ( string $value, int $userId ) {
                $postId = \LambAgency\Department\getDepartmentByTitle( $value );
                if ( $postId ) {
                    update_field( \LambAgency\User\DEPARTMENTS_KEY, [ $postId ], 'user_' . $userId );
                }
            },
            'position'   => function ( string $value, int $userId ) {
                update_field( 'job_title', $value, 'user_' . $userId );
            },
            'location'   => function ( string $value, int $userId ) {
                update_field( 'location', $value, 'user_' . $userId );
            },
        ];
    }

    /**
     * Read raw SAML attributes for a user from user meta.
     *
     * Tries each key returned by lamb_saml_attribute_meta_keys in order,
     * returning the first non-empty result. Returns null if no attributes
     * are found under any key.
     *
     * @param  int        $userId
     * @return array|null Attribute array or null if not found.
     */
    public static function getAttributes( int $userId ): ?array
    {
        $metaKeys = apply_filters( 'lamb_saml_attribute_meta_keys', self::$defaultMetaKeys );

        foreach ( $metaKeys as $key ) {
            $raw = get_user_meta( $userId, $key );

            if ( ! empty( $raw ) && isset( $raw[0] ) && is_array( $raw[0] ) ) {
                self::log( "Attributes found under meta key: {$key} for user {$userId}" );
                return $raw[0];
            }
        }

        self::log( "No SAML attributes found for user {$userId}. Tried keys: " . implode( ', ', $metaKeys ) );
        return null;
    }

    /**
     * Apply the attribute map to a set of raw SAML attributes for a user.
     *
     * Each attribute value is normalised (lowercase key, trimmed value) before
     * the mapped callable is invoked. Unknown attributes are silently skipped.
     *
     * @param  array $attributes Raw attribute array from getAttributes().
     * @param  int   $userId
     * @return void
     */
    public static function applyAttributes( array $attributes, int $userId ): void
    {
        $map = apply_filters( 'lamb_saml_attribute_map', self::defaultAttributeMap(), $userId );

        foreach ( $attributes as $key => $data ) {
            $normalisedKey = strtolower( trim( $key ) );
            $value         = isset( $data[0] ) ? trim( $data[0] ) : '';

            if ( isset( $map[ $normalisedKey ] ) && is_callable( $map[ $normalisedKey ] ) ) {
                self::log( "Applying attribute '{$normalisedKey}' = '{$value}' for user {$userId}" );
                call_user_func( $map[ $normalisedKey ], $value, $userId );
            }
        }
    }

    /**
     * Initialise a user's public profile on their first SSO login.
     * Idempotent — safe to call on every login.
     *
     * @param  int $userId
     * @return void
     */
    public static function initialisePublicProfile( int $userId ): void
    {
        if ( ! function_exists( 'get_field' ) ) {
            return;
        }

        if ( ! get_field( 'public_profile_initialised', 'user_' . $userId ) ) {
            update_field( 'public_profile', true, 'user_' . $userId );
            update_field( 'public_profile_initialised', true, 'user_' . $userId );
            self::log( "Public profile initialised for user {$userId}" );
        }
    }

    /**
     * Run a full attribute sync for a user.
     * Reads attributes, applies the map, and initialises the public profile.
     *
     * @param  int $userId
     * @return bool True if attributes were found and applied, false otherwise.
     */
    public static function sync( int $userId ): bool
    {
        if ( ! $userId ) {
            return false;
        }

        $attributes = self::getAttributes( $userId );

        if ( $attributes === null ) {
            self::initialisePublicProfile( $userId );
            return false;
        }

        self::applyAttributes( $attributes, $userId );
        self::initialisePublicProfile( $userId );

        return true;
    }

    /**
     * Conditional logger — only writes when WP_DEBUG is enabled.
     *
     * @param  string $message
     * @return void
     */
    private static function log( string $message ): void
    {
        if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
            error_log( '[LambSamlAttributeService] ' . $message );
        }
    }
}
