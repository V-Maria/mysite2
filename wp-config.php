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
define( 'DB_NAME', 'mysite2' );

/** Database username */
define( 'DB_USER', 'Maria' );

/** Database password */
define( 'DB_PASSWORD', 'Sa2576Sa' );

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
define( 'AUTH_KEY',         'u{p@D!,=B?Nlud==~iv/tUq75KbY3CW(LW `D%%Q#pV]~1R:Y; [W[9~1IBP:(/+' );
define( 'SECURE_AUTH_KEY',  'Xma,0a,C6vCjX9^<:UnA!6$9Oq.vmOkd|aNo2~>{y(c&,=uCF7e/?cw%[=Sj{`bT' );
define( 'LOGGED_IN_KEY',    '?)7RZFnhF(W[7:+.vUbl0(~P}74p0Jqr?IQ^w}O(CsB!qQ e9]:IO-&4r+87 d6<' );
define( 'NONCE_KEY',        'T1`M=n3+2aEl*x:9|-pG)fek0zBo]pQKtM3$a](y.]}g)(xenw~*.CaLy8l6I9o7' );
define( 'AUTH_SALT',        '8@+N:GCU`O1)!4LK^Ufs)sx_?[j6V*H>/lpW&S@f#daBATrca|lV.Qi3eRwhzZSc' );
define( 'SECURE_AUTH_SALT', 'En8zF5y~uqcUjT2(~rmV4B8laur9JP_gz5,3Ceu}0+PTV+IBJ+Ku=z&J)KjKyWMk' );
define( 'LOGGED_IN_SALT',   'yae*2=n4I=)/!LI+nG[NbUVgMnu6 x`}4j)(D[|OFt &.T*=Kj? wu!Cv|;I(n6`' );
define( 'NONCE_SALT',       'ws?0#H$RFSA$1S#MK/+*-QV@q!IF:N>3jg%J1wOb 7Cgj_K+q{voI<(,*Z9-ZQPx' );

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
