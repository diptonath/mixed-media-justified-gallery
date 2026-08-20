<?php
namespace Mixed_Media_Justified_Gallery;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class Plugin
 * Handles Elementor hooks, asset registration, and category creation.
 */
class Plugin {

	/**
	 * Instance
	 *
	 * @var Plugin
	 */
	private static $_instance = null;

	/**
	 * Get singleton instance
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
		add_action( 'elementor/elements/categories_registered', array( $this, 'add_elementor_widget_categories' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend_assets' ) );
	}

	/**
	 * Register dedicated Elementor widget category
	 */
	public function add_elementor_widget_categories( $elements_manager ) {
		$elements_manager->add_category(
			'mixed-media-category',
			array(
				'title' => esc_html__( 'Mixed Media Gallery', 'mixed-media-justified-gallery' ),
				'icon'  => 'eicon-gallery-grid',
			)
		);
	}

	/**
	 * Register frontend scripts and styles (optimized for Caching/Minification plugins)
	 */
	public function register_frontend_assets() {
		// Stylesheet
		wp_register_style(
			'mmjg-gallery-style',
			MMJG_ASSETS_URL . 'css/mixed-media-gallery.css',
			array(),
			MMJG_VERSION
		);

		// Vanilla JS Engine (zero dependencies, fully deferred/async compatible)
		wp_register_script(
			'mmjg-gallery-script',
			MMJG_ASSETS_URL . 'js/mixed-media-gallery.js',
			array(),
			MMJG_VERSION,
			true
		);
	}

	/**
	 * Register Elementor widget
	 */
	public function register_widgets( $widgets_manager ) {
		require_once MMJG_PATH . 'includes/class-elementor-widget.php';
		$widgets_manager->register( new Elementor_Widget() );
	}
}
