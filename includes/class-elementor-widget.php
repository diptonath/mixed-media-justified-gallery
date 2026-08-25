<?php
namespace Mixed_Media_Justified_Gallery;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Mixed Media Justified Gallery Elementor Widget
 */
class Elementor_Widget extends Widget_Base {

	public function get_name() {
		return 'mixed_media_justified_gallery';
	}

	public function get_title() {
		return esc_html__( 'Mixed Media Justified Gallery', 'mixed-media-justified-gallery' );
	}

	public function get_icon() {
		return 'eicon-gallery-justified';
	}

	public function get_categories() {
		return array( 'mixed-media-category', 'general' );
	}

	public function get_keywords() {
		return array( 'gallery', 'justified', 'mixed media', 'video', 'youtube', 'vimeo', 'portfolio', 'editorial', 'masonry', 'grid', 'autoplay' );
	}

	public function get_script_depends() {
		return array( 'mmjg-gallery-script' );
	}

	public function get_style_depends() {
		return array( 'mmjg-gallery-style' );
	}

	/**
	 * Register Widget Controls
	 */
	protected function register_controls() {

		// ==========================================
		// SECTION: CONTENT / GALLERY ITEMS
		// ==========================================
		$this->start_controls_section(
			'section_gallery_content',
			array(
				'label' => esc_html__( 'Gallery Items', 'mixed-media-justified-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'media_type',
			array(
				'label'   => esc_html__( 'Media Type', 'mixed-media-justified-gallery' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'image',
				'options' => array(
					'image' => esc_html__( 'Image (JPG, PNG, WebP, GIF)', 'mixed-media-justified-gallery' ),
					'video' => esc_html__( 'Video (Self-Hosted, YouTube, Vimeo)', 'mixed-media-justified-gallery' ),
				),
			)
		);

		// VIDEO SOURCE SELECTION (Self-hosted / YouTube / Vimeo)
		$repeater->add_control(
			'video_source',
			array(
				'label'     => esc_html__( 'Video Source', 'mixed-media-justified-gallery' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'self_hosted',
				'options'   => array(
					'self_hosted' => esc_html__( 'Self-Hosted (Media Library MP4 / WebM)', 'mixed-media-justified-gallery' ),
					'youtube'     => esc_html__( 'YouTube (URL / Video ID)', 'mixed-media-justified-gallery' ),
					'vimeo'       => esc_html__( 'Vimeo (URL / Video ID)', 'mixed-media-justified-gallery' ),
				),
				'condition' => array(
					'media_type' => 'video',
				),
			)
		);

		// IMAGE MEDIA CONTROL
		$repeater->add_control(
			'image',
			array(
				'label'     => esc_html__( 'Choose Image', 'mixed-media-justified-gallery' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => array(
					'url' => Utils::get_placeholder_image_src(),
				),
				'condition' => array(
					'media_type' => 'image',
				),
				'dynamic'   => array(
					'active' => true,
				),
			)
		);

		// SELF-HOSTED VIDEO MEDIA CONTROL
		$repeater->add_control(
			'video',
			array(
				'label'       => esc_html__( 'Choose Video File', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::MEDIA,
				'media_types' => array( 'video' ),
				'condition'   => array(
					'media_type'   => 'video',
					'video_source' => 'self_hosted',
				),
				'description' => esc_html__( 'Select an MP4 or WebM video from your WordPress Media Library.', 'mixed-media-justified-gallery' ),
				'dynamic'     => array(
					'active' => true,
				),
			)
		);

		// YOUTUBE URL CONTROL
		$repeater->add_control(
			'youtube_url',
			array(
				'label'       => esc_html__( 'YouTube Video Link', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4 or Video ID',
				'default'     => 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
				'condition'   => array(
					'media_type'   => 'video',
					'video_source' => 'youtube',
				),
				'dynamic'     => array(
					'active' => true,
				),
			)
		);

		// VIMEO URL CONTROL
		$repeater->add_control(
			'vimeo_url',
			array(
				'label'       => esc_html__( 'Vimeo Video Link', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'https://vimeo.com/76979871 or Video ID',
				'default'     => 'https://vimeo.com/76979871',
				'condition'   => array(
					'media_type'   => 'video',
					'video_source' => 'vimeo',
				),
				'dynamic'     => array(
					'active' => true,
				),
			)
		);

		// VIDEO POSTER / THUMBNAIL
		$repeater->add_control(
			'video_poster',
			array(
				'label'       => esc_html__( 'Video Poster (Cover Image)', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::MEDIA,
				'condition'   => array(
					'media_type' => 'video',
				),
				'description' => esc_html__( 'Custom thumbnail. For YouTube, leaves empty to auto-load HD thumbnail.', 'mixed-media-justified-gallery' ),
				'dynamic'     => array(
					'active' => true,
				),
			)
		);

		// VIDEO ASPECT RATIO
		$repeater->add_control(
			'video_aspect_ratio',
			array(
				'label'       => esc_html__( 'Video Aspect Ratio', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '16:9',
				'options'     => array(
					'16:9'   => esc_html__( '16:9 Widescreen (Landscape)', 'mixed-media-justified-gallery' ),
					'9:16'   => esc_html__( '9:16 Vertical / Reels / Shorts (Portrait)', 'mixed-media-justified-gallery' ),
					'1:1'    => esc_html__( '1:1 Square', 'mixed-media-justified-gallery' ),
					'4:5'    => esc_html__( '4:5 Editorial Portrait', 'mixed-media-justified-gallery' ),
					'4:3'    => esc_html__( '4:3 Standard TV', 'mixed-media-justified-gallery' ),
					'2:3'    => esc_html__( '2:3 Classic Portrait', 'mixed-media-justified-gallery' ),
					'3:2'    => esc_html__( '3:2 Classic Landscape', 'mixed-media-justified-gallery' ),
					'21:9'   => esc_html__( '21:9 Cinematic Ultra-wide', 'mixed-media-justified-gallery' ),
					'auto'   => esc_html__( 'Auto (From Media Library Metadata)', 'mixed-media-justified-gallery' ),
					'custom' => esc_html__( 'Custom Ratio (W/H)', 'mixed-media-justified-gallery' ),
				),
				'condition'   => array(
					'media_type' => 'video',
				),
			)
		);

		$repeater->add_control(
			'custom_aspect_ratio',
			array(
				'label'       => esc_html__( 'Custom Ratio Value', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0.2,
				'max'         => 5.0,
				'step'        => 0.01,
				'default'     => 1.78,
				'description' => esc_html__( 'e.g., 1.78 for 16:9 or 0.67 for 2:3 portrait.', 'mixed-media-justified-gallery' ),
				'condition'   => array(
					'media_type'         => 'video',
					'video_aspect_ratio' => 'custom',
				),
			)
		);

		// CAPTION
		$repeater->add_control(
			'caption',
			array(
				'label'       => esc_html__( 'Caption / Title', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Editorial Showcase', 'mixed-media-justified-gallery' ),
				'label_block' => true,
				'dynamic'     => array(
					'active' => true,
				),
			)
		);

		// DESCRIPTION
		$repeater->add_control(
			'description',
			array(
				'label'       => esc_html__( 'Description / Subtitle', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => '',
				'dynamic'     => array(
					'active' => true,
				),
			)
		);

		// LINK
		$repeater->add_control(
			'custom_link',
			array(
				'label'       => esc_html__( 'Custom Link URL', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://your-domain.com/project',
				'dynamic'     => array(
					'active' => true,
				),
			)
		);

		// LIGHTBOX OVERRIDE
		$repeater->add_control(
			'enable_lightbox_item',
			array(
				'label'        => esc_html__( 'Enable Lightbox on Click', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'gallery_items',
			array(
				'label'       => esc_html__( 'Gallery Items', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ media_type.toUpperCase() }}}: {{{ caption }}}',
				'default'     => array(
					array(
						'media_type' => 'image',
						'caption'    => esc_html__( 'Vogue Haute Couture 2026', 'mixed-media-justified-gallery' ),
						'description'=> esc_html__( 'Paris Fashion Week Atelier Series', 'mixed-media-justified-gallery' ),
					),
					array(
						'media_type'         => 'video',
						'video_source'       => 'youtube',
						'youtube_url'        => 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
						'video_aspect_ratio' => '16:9',
						'caption'            => esc_html__( 'YouTube 4K • Runway Cinema', 'mixed-media-justified-gallery' ),
						'description'        => esc_html__( 'Ultra HD streaming via YouTube embed', 'mixed-media-justified-gallery' ),
					),
					array(
						'media_type' => 'image',
						'caption'    => esc_html__( 'Nordic Minimalist Architecture', 'mixed-media-justified-gallery' ),
						'description'=> esc_html__( 'Copenhagen Design Series', 'mixed-media-justified-gallery' ),
					),
					array(
						'media_type'         => 'video',
						'video_source'       => 'vimeo',
						'vimeo_url'          => 'https://vimeo.com/76979871',
						'video_aspect_ratio' => '16:9',
						'caption'            => esc_html__( 'Vimeo Staff Pick • Visual Story', 'mixed-media-justified-gallery' ),
						'description'        => esc_html__( 'HDR Vimeo stream with zero branding', 'mixed-media-justified-gallery' ),
					),
				),
			)
		);

		$this->end_controls_section();

		// ==========================================
		// SECTION: MASONRY GRID LAYOUT
		// ==========================================
		$this->start_controls_section(
			'section_layout_settings',
			array(
				'label' => esc_html__( 'Masonry Grid Settings', 'mixed-media-justified-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'masonry_columns',
			array(
				'label'      => esc_html__( 'Columns', 'mixed-media-justified-gallery' ),
				'type'       => Controls_Manager::NUMBER,
				'min'        => 1,
				'max'        => 8,
				'step'       => 1,
				'default'    => 5,
				'tablet_default' => 2,
				'mobile_default' => 1,
				'description'=> esc_html__( 'Number of columns for the masonry grid (5 columns default on large screens). Natural 16:9 videos and photos fit seamlessly with 0% black bars.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->add_responsive_control(
			'gap_horizontal',
			array(
				'label'      => esc_html__( 'Horizontal Column Gap (px)', 'mixed-media-justified-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 12,
				),
			)
		);

		$this->add_responsive_control(
			'gap_vertical',
			array(
				'label'      => esc_html__( 'Vertical Tile Gap (px)', 'mixed-media-justified-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 12,
				),
			)
		);

		$this->add_responsive_control(
			'masonry_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius (px)', 'mixed-media-justified-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 0,
				),
				'selectors'  => array(
					'{{WRAPPER}} .mmjg-gallery-item' => 'border-radius: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .mmjg-item-inner'   => 'border-radius: {{SIZE}}{{UNIT}};',
				),
				'description'=> esc_html__( 'Set rounded corner radius for all gallery images and videos.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->end_controls_section();

		// ==========================================
		// SECTION: VIDEO PLAYBACK SETTINGS
		// ==========================================
		$this->start_controls_section(
			'section_video_settings',
			array(
				'label' => esc_html__( 'Video Playback & Behavior', 'mixed-media-justified-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'video_autoplay',
			array(
				'label'        => esc_html__( 'Video Autoplay', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Automatically plays video once scrolled into view.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->add_control(
			'video_muted',
			array(
				'label'        => esc_html__( 'Video Muted', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Muted is required by modern browsers for automatic inline playback.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->add_control(
			'video_loop',
			array(
				'label'        => esc_html__( 'Video Loop', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'video_playsinline',
			array(
				'label'        => esc_html__( 'Plays Inline (iOS)', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Prevents iPhone / Safari from forcing native fullscreen player.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->add_control(
			'video_pause_out_of_view',
			array(
				'label'        => esc_html__( 'Pause When Out of View', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Uses IntersectionObserver to save CPU and battery when scrolled away.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->add_control(
			'video_play_on_hover',
			array(
				'label'        => esc_html__( 'Play Only on Hover', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'description'  => esc_html__( 'If enabled, video shows poster initially and plays when mouse enters.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->end_controls_section();

		// ==========================================
		// SECTION: CAPTION & OVERLAY SETTINGS
		// ==========================================
		$this->start_controls_section(
			'section_caption_settings',
			array(
				'label' => esc_html__( 'Captions & Hover Overlay', 'mixed-media-justified-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'enable_caption',
			array(
				'label'        => esc_html__( 'Enable Captions on Hover', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'caption_position',
			array(
				'label'     => esc_html__( 'Caption Position', 'mixed-media-justified-gallery' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'bottom-left',
				'options'   => array(
					'bottom-left'   => esc_html__( 'Bottom Left (Default)', 'mixed-media-justified-gallery' ),
					'bottom-center' => esc_html__( 'Bottom Center', 'mixed-media-justified-gallery' ),
					'bottom-right'  => esc_html__( 'Bottom Right', 'mixed-media-justified-gallery' ),
					'center'        => esc_html__( 'Middle Center', 'mixed-media-justified-gallery' ),
					'top-left'      => esc_html__( 'Top Left', 'mixed-media-justified-gallery' ),
					'top-center'    => esc_html__( 'Top Center', 'mixed-media-justified-gallery' ),
					'top-right'     => esc_html__( 'Top Right', 'mixed-media-justified-gallery' ),
				),
				'condition' => array(
					'enable_caption' => 'yes',
				),
			)
		);

		$this->add_control(
			'caption_alignment',
			array(
				'label'     => esc_html__( 'Text Alignment', 'mixed-media-justified-gallery' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'mixed-media-justified-gallery' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'mixed-media-justified-gallery' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'mixed-media-justified-gallery' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'left',
				'condition' => array(
					'enable_caption' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_description',
			array(
				'label'        => esc_html__( 'Show Subtitle / Description', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'enable_caption' => 'yes',
				),
			)
		);

		$this->add_control(
			'mobile_caption_behavior',
			array(
				'label'       => esc_html__( 'Mobile Caption Behavior', 'mixed-media-justified-gallery' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'tap',
				'options'     => array(
					'tap'    => esc_html__( 'Tap to Reveal (Recommended)', 'mixed-media-justified-gallery' ),
					'always' => esc_html__( 'Always Visible on Mobile', 'mixed-media-justified-gallery' ),
					'hidden' => esc_html__( 'Hidden on Mobile', 'mixed-media-justified-gallery' ),
				),
				'condition'   => array(
					'enable_caption' => 'yes',
				),
			)
		);

		$this->end_controls_section();

		// ==========================================
		// SECTION: LIGHTBOX SETTINGS
		// ==========================================
		$this->start_controls_section(
			'section_lightbox_settings',
			array(
				'label' => esc_html__( 'Built-in Lightbox', 'mixed-media-justified-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'enable_lightbox',
			array(
				'label'        => esc_html__( 'Enable Standalone Lightbox', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Zero external dependencies. Supports images, self-hosted video, YouTube, and Vimeo with full keyboard controls.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->add_control(
			'lightbox_video_controls',
			array(
				'label'        => esc_html__( 'Show Video Controls in Lightbox', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'enable_lightbox' => 'yes',
				),
			)
		);

		$this->end_controls_section();

		// ==========================================
		// SECTION: SEO & CORE WEB VITALS
		// ==========================================
		$this->start_controls_section(
			'section_seo_performance',
			array(
				'label' => esc_html__( 'SEO & Performance', 'mixed-media-justified-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'enable_lazy_load',
			array(
				'label'        => esc_html__( 'Native Lazy Loading', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Applies loading="lazy" and decoding="async" for high Google PageSpeed scores.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->add_control(
			'enable_schema_markup',
			array(
				'label'        => esc_html__( 'Schema.org JSON-LD Markup', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'No', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Outputs ImageGallery and VideoObject rich snippet metadata for search engines.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->end_controls_section();

		// ==========================================
		// SECTION: STYLE / VISUALS & ANIMATIONS
		// ==========================================
		$this->start_controls_section(
			'section_style_gallery',
			array(
				'label' => esc_html__( 'Gallery & Overlay Style', 'mixed-media-justified-gallery' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'overlay_gradient',
			array(
				'label'        => esc_html__( 'Editorial Gradient Overlay', 'mixed-media-justified-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'mixed-media-justified-gallery' ),
				'label_off'    => esc_html__( 'Solid', 'mixed-media-justified-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Smooth transparent-to-dark gradient for optimum text legibility without blocking media.', 'mixed-media-justified-gallery' ),
			)
		);

		$this->add_control(
			'overlay_color',
			array(
				'label'     => esc_html__( 'Overlay Base Color', 'mixed-media-justified-gallery' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(0, 0, 0, 0.72)',
			)
		);

		$this->add_control(
			'hover_scale',
			array(
				'label'      => esc_html__( 'Media Hover Scale', 'mixed-media-justified-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min'  => 1.00,
						'max'  => 1.15,
						'step' => 0.01,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 1.04,
				),
			)
		);

		$this->add_control(
			'hover_animation',
			array(
				'label'   => esc_html__( 'Caption Animation', 'mixed-media-justified-gallery' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'fade-slide',
				'options' => array(
					'fade-slide' => esc_html__( 'Fade + Slide Up (Editorial Standard)', 'mixed-media-justified-gallery' ),
					'fade'       => esc_html__( 'Fade Only', 'mixed-media-justified-gallery' ),
					'none'       => esc_html__( 'Instant / None', 'mixed-media-justified-gallery' ),
				),
			)
		);

		$this->add_control(
			'transition_duration',
			array(
				'label'      => esc_html__( 'Animation Duration (s)', 'mixed-media-justified-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min'  => 0.1,
						'max'  => 1.2,
						'step' => 0.05,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 0.35,
				),
			)
		);

		$this->add_responsive_control(
			'border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'mixed-media-justified-gallery' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .mmjg-gallery-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'item_box_shadow',
				'selector' => '{{WRAPPER}} .mmjg-gallery-item',
			)
		);

		$this->end_controls_section();

		// ==========================================
		// SECTION: TYPOGRAPHY
		// ==========================================
		$this->start_controls_section(
			'section_style_typography',
			array(
				'label' => esc_html__( 'Caption Typography', 'mixed-media-justified-gallery' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'caption_title_heading',
			array(
				'label'     => esc_html__( 'Caption Title', 'mixed-media-justified-gallery' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'caption_color',
			array(
				'label'     => esc_html__( 'Title Color', 'mixed-media-justified-gallery' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .mmjg-caption-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_typography',
				'selector' => '{{WRAPPER}} .mmjg-caption-title',
			)
		);

		$this->add_control(
			'caption_desc_heading',
			array(
				'label'     => esc_html__( 'Caption Description', 'mixed-media-justified-gallery' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Description Color', 'mixed-media-justified-gallery' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255, 255, 255, 0.85)',
				'selectors' => array(
					'{{WRAPPER}} .mmjg-caption-desc' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'description_typography',
				'selector' => '{{WRAPPER}} .mmjg-caption-desc',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Helper: Extract YouTube video ID
	 */
	private function extract_youtube_id( $url ) {
		if ( empty( $url ) ) {
			return '';
		}
		$url = trim( $url );
		if ( preg_match( '/^[a-zA-Z0-9_-]{11}$/', $url ) ) {
			return $url;
		}
		if ( preg_match( '/(?:youtu.be/|youtube(?:-nocookie)?.com/(?:embed/|v/|watch?v=|watch?.+&v=|shorts/|live/|e/))([a-zA-Z0-9_-]{11})/i', $url, $matches ) ) {
			return $matches[1];
		}
		if ( preg_match( '/[?&]v=([a-zA-Z0-9_-]{11})/i', $url, $matches ) ) {
			return $matches[1];
		}
		return '';
	}

	/**
	 * Helper: Extract Vimeo video ID
	 */
	private function extract_vimeo_id( $url ) {
		if ( empty( $url ) ) {
			return '';
		}
		$url = trim( $url );
		if ( preg_match( '/^d{5,12}$/', $url ) ) {
			return $url;
		}
		if ( preg_match( '/(?:vimeo.com/(?:channels/(?:w+/)?|groups/[^/]*/videos/|album/(?:d+/)?video/|video/|manage/videos/|showcase/d+/video/|ondemand/[^/]+/|))(d{5,12})/i', $url, $matches ) ) {
			return $matches[1];
		}
		if ( preg_match( '/player.vimeo.com/video/(d{5,12})/i', $url, $matches ) ) {
			return $matches[1];
		}
		if ( preg_match( '/(d{6,11})/', $url, $matches ) ) {
			return $matches[1];
		}
		return '';
	}

	/**
	 * Helper: Compute aspect ratio for image/video item
	 */
	private function calculate_item_aspect_ratio( $item ) {
		$type = ! empty( $item['media_type'] ) ? $item['media_type'] : 'image';

		if ( 'image' === $type ) {
			if ( ! empty( $item['image']['id'] ) ) {
				$img_meta = wp_get_attachment_metadata( $item['image']['id'] );
				if ( ! empty( $img_meta['width'] ) && ! empty( $img_meta['height'] ) && $img_meta['height'] > 0 ) {
					return floatval( $img_meta['width'] / $img_meta['height'] );
				}
			}
			return 1.5; // Standard 3:2 landscape fallback
		} else {
			$ratio_option = ! empty( $item['video_aspect_ratio'] ) ? $item['video_aspect_ratio'] : '16:9';

			switch ( $ratio_option ) {
				case '16:9': return 16 / 9;
				case '9:16': return 9 / 16;
				case '1:1':  return 1.0;
				case '4:5':  return 4 / 5;
				case '4:3':  return 4 / 3;
				case '2:3':  return 2 / 3;
				case '3:2':  return 3 / 2;
				case '21:9': return 21 / 9;
				case 'custom':
					return ! empty( $item['custom_aspect_ratio'] ) ? floatval( $item['custom_aspect_ratio'] ) : ( 16 / 9 );
				case 'auto':
				default:
					if ( ! empty( $item['video']['id'] ) ) {
						$video_meta = wp_get_attachment_metadata( $item['video']['id'] );
						if ( ! empty( $video_meta['width'] ) && ! empty( $video_meta['height'] ) && $video_meta['height'] > 0 ) {
							return floatval( $video_meta['width'] / $video_meta['height'] );
						}
					}
					return 16 / 9;
			}
		}
	}

	/**
	 * Render Widget Output on Frontend
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['gallery_items'] ) ) {
			return;
		}

		$widget_id = $this->get_id();

		// JS Settings Payload (Safe JSON object)
		$client_settings = array(
			'masonryColumns'        => ! empty( $settings['masonry_columns'] ) ? intval( $settings['masonry_columns'] ) : 5,
			'masonryColumnsTablet'  => ! empty( $settings['masonry_columns_tablet'] ) ? intval( $settings['masonry_columns_tablet'] ) : 2,
			'masonryColumnsMobile'  => ! empty( $settings['masonry_columns_mobile'] ) ? intval( $settings['masonry_columns_mobile'] ) : 1,
			'gapHorizontal'         => isset( $settings['gap_horizontal']['size'] ) ? intval( $settings['gap_horizontal']['size'] ) : 12,
			'gapVertical'           => isset( $settings['gap_vertical']['size'] ) ? intval( $settings['gap_vertical']['size'] ) : 12,
			'gapHorizontalTablet'   => isset( $settings['gap_horizontal_tablet']['size'] ) ? intval( $settings['gap_horizontal_tablet']['size'] ) : 10,
			'gapVerticalTablet'     => isset( $settings['gap_vertical_tablet']['size'] ) ? intval( $settings['gap_vertical_tablet']['size'] ) : 10,
			'gapHorizontalMobile'   => isset( $settings['gap_horizontal_mobile']['size'] ) ? intval( $settings['gap_horizontal_mobile']['size'] ) : 6,
			'gapVerticalMobile'     => isset( $settings['gap_vertical_mobile']['size'] ) ? intval( $settings['gap_vertical_mobile']['size'] ) : 6,
			'videoAutoplay'         => ( 'yes' === ( $settings['video_autoplay'] ?? 'yes' ) ),
			'videoMuted'            => ( 'yes' === ( $settings['video_muted'] ?? 'yes' ) ),
			'videoLoop'             => ( 'yes' === ( $settings['video_loop'] ?? 'yes' ) ),
			'videoPlaysinline'      => ( 'yes' === ( $settings['video_playsinline'] ?? 'yes' ) ),
			'videoPauseOutOfView'   => ( 'yes' === ( $settings['video_pause_out_of_view'] ?? 'yes' ) ),
			'videoPlayOnHover'      => ( 'yes' === ( $settings['video_play_on_hover'] ?? 'no' ) ),
			'enableLightbox'        => ( 'yes' === ( $settings['enable_lightbox'] ?? 'yes' ) ),
			'lightboxVideoControls' => ( 'yes' === ( $settings['lightbox_video_controls'] ?? 'yes' ) ),
			'mobileCaptionBehavior' => ! empty( $settings['mobile_caption_behavior'] ) ? $settings['mobile_caption_behavior'] : 'tap',
		);

		// Set container wrapper attributes with Elementor API
		$this->add_render_attribute( 'wrapper', 'class', 'mmjg-gallery-container' );
		$this->add_render_attribute( 'wrapper', 'class', 'mmjg-caption-pos-' . sanitize_html_class( $settings['caption_position'] ) );
		$this->add_render_attribute( 'wrapper', 'class', 'mmjg-caption-align-' . sanitize_html_class( $settings['caption_alignment'] ) );
		$this->add_render_attribute( 'wrapper', 'class', 'mmjg-anim-' . sanitize_html_class( $settings['hover_animation'] ) );
		$this->add_render_attribute( 'wrapper', 'class', ( 'yes' === $settings['overlay_gradient'] ) ? 'mmjg-overlay-gradient' : 'mmjg-overlay-solid' );
		$this->add_render_attribute( 'wrapper', 'data-settings', wp_json_encode( $client_settings ) );
		$this->add_render_attribute( 'wrapper', 'id', 'mmjg-gallery-' . esc_attr( $widget_id ) );
		$this->add_render_attribute( 'wrapper', 'style', sprintf(
			'--mmjg-overlay-color: %s; --mmjg-hover-scale: %s; --mmjg-transition-duration: %ss;',
			esc_attr( $settings['overlay_color'] ),
			esc_attr( ! empty( $settings['hover_scale']['size'] ) ? $settings['hover_scale']['size'] : '1.04' ),
			esc_attr( ! empty( $settings['transition_duration']['size'] ) ? $settings['transition_duration']['size'] : '0.35' )
		) );

		// Schema.org structured data array
		$schema_items = array();

		?>
		<div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>
			<div class="mmjg-gallery-stage" role="region" aria-label="<?php esc_attr_e( 'Mixed Media Gallery', 'mixed-media-justified-gallery' ); ?>">
				<?php
				foreach ( $settings['gallery_items'] as $index => $item ) :
					$media_type    = ! empty( $item['media_type'] ) ? $item['media_type'] : 'image';
					$video_source  = ! empty( $item['video_source'] ) ? $item['video_source'] : 'self_hosted';
					$aspect_ratio  = $this->calculate_item_aspect_ratio( $item );
					$caption       = ! empty( $item['caption'] ) ? sanitize_text_field( $item['caption'] ) : '';
					$description   = ! empty( $item['description'] ) ? sanitize_text_field( $item['description'] ) : '';
					$has_link      = ! empty( $item['custom_link']['url'] );
					$lightbox_ok   = ( 'yes' === $settings['enable_lightbox'] ) && ( ! isset( $item['enable_lightbox_item'] ) || 'yes' === $item['enable_lightbox_item'] );

					$media_url = '';
					$poster_url = '';
					$alt_text = $caption;
					$youtube_id = '';
					$vimeo_id = '';

					if ( 'image' === $media_type ) {
						$media_url = ! empty( $item['image']['url'] ) ? $item['image']['url'] : '';
						if ( ! empty( $item['image']['id'] ) ) {
							$alt_meta = get_post_meta( $item['image']['id'], '_wp_attachment_image_alt', true );
							if ( ! empty( $alt_meta ) ) {
								$alt_text = $alt_meta;
							}
						}
					} else {
						// Video routing
						if ( 'youtube' === $video_source ) {
							$raw_yt = ! empty( $item['youtube_url'] ) ? $item['youtube_url'] : '';
							$youtube_id = $this->extract_youtube_id( $raw_yt );
							if ( empty( $youtube_id ) && ! empty( $raw_yt ) ) {
								$youtube_id = $raw_yt;
							}
							$media_url = $youtube_id ? 'https://www.youtube-nocookie.com/embed/' . $youtube_id : '';
							// Default to 16:9 maxresdefault or mqdefault with fallback to eliminate black bars
							$poster_url = ! empty( $item['video_poster']['url'] ) 
								? $item['video_poster']['url'] 
								: ( $youtube_id ? 'https://img.youtube.com/vi/' . $youtube_id . '/maxresdefault.jpg' : '' );
						} elseif ( 'vimeo' === $video_source ) {
							$raw_vm = ! empty( $item['vimeo_url'] ) ? $item['vimeo_url'] : '';
							$vimeo_id = $this->extract_vimeo_id( $raw_vm );
							if ( empty( $vimeo_id ) && ! empty( $raw_vm ) ) {
								$vimeo_id = $raw_vm;
							}
							$media_url = $vimeo_id ? 'https://player.vimeo.com/video/' . $vimeo_id : '';
							$poster_url = ! empty( $item['video_poster']['url'] ) ? $item['video_poster']['url'] : '';
						} else {
							$media_url  = ! empty( $item['video']['url'] ) ? $item['video']['url'] : '';
							$poster_url = ! empty( $item['video_poster']['url'] ) ? $item['video_poster']['url'] : '';
						}
					}

					if ( empty( $media_url ) && empty( $poster_url ) && empty( $youtube_id ) && empty( $vimeo_id ) ) {
						continue;
					}

					// Collect schema
					if ( 'yes' === $settings['enable_schema_markup'] ) {
						if ( 'image' === $media_type ) {
							$schema_items[] = array(
								'@type'       => 'ImageObject',
								'contentUrl'  => esc_url( $media_url ),
								'name'        => esc_attr( $caption ),
								'description' => esc_attr( $description ),
							);
						} else {
							$schema_items[] = array(
								'@type'        => 'VideoObject',
								'name'         => esc_attr( $caption ? $caption : 'Video Gallery Item' ),
								'description'  => esc_attr( $description ? $description : 'Video item in gallery' ),
								'thumbnailUrl' => esc_url( $poster_url ? $poster_url : $media_url ),
								'contentUrl'   => esc_url( $media_url ),
								'uploadDate'   => gmdate( 'c' ),
							);
						}
					}

					$item_classes = array(
						'mmjg-gallery-item',
						'mmjg-item-' . sanitize_html_class( $media_type ),
						'mmjg-source-' . sanitize_html_class( $video_source ),
					);
					?>
					<div 
						class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>"
						data-index="<?php echo esc_attr( $index ); ?>"
						data-type="<?php echo esc_attr( $media_type ); ?>"
						data-source="<?php echo esc_attr( $video_source ); ?>"
						data-aspect-ratio="<?php echo esc_attr( number_format( $aspect_ratio, 4, '.', '' ) ); ?>"
						data-media-url="<?php echo esc_url( $media_url ); ?>"
						data-poster-url="<?php echo esc_url( $poster_url ); ?>"
						data-youtube-id="<?php echo esc_attr( $youtube_id ); ?>"
						data-vimeo-id="<?php echo esc_attr( $vimeo_id ); ?>"
						data-caption="<?php echo esc_attr( $caption ); ?>"
						data-description="<?php echo esc_attr( $description ); ?>"
						data-lightbox="<?php echo $lightbox_ok ? 'true' : 'false'; ?>"
						tabindex="0"
						role="group"
						aria-label="<?php echo esc_attr( $caption ? $caption : __( 'Gallery Media Item', 'mixed-media-justified-gallery' ) ); ?>"
					>
						<div class="mmjg-item-inner">
							<?php if ( 'image' === $media_type ) : ?>
								<img 
									src="<?php echo esc_url( $media_url ); ?>" 
									alt="<?php echo esc_attr( $alt_text ); ?>" 
									<?php if ( 'yes' === $settings['enable_lazy_load'] ) echo 'loading="lazy" decoding="async"'; ?>
									class="mmjg-media-element mmjg-image-element"
								/>
							<?php elseif ( 'video' === $media_type && 'self_hosted' === $video_source ) : ?>
								<video 
									src="<?php echo esc_url( $media_url ); ?>"
									<?php if ( ! empty( $poster_url ) ) : ?>poster="<?php echo esc_url( $poster_url ); ?>"<?php endif; ?>
									<?php if ( 'yes' === $settings['video_autoplay'] && 'no' === $settings['video_play_on_hover'] ) echo 'autoplay '; ?>
									muted
									<?php if ( 'yes' === $settings['video_loop'] ) echo 'loop '; ?>
									playsinline
									webkit-playsinline
									preload="auto"
									class="mmjg-media-element mmjg-video-element"
								></video>
								<div class="mmjg-video-badge" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
								</div>
							<?php elseif ( 'video' === $media_type && 'youtube' === $video_source ) : ?>
								<!-- YouTube Video Tile -->
								<?php if ( ! empty( $poster_url ) ) : ?>
									<img 
										src="<?php echo esc_url( $poster_url ); ?>" 
										alt="<?php echo esc_attr( $caption ? $caption : 'YouTube Video Preview' ); ?>" 
										<?php if ( 'yes' === $settings['enable_lazy_load'] ) echo 'loading="lazy" decoding="async"'; ?>
										class="mmjg-media-element mmjg-video-poster mmjg-youtube-poster"
										onerror="this.onerror=null;this.src='https://img.youtube.com/vi/<?php echo esc_attr( $youtube_id ); ?>/mqdefault.jpg';"
									/>
								<?php endif; ?>
								<?php if ( 'yes' === $settings['video_autoplay'] && 'no' === $settings['video_play_on_hover'] && ! empty( $youtube_id ) ) : ?>
									<iframe 
										src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr( $youtube_id ); ?>?autoplay=1&mute=1&controls=0&loop=1&playlist=<?php echo esc_attr( $youtube_id ); ?>&playsinline=1&rel=0&showinfo=0&modestbranding=1&iv_load_policy=3&disablekb=1&fs=0&enablejsapi=1"
										allow="autoplay; encrypted-media; picture-in-picture"
										tabindex="-1"
										aria-hidden="true"
										class="mmjg-media-element mmjg-embed-iframe mmjg-youtube-iframe"
									></iframe>
								<?php endif; ?>
								<div class="mmjg-video-badge mmjg-video-badge-embed" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
								</div>
							<?php else : ?>
								<!-- Vimeo Video Tile -->
								<img 
									src="<?php echo esc_url( ! empty( $poster_url ) ? $poster_url : 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="9" viewBox="0 0 16 9"><rect width="16" height="9" fill="%2318181b"/></svg>' ); ?>" 
									alt="<?php echo esc_attr( $caption ? $caption : 'Vimeo Video Preview' ); ?>" 
									<?php if ( 'yes' === $settings['enable_lazy_load'] ) echo 'loading="lazy" decoding="async"'; ?>
									class="mmjg-media-element mmjg-video-poster mmjg-vimeo-poster"
									data-vimeo-id="<?php echo esc_attr( $vimeo_id ); ?>"
								/>
								<?php if ( 'yes' === $settings['video_autoplay'] && 'no' === $settings['video_play_on_hover'] && ! empty( $vimeo_id ) ) : ?>
									<iframe 
										src="https://player.vimeo.com/video/<?php echo esc_attr( $vimeo_id ); ?>?autoplay=1&muted=1&loop=1&background=1&autopause=0&controls=0"
										allow="autoplay; fullscreen; picture-in-picture"
										tabindex="-1"
										aria-hidden="true"
										class="mmjg-media-element mmjg-embed-iframe mmjg-vimeo-iframe"
									></iframe>
								<?php endif; ?>
								<div class="mmjg-video-badge mmjg-video-badge-embed mmjg-vimeo-badge" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M22.396 7.164c-.093 2.026-1.507 4.798-4.245 8.32C15.323 19.16 12.93 21 10.97 21c-1.214 0-2.24-1.12-3.08-3.36-.56-2.052-1.118-4.105-1.68-6.158-.62-2.24-1.29-3.36-2-3.36-.156 0-.7.327-1.634.98L1.44 7.64C2.59 6.63 3.743 5.62 4.9 4.61c1.588-1.37 2.77-2.118 3.547-2.243 1.838-.186 2.97.994 3.398 3.544.46 2.735.78 4.437.957 5.105.53 2.27 1.11 3.407 1.74 3.407.498 0 1.246-.777 2.243-2.333.996-1.556 1.525-2.736 1.587-3.544.125-1.306-.374-1.96-1.495-1.96-.53 0-1.074.124-1.634.373 1.09-3.578 3.16-5.304 6.21-5.18 2.273.093 3.348 1.54 3.223 4.34z"/></svg>
								</div>
							<?php endif; ?>

							<?php if ( 'yes' === $settings['enable_caption'] && ( ! empty( $caption ) || ! empty( $description ) ) ) : ?>
								<div class="mmjg-overlay-layer">
									<div class="mmjg-caption-wrap">
										<?php if ( ! empty( $caption ) ) : ?>
											<h3 class="mmjg-caption-title"><?php echo esc_html( $caption ); ?></h3>
										<?php endif; ?>
										<?php if ( 'yes' === $settings['show_description'] && ! empty( $description ) ) : ?>
											<p class="mmjg-caption-desc"><?php echo esc_html( $description ); ?></p>
										<?php endif; ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( $has_link ) : ?>
								<a 
									href="<?php echo esc_url( $item['custom_link']['url'] ); ?>" 
									class="mmjg-direct-link-mask" 
									<?php if ( ! empty( $item['custom_link']['is_external'] ) ) echo 'target="_blank" rel="noopener noreferrer"'; ?>
									aria-label="<?php echo esc_attr( $caption ); ?>"
								></a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<?php if ( 'yes' === $settings['enable_schema_markup'] && ! empty( $schema_items ) ) : ?>
			<!-- Mixed Media Justified Gallery SEO Structured Data -->
			<script type="application/ld+json">
			<?php
			echo wp_json_encode(
				array(
					'@context'   => 'https://schema.org',
					'@type'      => 'ImageGallery',
					'name'       => esc_attr( $this->get_title() ),
					'hasPart'    => $schema_items,
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			);
			?>
			</script>
		<?php endif; ?>
		<?php
	}
}
