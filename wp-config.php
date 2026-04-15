<?php
define('WP_HOME', 'http://localhost/Nguyen_Hoang_Duc/wordpress');
define('WP_SITEURL', 'http://localhost/Nguyen_Hoang_Duc/wordpress');
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'demo' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'YIEPyJ8v9|{w{c!Vt^RI].;`_P(&5mC*+|PMV%_: 7&^Ixad^{U-$QzH%5VrI?7-' );
define( 'SECURE_AUTH_KEY',  '`;D|_9DSr>MQ<|%i4I u.$.8F8{&q`}^{w|!@Ok/(juM,+q7X?x) yoHG&`d+JR/' );
define( 'LOGGED_IN_KEY',    ';pslj7/M]+ cCZeN74D<]qP-Y+cYP(=8vqHAIsKEABYo]!f+,AF;iTMx [QtW!Pe' );
define( 'NONCE_KEY',        '/S~pU(QE1Mp;SbGF9o;wt*/mY&QZ>C@&~|m^cIg@W&<[)ydEVkE!&Wk23NQr^)]Y' );
define( 'AUTH_SALT',        '6gD{~[@?EkyhJwWdrb~#)!<W%wRf#A,[{~@t/(2j=@#9 +/Hn`~c$G)~L1o4uyLq' );
define( 'SECURE_AUTH_SALT', '>/n,q:|_S-1/8g2Ujf6bwj`_v^TbG^&hviLqWWE/UMpNes>n>+BTw(@P!~Eot|AH' );
define( 'LOGGED_IN_SALT',   'IRt^+P9#sGz9M{]iH?+r,H[S,4R~+[[KRbXC+GH>F 0VKAReqrtxonrkQxV97],K' );
define( 'NONCE_SALT',       'KMTX0 [{ T|;s5IIaO/aCK0}>kL#6}NYTj6T`eD0$N/i.fFeo]3kNH=e;-hY%[f#' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */


define( 'WP_ALLOW_MULTISITE', true );
define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', false );
define( 'DOMAIN_CURRENT_SITE', 'localhost' );
define( 'PATH_CURRENT_SITE', '/Nguyen_Hoang_Duc/wordpress/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
