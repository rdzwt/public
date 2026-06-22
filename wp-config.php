<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          'YN/R3^OV5iC.Tnq$o0XYUe~vf4a5E[oI;zON-#[oWMPy*FRkT.v=U6(xQwHa1aA;' );
define( 'SECURE_AUTH_KEY',   '/1)@?]j1![7o[_D&pq^?g+mX`u1._.?}(&RTN1lRH@0%g-C9+CdR&qdJxXWj@[Xw' );
define( 'LOGGED_IN_KEY',     '2XxzJ>-M`ob!enk!A~JQ;qQc+6kXxPN|PA #0491#0|3&ycfDhqk2&GMP?Fq8WaC' );
define( 'NONCE_KEY',         'r;Ry5(Oi=R6Y6yw[{8BxP5>$p::QkbZ;7:!%c7F1w9Ju9GKW$I[V]FI/^GTpsei5' );
define( 'AUTH_SALT',         'x?np:Syyb5weOg2% kQPO^bLP[A{x}qp*qD:%)014HZ30xy;Bzh -*m__Vv!=E5h' );
define( 'SECURE_AUTH_SALT',  'ot`XJnAPuf 2ngz`bI<UO<n2w9A7O&EL3{Yh$W/d/)QV;LOnn.|O-9+D$kVK6qTW' );
define( 'LOGGED_IN_SALT',    '4ja5ZuSZ_gf,BQrI{zUNjr~dySo2BC.*qDg0~fdDQOvlU>m/tWa.w6>m~{#>mqCy' );
define( 'NONCE_SALT',        'Y^23BN?Sz=45^rFoN2{/KW<>[u+Yxa|gO?1=8>^b>TuQw4SRQZ9*h$tEa9amasuk' );
define( 'WP_CACHE_KEY_SALT', '<%.^.]c$9y|v8js7*VhNf>Q-;LWl&J5MaZ7Y%K,RtFsJ_M`/oy&CH-^M,Q%`/I&!' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
