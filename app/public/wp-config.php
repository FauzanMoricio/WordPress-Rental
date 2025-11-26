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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          '!nN]hkURPsu5u,vC|ZM0_>&,[Q>R05ORYDdh@)^(NoO1&XY1(~#xEP.`KOSC04LW' );
define( 'SECURE_AUTH_KEY',   '.P04fn+Cv^J4z=Yn4cXUkty(e;Ve.CxmL_:f`oCw.)2JE#P6/Y%VEJ[9J/0mi%9M' );
define( 'LOGGED_IN_KEY',     'iMdW8$S`P;ygI%)%4HH5KsNUz_c3Z>TX.+RwWxP2i%<xF#Zi`AkJ$ t8nz8VBHxr' );
define( 'NONCE_KEY',         ',-N1(_O&r(Z&7z?V3y*}.(!^`V-d>jE`fA9^:T~jT6^Le<$Z?s%=u`}INSI,ypqI' );
define( 'AUTH_SALT',         'hv6Au|2x8Lhp?P*5o?jG)!dUh[sSFa0y_(g,iwMwIzb6c _Jq:ZLHz)+V20&l#-H' );
define( 'SECURE_AUTH_SALT',  'DymtH~0{1Sj8{c [:M7=/pM}?,};&]*l8%4en7)+?+GvTpRQTaC<Ne_IE>2&v)HU' );
define( 'LOGGED_IN_SALT',    'SE}BrqzR-DW]Q}pF%2N_Xx<l~fEPK0S {_TWsDc>~M3rb:YTD^R~ZDj*`BMI,yW@' );
define( 'NONCE_SALT',        'DBB^,ZC?hjS?j5Od,j1~ES[V)DD3Azt0pLc9m6hF.5KYSSyf^V<&JHN2)(``+lxK' );
define( 'WP_CACHE_KEY_SALT', '%nXiLw0SC8lJ+8{p`EW; gT=qzg=P($/6Z}A/Bj%pJ68Y,PLpE6rY:@LoT4=M{i^' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
