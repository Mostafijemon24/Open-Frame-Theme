<?php
/**
 * Plugin Name:       Open Frame Starter Sites – Starter Templates for Elementor
 * Plugin URI:        https://github.com/Mostafijemon24/Open-Frame-Theme
 * Description:       Complete starter websites for the Open Frame theme, made with Elementor: preview each design, see what it needs, install the required plugins, import it, and roll the import back if you change your mind.
 * Version:           1.0.2
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Mostafij Emon
 * Author URI:        https://github.com/Mostafijemon24
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       open-frame-starter-sites
 * Domain Path:       /languages
 *
 * @package OpenFrame\StarterSites
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OFSS_VERSION', '1.0.2' );
define( 'OFSS_FILE', __FILE__ );
define( 'OFSS_DIR', plugin_dir_path( __FILE__ ) );
define( 'OFSS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Load a class of this plugin from the src folder.
 *
 * `OpenFrame\StarterSites\Cloud\Client` lives in `src/Cloud/Client.php`.
 */
spl_autoload_register(
	static function ( $class_name ) {
		$prefix = 'OpenFrame\\StarterSites\\';
		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}

		$relative = str_replace( '\\', '/', substr( $class_name, strlen( $prefix ) ) );
		$path     = OFSS_DIR . 'src/' . $relative . '.php';
		if ( is_readable( $path ) ) {
			require_once $path;
		}
	}
);

add_action( 'plugins_loaded', array( OpenFrame\StarterSites\Plugin::class, 'boot' ) );
