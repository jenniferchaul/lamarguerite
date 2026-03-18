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
define( 'DB_NAME', 'lamarguerite' );

/** Database username */
define( 'DB_USER', 'phpmyadmin' );

/** Database password */
define( 'DB_PASSWORD', 'Tchoupie69*' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define('FS_METHOD', 'direct');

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
define('AUTH_KEY',         '/J7Wf7@rDCb-fHPbm2U4+8|:wMcK3!E4+j2DKS5C|UF7HhX{SG5#z.L,6B4VeHZ-');
define('SECURE_AUTH_KEY',  'nZo!:@*4XIUy #,hEuX|g;-A,!n3E$xfQ>S6W 0z*m$N3zKEyf=5|UK|eAu Le$B');
define('LOGGED_IN_KEY',    '`aF<)B[m|-6HNx$l3CsYqv(-8&p/.TTa~QYe9/$GC|1n+DDA$Mo8*!J#;|ogEg@E');
define('NONCE_KEY',        ']dCOs}D|qKcJ@mM-|/I-,hjC;E-*2Xf!7iV3wJB;*s[i_=|3ju@P-2_nLC<-(B-c');
define('AUTH_SALT',        'qTMR<]a+ )V{9rB?[)x&DN+#$i91wI{O1$c=Om/,(DKuRa$e-^;4=hz}=6c^*j6e');
define('SECURE_AUTH_SALT', ' Z;nvfD~[ NN*d#O/vqQoijiuLL?|(Lm$I+|V_%Xs?>u|fjp-;-Q95Y{#8Au3#yc');
define('LOGGED_IN_SALT',   '))g@m SvNSYO@X?FH(>u<1N@2(zH.9A-=sZ|+MQlqZq/h%-%piN0ZHJuoD0_G-?[');
define('NONCE_SALT',       'JALu%%eLpq|4@tjm{>/|a4rx!yz!QERDhb%9_XC7.8q4;aY/JXNv3dH!UiP++,Zj');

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
$table_prefix = 'lamargueritewp_';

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_DISPLAY', false ); 
define( 'WP_DEBUG_LOG', true ); 

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
