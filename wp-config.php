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
define( 'DB_NAME', 'Aura' );

/** Database username */
define( 'DB_USER', 'Admin' );

/** Database password */
define( 'DB_PASSWORD', '12345' );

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
define( 'AUTH_KEY',         '1(@ewZQl|t{w^cQV #P$~@57}`Y,n&;<On2BvIbd@G=1NH:Z=E<pjYz`p99&mffd' );
define( 'SECURE_AUTH_KEY',  '-5on1O6we=*Hf4KsJ6nLZA53oJ!iYoyoB%#@b&nazT#zAS{79*k[1Q6KX1(C1)#N' );
define( 'LOGGED_IN_KEY',    '2B!49mf:wvk*D2yo8]Uj.$QjB!C!a*@=]K2deWbJhR_^E@q/ $^SPO@CyAT*aiK%' );
define( 'NONCE_KEY',        'C$+Q73.d7mkbiE^s8gN_5#j@#Vqcdn --{9_?IpG) =dq9!ALg^~x2UA=KSwP}ta' );
define( 'AUTH_SALT',        'IbtH#IaqNh|}KT4Y43UDk%+ cfLi:Wl;VM(U1Iw3-ytm]uYR?P+-,O~=Zdk)9Fmn' );
define( 'SECURE_AUTH_SALT', 'Zf;m1Avb9<`;rhVUBKmbh~iXw:=& G/<p.o2&TPqOVI;LX2lM1=^D,G/6ss<^4G$' );
define( 'LOGGED_IN_SALT',   'bLS(Ro[Noq7T JrOZS:;xFM<][T;d:2K|Qf}vzR$tW.t~pQQ#hB`Q+=D5N/F,J)J' );
define( 'NONCE_SALT',       'JM&VaQ>,a%Dob7}@a{iY&HY0/z3Eh~UxRvmjs{ eX>(WAH={IZ:8U?Eg:^EgmL(*' );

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
