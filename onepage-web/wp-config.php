<?php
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
define( 'DB_NAME', 'onepage_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'o>&aG55$BePcVacrQ{~[p+kN.iV0/P+-G0q  ?i4=Rqr<:A/0,} U[i{0X3W:Ezm' );
define( 'SECURE_AUTH_KEY',  'j |dkv-Y$|TBK0xLTI4R/X]-=cIADQKFBn-0w[|ST+:j(>Z[f$3.WPD*n/Py].rs' );
define( 'LOGGED_IN_KEY',    'u3A~+bAvriCl6)VAMY3k83m^mig?gze>ZF]+p: 2h=o3jj?#GXKt5`pXnF)6G/:I' );
define( 'NONCE_KEY',        's`Ex+TRW)XzQ;P3>??9MG;Wc}Wm/L<0Ti[|DVENVH w.I5KS*tf0{D;UP!jc9-Z{' );
define( 'AUTH_SALT',        '4(KQKF>+*n_Tm P c<]*([~ajOQX]bdIx`xo|Bg=*BiFa?tgYe0I6>NxMG!^$fp-' );
define( 'SECURE_AUTH_SALT', '/D2,,-:-[{ihm=+4O]H;)iCS08.SFuL34D&8ICs5$}eizmP816W.JS=+dSAt)gox' );
define( 'LOGGED_IN_SALT',   'Z575Y/KKiRF_@0_OA+].b2TP~uInhS^J5`xZ6t%!D?=#6i:4Ih(!U87m=x]ga&xI' );
define( 'NONCE_SALT',       ' tCMGVxvTZ|~)mrp% 0H5C=-]Q[s%Y}Y7f|dykof!>6hY4qCH8Xz lc}u4rA#PW6' );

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



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
