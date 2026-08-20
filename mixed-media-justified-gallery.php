<?php
/**
 * Plugin Name:       Mixed Media Justified Gallery for Elementor
 * Plugin URI:        https://diptonath.com
 * Description:       A modern, production-ready editorial & portfolio masonry gallery widget for Elementor supporting mixed images, self-hosted MP4/WebM videos, YouTube, and Vimeo with 5 columns on large screens.
 * Version:           1.2.0
 * Author:            Dipto Nath
 * Author URI:        https://diptonath.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       mixed-media-justified-gallery
 * Domain Path:       /languages
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Elementor tested:  3.25.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'MMJG_VERSION', '1.2.0' );
define( 'MMJG__FILE__', __FILE__ );
define( 'MMJG_PLUGIN_BASE', plugin_basename( MMJG__FILE__ ) );
define( 'MMJG_PATH', plugin_dir_path( MMJG__FILE__ ) );
define( 'MMJG_URL', plugin_dir_url( MMJG__FILE__ ) );
define( 'MMJG_ASSETS_URL', MMJG_URL . 'assets/' );
define( 'MMJG_MINIMUM_ELEMENTOR_VERSION', '3.0.0' );
define( 'MMJG_MINIMUM_PHP_VERSION', '7.4' );

/**
 * Main Plugin Class Loader
 */
final class Mixed_Media_Justified_Gallery_Plugin {

	/**
	 * Plugin instance.
	 *
	 * @var Mixed_Media_Justified_Gallery_Plugin
	 */
	private static $_instance = null;

	/**
	 * Get active instance
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'plugins_loaded', array( $this, 'on_plugins_loaded' ) );
	}

	/**
	 * Load plugin after plugins loaded
	 */
	public function on_plugins_loaded() {
		load_plugin_textdomain( 'mixed-media-justified-gallery', false, dirname( MMJG_PLUGIN_BASE ) . '/languages' );

		// Check if Elementor is installed and activated
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_missing_elementor' ) );
			return;
		}

		// Check for required Elementor version
		if ( ! version_compare( ELEMENTOR_VERSION, MMJG_MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_minimum_elementor_version' ) );
			return;
		}

		// Check for required PHP version
		if ( version_compare( PHP_VERSION, MMJG_MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_minimum_php_version' ) );
			return;
		}

		// Load core plugin logic
		require_once MMJG_PATH . 'includes/class-plugin.php';
		\Mixed_Media_Justified_Gallery\Plugin::instance();
	}

	/**
	 * Admin notice: Missing Elementor
	 */
	public function admin_notice_missing_elementor() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'mixed-media-justified-gallery' ),
			'<strong>' . esc_html__( 'Mixed Media Justified Gallery', 'mixed-media-justified-gallery' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'mixed-media-justified-gallery' ) . '</strong>'
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice: Elementor version mismatch
	 */
	public function admin_notice_minimum_elementor_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'mixed-media-justified-gallery' ),
			'<strong>' . esc_html__( 'Mixed Media Justified Gallery', 'mixed-media-justified-gallery' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'mixed-media-justified-gallery' ) . '</strong>',
			MMJG_MINIMUM_ELEMENTOR_VERSION
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice: PHP version mismatch
	 */
	public function admin_notice_minimum_php_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			/* translators: 1: Plugin name 2: PHP 3: Required PHP version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'mixed-media-justified-gallery' ),
			'<strong>' . esc_html__( 'Mixed Media Justified Gallery', 'mixed-media-justified-gallery' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'mixed-media-justified-gallery' ) . '</strong>',
			MMJG_MINIMUM_PHP_VERSION
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}
}

Mixed_Media_Justified_Gallery_Plugin::instance();
