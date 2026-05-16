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
define( 'DB_NAME', 'dfionlin_wp13' );

/** Database username */
define( 'DB_USER', 'dfionlin_wp13' );

/** Database password */
define( 'DB_PASSWORD', '0p26pS[-94' );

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
define( 'AUTH_KEY',         'bockew2ttibce7j4mb747dybfph8xousq84ota4h7lkzut53yiaggh8zhagpxyji' );
define( 'SECURE_AUTH_KEY',  '5zhkta2fxuye6dyd28itc4dbwecfa2xypvum1rs7ha3fnqyvyvuhhd17ic4fuwwu' );
define( 'LOGGED_IN_KEY',    'xgzkmqy4chk5ncmyora04yywsnrbofitklpyhgipb4gkh2bcqzs8egmolmbrpbqq' );
define( 'NONCE_KEY',        'zdvluagczpf7milnwfibpb3vppdf4k7h0mqdfda4fw3w3zsl3lkqacox4vj3nkbv' );
define( 'AUTH_SALT',        'vxxxdxdruuuhc9nikghef2vx1mmqlofv0i9s9alz8q5pkxd9crino1z8gsp0d8vt' );
define( 'SECURE_AUTH_SALT', 'kie2jghhk2mcknwjaeuntbjorqj4bfqosybrfqn4u7hbq9ainhcymzhw5ayg36wx' );
define( 'LOGGED_IN_SALT',   'fnxmmj7gnvp8h5rivsynbwybpsh93sf1lk8jugqsxb6xzstscfflxaxffie9em3h' );
define( 'NONCE_SALT',       '1cjjadylqqvnmb2powzqftp5jush4nyprbr3x03aqqztclpqouoxqhtibun2jxvy' );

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
$table_prefix = 'wpdp_';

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
