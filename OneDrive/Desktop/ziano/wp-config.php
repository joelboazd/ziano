<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u431752276_ziano' );

/** Database username */
define( 'DB_USER', 'u431752276_onlineziano' );

/** Database password */
define( 'DB_PASSWORD', 'Ziano2026@' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'mgAA^DK0de[AG/Gg+8qHS0Zggjqk|%y{$Q5!b(Zbsy;#&xsDuvmK75xt$}=f/wb^' );
define( 'SECURE_AUTH_KEY',   'MXDgod@ku_C@v:|5,Jsi[>kRuTD!,goW`X^A-g$LPz=gr+JzZYqXA5A()%}aC$*B' );
define( 'LOGGED_IN_KEY',     'Iu:ZwyA]G/2#UCRbMi#Wr{/SSOP6V%GuI]Q@85([kJ_P^$mi:xYGCK=Bblu4dmwl' );
define( 'NONCE_KEY',         'QR(i.=h{.:4N3ZC87PrwS)7J+KSm sE~ckog&,X;FrlJDKJR%s.jV75e,ZRGzIv8' );
define( 'AUTH_SALT',         '$*KD>IU50&}CqHh45{i7yY<. 3NItJMTf[|1_z8^/;v0,G{@fN[:9.wVeZKto}*>' );
define( 'SECURE_AUTH_SALT',  'SOTDC]?(hm`Ts+Q,1oWm96HOp#nK41B|<,#ws5W```?8*p8]2u;+s!lL2TG^[D/a' );
define( 'LOGGED_IN_SALT',    '5kbZ+L%gEy1^$gI.6v!ONU<]Y?*c&[a4e6yuX=&0ex+;5j,J4&1X$fiTGRTuVMqn' );
define( 'NONCE_SALT',        '7HwKOS}51<vR*8EPa#N+s;{V7i.zJ&Tg2V}eR6,#V.qVtF/rTdS,!rXHs&E4!:Y/' );
define( 'WP_CACHE_KEY_SALT', '=w5XA?_Qn(pqS%K|oKvwiE:_9!q]|iqyZ `9)P8c?;X66X/,(+I/d$lMWnD35^:J' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '1836bc25895ace4caf468400e7c473f3' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
