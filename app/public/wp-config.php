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
define( 'AUTH_KEY',          'fmY2~jrWvpagVI$m>U% xZ$,$mFy4K~%>q8*F$f ]A*lKG+Gj^wE>hUc$p^Nr+E<' );
define( 'SECURE_AUTH_KEY',   'I>g?aB3uwrYa1mmTQMylCGjo5e#XbjrEfZ5%aeB{MYXcO?`tkVhvk8kB{7==l^As' );
define( 'LOGGED_IN_KEY',     'I}UIw$01I`B-+,,9hbx9r1Zd=Vfacc*=U].&wJRaY:6tAnbv<R;y(9^~Kr|Sz[9g' );
define( 'NONCE_KEY',         'h,9KY/#M89iP_8<kii19N58e/u+t9DrkpK$/hVh8{1C1jPQ=q)%ybZt@$g^r4q*t' );
define( 'AUTH_SALT',         'VRk`tL;;HbPH`V2hHaK;M%V?&gU{;%Omj,`yi2nM+$0K0`e:a&aH}w/#P2!P~AI4' );
define( 'SECURE_AUTH_SALT',  '^Nb~WmN}ryg f1rh3U m[m73@Sz:#h<>b:~PLd%B6bfy57,Cv>iD%Ze@ra#fl2KY' );
define( 'LOGGED_IN_SALT',    '!; cNL:m.n&w]Fg@}Te)@iMu}O?Cr93IkN+i:3Sz<I# fO=!17?mx6b@YDokAkF:' );
define( 'NONCE_SALT',        '6jAvP;k-IpQL| H6hEzqlyi0|$ufxo,4ccEBj3z}40E-@$f%J^X|`>8&s)B{%Jzu' );
define( 'WP_CACHE_KEY_SALT', 'u6`f`mV?#i<|t~r:SXuCQ(u5R[aG^^uqc8Y~W`VJ0o0q):DTuE8bvdyXacS/. `;' );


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
