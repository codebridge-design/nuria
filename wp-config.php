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
define( 'DB_NAME', 'mricentersoftexas' );

/** Database username */
define( 'DB_USER', 'mricentersoftexas' );

/** Database password */
define( 'DB_PASSWORD', '2nGx5X8t9FMaaML' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'z8oYOG&sTuVFq]PPUh6]q7aqGC2wE0tU#COl5CV=]&gpgXtb?Rv7/I0n`r-g2=YY' );
define( 'SECURE_AUTH_KEY',   '7m]yPp&-0BNQ<YOiQ[R{69*[4=t^M4P}qgcyX.h4XkT)i^.*q&`*w^2w.2Z;{v^X' );
define( 'LOGGED_IN_KEY',     'Oc&E`3M=Q>OPX=4>^-]pyc(w_rZS^@x[rp!zYaT`;}qE8Pbp?!^fDZEiLE6H)j?*' );
define( 'NONCE_KEY',         'U-hbK:N&#repQ(Y;I!+n rc8noWj!>48l;^H=a@J7PhKuj/kI$AR!2K3&O_a(Lvk' );
define( 'AUTH_SALT',         'd1*,GCz-]N hXa_=d(#*n5:W-fZf5ZSt$5~)pQjx O*CMuuw1NZ$B9+ipSw/OC0(' );
define( 'SECURE_AUTH_SALT',  '$oRmGDVKM2*_HtvwffQgzzs[/Ckh *xmT($aS]4/)I RGM_oV_(m|x`{r eVT?hN' );
define( 'LOGGED_IN_SALT',    'UhDCouo0};UvZv!x-)T3hU1<S[{*;cSQM omi7o7/TBvAS{$@2<[3j.rIMf<=BBr' );
define( 'NONCE_SALT',        'ctq qa+YgFa_H$&C=)xE_4f.$D!QZoma0dqpW,W]:Gr|v&hn:5t!jJvW`2-J%$9S' );
define( 'WP_CACHE_KEY_SALT', 'I5XYu$^,~`1}ia#eDcY.6zg}UX:;%7~E-rn6<8=t--R(I/AzgE)Uh#=>OD-w+%#{' );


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
