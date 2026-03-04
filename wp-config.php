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
define( 'DB_NAME', 'mysql' );
 
/** Database username */
define( 'DB_USER', 'mysql' );
 
/** Database password */
define( 'DB_PASSWORD', 'egf2dveajni7cgs9' );
 
/** Database hostname */
define( 'DB_HOST', 'my-wordpress-dokploy-wordpress-femf6m' );
 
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
define( 'AUTH_KEY',         'p}S]pTg_Lr=!=>5OG;LHjH-KW~LRH,?k?qXN3l,?{pFxw?jy{5&{[9bz*CtXnnWb' );
define( 'SECURE_AUTH_KEY',  'gC@9`E-KIet3%]3k+ 9Jn(:6oF_<|s^C,.YuOJzOr;-()82L[fi8U6)jDwxa:(=w' );
define( 'LOGGED_IN_KEY',    'hjMFcsnIJV9#$Z&qMH@olEEB[B0OHMSB~VWZQp:W)YlwWnpHq(Z  N58o#<]P#ng' );
define( 'NONCE_KEY',        'fM)`oJ~xc&%GTkWFC;i}%)o&BVSiuK91~/^3D~oTF}zs_Pq_4YEM>A60d@8kD $Q' );
define( 'AUTH_SALT',        'cP)y%cU$x*#zvl/PJ)g1a(&*=GLOVMesYzDXhp~-LGp,>uA!|Tv-UZ+ur|R,#xQ_' );
define( 'SECURE_AUTH_SALT', '*[b3X uaW/ewIvm7nKH7w=g$jj5e9n.m]b4JsCw Gx3u?IF:-myn&#Y4SCv=U1w9' );
define( 'LOGGED_IN_SALT',   'F@2.ZE.,-Rlh.Ugh,&K&tkMpIx0@j8QGp+1J dLva}NN+lXSJ4dQ1@G )aNs&Lyy' );
define( 'NONCE_SALT',       '1:YHA?O$6.rD1~5#jta~F(d^~E1c)D_=eB7(<L}2+g+6RTl,@#kT!qb!lyM[:[ 5' );
 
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
