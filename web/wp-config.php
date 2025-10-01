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
define( 'DB_NAME', 'db' );

/** Database username */
define( 'DB_USER', 'db' );

/** Database password */
define( 'DB_PASSWORD', 'db' );

/** Database hostname */
define( 'DB_HOST', 'db' );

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
define( 'AUTH_KEY',          '!+^k+=!|QwPe~b*GQ5oyz7K=tSJkz]4)di{8%+w1q1{g5e*=oGZ$RUPJZg5&i~99' );
define( 'SECURE_AUTH_KEY',   'EBwUl)!Tm1D(4DYaF *&z&h&[E_,|~Hn{}.=]J{B}?S|$,QBQA2szF43TSa>G98<' );
define( 'LOGGED_IN_KEY',     '`C5,Z+v_;^IcYUQB6P&.S=?Aw%aF[Ey&oC>P6?1!BxVLb/T<Kd+[?XbO?H|?*J6L' );
define( 'NONCE_KEY',         'N[%yEe] a,n!OHi;|++K-yp8JLk( ,d4h42!:,V)@[2PtU&1!Gh)(;%|Q|fZeNNx' );
define( 'AUTH_SALT',         'vs|/pq/Khvbj_=HouGt8|!U+tN/oq2Nd,m<;{fHukjoEn}1PQ-Zxdp!Ioq2}.;MC' );
define( 'SECURE_AUTH_SALT',  'CPU:V!q?f&`V{Tsxv(Yq].:eZvkxm6W;py|^<$Y<6j5XdfJnc3_8:Ta6d1HhO!9w' );
define( 'LOGGED_IN_SALT',    'CHbX.(QJf1.720U(9Huo#a@@.DP#QzavcYm@y,#jesfF.x6|PfbA0$Q#|&S/u&J;' );
define( 'NONCE_SALT',        'Mh|QPak%ynB@q9^p;t=(w:tL1^5<;#^woPFYE/^q?btmE_iGEW%gw[$j@+ow23oG' );
define( 'WP_CACHE_KEY_SALT', ';[NpD(x[@5xV%|`mCS@?;5ihIo+.*$S;e,*WKiwdjAC!/YDRX$({l[N%0guszT7?' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
