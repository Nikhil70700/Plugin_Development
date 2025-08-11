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
define( 'DB_NAME', 'plugin-devlopment' );


/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'nikhil@44885757' );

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
define( 'AUTH_KEY',         'C:y]DG~.byl?#l_&LI;-FF<3y.X8iF^(Y,bMEoc6WV.09_zfJ{r;)V:G)_=E^A (' );
define( 'SECURE_AUTH_KEY',  'K(]wt}8r4AN3xl0k6Pi}PfCi7AW^G@&z1?[LN^ES^rg ad+nVxEh-uS?q~jBhkvS' );
define( 'LOGGED_IN_KEY',    'C#S:@CLFaD!JT~U~9L%U~q^KjQF}YSY@+-m3xYg^ z5N9pKnv]),:mLM2y{!+;rM' );
define( 'NONCE_KEY',        '!`@qP/1cVK y,FA4E/,*2H%1qYkU.!?@DbI41Fn ThR)3HVt_P*qM*iH%=t2#$zB' );
define( 'AUTH_SALT',        'swF!oW#xr0a@. YUG&L<Y&5T,jPhxw4R/_Hcp?q~{^>1&J3A){+ARE4^><iQ`R1w' );
define( 'SECURE_AUTH_SALT', 'r3LmYoo@A$3#b:HZ3SPbaJNV1Or6$Vu~Ua[e>+kyU6/a$K&,k9D7HVd)#1@$mE-j' );
define( 'LOGGED_IN_SALT',   '|{=2R|7:wmFXkBbbJ_h>*JSEO|:O#.]D)#BL XX3S|yARRp|;65X/,~%o*tu}#Eq' );
define( 'NONCE_SALT',       '!ARHVr/%s;-;}G,eahkjA[8NKN7hK/J*<?3aqXaBU9-88EL Owq.))I!9&B^66=X' );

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
