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
define( 'DB_NAME', 'db_risya' );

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
define( 'AUTH_KEY',         '~Db<aBZ5?V~IYtz_q2elXg-e7fzn1cp-p:9}l+_*i-,Pq3Q;Ko8hRR+mF$]_DFO1' );
define( 'SECURE_AUTH_KEY',  '3%@dbXu4LEW9%H}~@QhQh{3(}F~N#^B:>|Cj!1i2nC8zeH6ebYfh%W<sm@<Grri&' );
define( 'LOGGED_IN_KEY',    ']gl~%r;qwAhwJa$*=N7u^4>Necd/Nwq|RjhwZ]3rOq;L^I0b)]GG_j*^)$`E-r<g' );
define( 'NONCE_KEY',        'p<TA=I3aCoDDrt$b!sxTAA[D8MTr^}ZtOrPEr#*Gor@U1i*Z<dO2JlT(j@IB|e~F' );
define( 'AUTH_SALT',        'Ml0-UrEyn<|B,{A}Ts=>mme+^?uLUUkPTna4J!76xKde`~T@+G54x[P86}qAvf(Z' );
define( 'SECURE_AUTH_SALT', '=ak4l($Su>-cqg+XoEfG90t>g`4M*2`XA&<MJqhbT.{. Y(%?@.&!0aUM;C8az]4' );
define( 'LOGGED_IN_SALT',   'n/rI:AtNo*a<gXLEAg}iiH#!iNBIAW8H,~%wL-JC3]%cA$mg)J>6|&zkOTEewtY@' );
define( 'NONCE_SALT',       'Py8Qf7I_W*%g$qLY/ojr^bTeoDb^VzR`_?.nN=[8uWaL |O!(?Ig*j8GeooR*23[' );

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
