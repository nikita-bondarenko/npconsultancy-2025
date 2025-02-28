<?php

// BEGIN iThemes Security - Не меняйте и не удаляйте эту строку
// iThemes Security Config Details: 2
define( 'DISALLOW_FILE_EDIT', true ); // Отключить редактор файлов - Безопасность > Настройки > Подстройки WordPress > Редактор файлов
// END iThemes Security - Не меняйте и не удаляйте эту строку

define( 'ITSEC_ENCRYPTION_KEY', 'MFA9Zy9zSUMlYjRyMT5VZHdpUl5WPFdJZisrOn0geigzU15YXXBBJHA+SzN+LUJwSktNQEYrZG8oaUR+SWRMcA==' );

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
define( 'DB_NAME', "get-crypto" );

/** Database username */
define( 'DB_USER', "get-crypto" );

/** Database password */
define( 'DB_PASSWORD', "kiydLZLmhFcf444F" );

/** Database hostname */
define( 'DB_HOST', "mysql" );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );
define('WP_HOME', 'https://get-crypto-preview.b-art-it.ru');
define('WP_SITEURL', 'https://get-crypto-preview.b-art-it.ru');
define('FORCE_SSL_ADMIN', true);
if (
    isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'
) {
    $_SERVER['HTTPS'] = 'on';
}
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
define( 'AUTH_KEY',         'cdBab-Rk#RulT&>w-db.5L:G|Yy-+T[)4SI6x/c(ID^UA)ITs+?&RZXtAs93tg9n' );
define( 'SECURE_AUTH_KEY',  'VMUh/rP6-gnr0_L@&)`Uh,det[t4NVg=dEZmyw3i6R]tunI3]FR=a$z=Q*%-r5M1' );
define( 'LOGGED_IN_KEY',    ')D6xW2`=*+9=.L{I]`zn0C!n/IH-~S%!2PdDb5C1wV>lL|Pl&GI2R?lDN)ACaop/' );
define( 'NONCE_KEY',        '=#+.n0uH0e{xsp:8+>Q1+;]~x^::v6eGw3y?FT-fy*}ETo^I(+PB?}6`SmN6A C.' );
define( 'AUTH_SALT',        ')1_[{>?U&h8 rTrU*wP1upn}d$Byq[ID_LC2YA}wa{hZ)]ZWZAoW5L|!p]87BOVL' );
define( 'SECURE_AUTH_SALT', 'f~/ivGy0-&i!^,:G[pbr@.J0=;&{mbnw4-h1Y<D4Vi(C(W@m&D|U(%8|UzuD,%6u' );
define( 'LOGGED_IN_SALT',   '6} +WoP,`e,bw2#Odv;;)4lA[+[ncI@{#+{sRltZQ+(tqp$>twAjiLOAiAwV;)>e' );
define( 'NONCE_SALT',       'DG0^QvgH{b]Xf$6Q@|F4M+m[Y7TDE:jKI~faWE]`RtK-NF=Av@ho]=1,p)C_J)TO' );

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
$table_prefix = 'crypto_';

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
	define( 'ABSPATH', dirname(__FILE__) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
