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
define( 'DB_NAME', 'gwhs_lguburauen_db' );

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
define( 'AUTH_KEY',         'qX`0KY6|9i7 n61FB1|((>SfG<QBz.x*PUq?Cvx_[*@/nNl]yo+aZWC,lx#GZ,gL' );
define( 'SECURE_AUTH_KEY',  '` M~+.KP|WhV*LM5_#*h(3F.YY>Y[lO{%s3^|P;/YXeLR{OdfwqL$4~D/&hYUu4v' );
define( 'LOGGED_IN_KEY',    'K(|nI*U&ZrEt{#Q}[21/?#jnn5x,o[/f!ao1%s*h6t&S;FW3]%.33MWI 1.HV#yx' );
define( 'NONCE_KEY',        'g%hcR.qJ.:FPRU{R^72pvg57<y0Nl(m$pq6uG_Km?82&BBm-a7F0pO;kT%~WO9l1' );
define( 'AUTH_SALT',        'CFbOv]96fq;U75{-d16N(ow*V@rQ93]UT3=9dkH4bU`sD7V(4d`Tx$, 0.F|R9Q6' );
define( 'SECURE_AUTH_SALT', 'V_15FI#BP/WiyQUDD;hj217@:`<bi+m+|KpiA>ylnqH~g^j+QShBU^o8z#5wxui8' );
define( 'LOGGED_IN_SALT',   'q<j6a.ZzX`b)W24WD?9a4${J/wVF0})3IqM/Am(rs-`za]k-/4s&A ,{(x8Im![~' );
define( 'NONCE_SALT',       '>A`@<ujJ3K?iS{fp&2brzg}s.=|j#tl{Z;tnZb<473dNm>vOBd+;VDqj-V3TQFGu' );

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
