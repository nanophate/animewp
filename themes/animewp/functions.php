<?php
/**
 * Theme setup and presentation.
 *
 * @package animewp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/inc/distribution-updater.php';

function animewp_setup() {
	load_theme_textdomain( 'animewp', get_template_directory() . '/languages' );
	// Use Core's document title on custom starter previews as well as the template canvas.
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_editor_style( array( 'assets/css/compat.css', 'assets/css/animewp.css', 'assets/css/editor.css' ) );
}
add_action( 'after_setup_theme', 'animewp_setup' );

/** Explain the six page layouts in the Site Editor's Templates gallery. */
function animewp_describe_templates( $templates, $query, $type ) {
	if ( 'wp_template' !== $type ) {
		return $templates;
	}
	$descriptions = array(
		'animewp-canvas'   => __( '共通メニューとフッターの間に本文を全幅で配置します。タイトルは本文に追加します。', 'animewp' ),
		'animewp-landing'  => __( '作品LP用。作品紹介・各話・放送予定などのページ内リンクが付いたヘッダーです。', 'animewp' ),
		'animewp-showcase' => __( 'ページ内メニューがスクロール中も残り、最後に画像付きフッターを表示します。', 'animewp' ),
		'animewp-left'     => __( '左にメニューを固定し、右に本文を表示します。狭い画面では上部メニューになります。', 'animewp' ),
		'animewp-right'    => __( '右にメニューを固定し、左に本文を表示します。狭い画面では上部メニューになります。', 'animewp' ),
		'animewp-overlay'  => __( '画面幅にかかわらず、ボタンを押すとメニューが全面に開きます。', 'animewp' ),
	);
	foreach ( $templates as $template ) {
		if ( 'animewp' === $template->theme && 'theme' === $template->source && empty( $template->description ) && isset( $descriptions[ $template->slug ] ) ) {
			$template->description = $descriptions[ $template->slug ];
		}
	}
	return $templates;
}
add_filter( 'get_block_templates', 'animewp_describe_templates', 10, 3 );

function animewp_assets() {
	wp_enqueue_style( 'animewp-compat', get_theme_file_uri( 'assets/css/compat.css' ), array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_style( 'animewp-theme', get_theme_file_uri( 'assets/css/animewp.css' ), array( 'animewp-compat' ), wp_get_theme()->get( 'Version' ) );
	// Front end only: spacing defaults for content saved before 2.0 (see the file header).
	wp_enqueue_style( 'animewp-defaults', get_theme_file_uri( 'assets/css/defaults.css' ), array( 'animewp-theme' ), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'animewp-presentation', get_theme_file_uri( 'assets/js/presentation.js' ), array(), wp_get_theme()->get( 'Version' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'animewp_assets' );

function animewp_body_classes( $classes ) {
	$classes[] = 'animewp-theme';
	return $classes;
}
add_filter( 'body_class', 'animewp_body_classes' );

function animewp_register_designs() {
	register_block_pattern_category( 'animewp-examples', array( 'label' => __( 'animewp：区画の見本', 'animewp' ) ) );
	register_block_pattern_category( 'animewp-example-pages', array( 'label' => __( 'animewp：ページの見本', 'animewp' ) ) );
	register_block_pattern_category( 'animewp-components', array( 'label' => __( 'animewp：個別のパーツ', 'animewp' ) ) );
	register_block_pattern_category( 'animewp-layout-parts', array( 'label' => __( 'animewp：組み合わせパーツ', 'animewp' ) ) );
	register_block_pattern_category( 'animewp-scene-parts', array( 'label' => __( 'animewp：装飾付きの演出', 'animewp' ) ) );
	register_block_pattern_category( 'animewp-headers', array( 'label' => __( 'animewp：ヘッダー', 'animewp' ) ) );
	register_block_pattern_category( 'animewp-footers', array( 'label' => __( 'animewp：フッター', 'animewp' ) ) );
	// Text and section styles with editable typography/colors live in styles/*.json
	// (Styles → Blocks → …). These remaining styles are decorative behaviour only.
	$styles = array(
		'core/group'     => array( 'animewp-reveal' => __( 'animewp：控えめに表示', 'animewp' ), 'animewp-texture' => __( 'animewp：細い罫線のテクスチャ', 'animewp' ) ),
		'core/details'   => array( 'animewp-details' => __( 'animewp：開閉カード', 'animewp' ) ),
		'core/image'     => array( 'animewp-portrait' => __( 'animewp：人物画像', 'animewp' ), 'animewp-portrait-crop' => __( 'animewp：人物を上寄せで切り抜く', 'animewp' ), 'animewp-fade-start' => __( 'animewp：左端をフェード', 'animewp' ), 'animewp-fade-bottom' => __( 'animewp：下端をフェード', 'animewp' ) ),
	);
	foreach ( $styles as $block_name => $definitions ) {
		foreach ( $definitions as $name => $label ) {
			register_block_style( $block_name, array( 'name' => $name, 'label' => $label ) );
		}
	}
}
add_action( 'init', 'animewp_register_designs' );

require_once get_theme_file_path( 'inc/starters.php' );
require_once get_theme_file_path( 'inc/design-settings.php' );
require_once get_theme_file_path( 'inc/component-patterns.php' );

/**
 * Examples in examples/*.php are generated by scripts/build-examples.js. An
 * example that uses AnimeWP Blocks is registered only when those blocks are.
 */
function animewp_register_examples() {
	$registry = WP_Block_Type_Registry::get_instance();
	$headers  = array( 'title' => 'Title', 'slug' => 'Slug', 'categories' => 'Categories', 'description' => 'Description', 'requires' => 'Requires Blocks', 'viewport' => 'Viewport Width' );
	foreach ( glob( get_theme_file_path( 'examples/*.php' ) ) as $file ) {
		$data     = get_file_data( $file, $headers );
		$requires = array_filter( array_map( 'trim', explode( ',', $data['requires'] ) ) );
		foreach ( $requires as $name ) {
			if ( ! $registry->is_registered( $name ) ) {
				continue 2;
			}
		}
		ob_start();
		// Generated examples return translatable labels. Keep file headers as
		// a fallback for child themes that still supply markup-only examples.
		$labels = include $file;
		register_block_pattern(
			$data['slug'],
			array(
				'title'         => $labels['title'] ?? $data['title'],
				'description'   => $labels['description'] ?? $data['description'],
				'categories'    => array_filter( array_map( 'trim', explode( ',', $data['categories'] ) ) ),
				'content'       => ob_get_clean(),
				'viewportWidth' => (int) $data['viewport'] ? (int) $data['viewport'] : 1280,
			)
		);
	}
}
// After plugins register their blocks on init.
add_action( 'init', 'animewp_register_examples', 20 );

/** Keep character/cast patterns freely composable in the editor (core blocks only). */
function animewp_profile_editor_controls() {
	wp_enqueue_script(
		'animewp-profile-editor-controls',
		get_theme_file_uri( 'assets/js/profile-editor-controls.js' ),
		array( 'wp-hooks', 'wp-element', 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-i18n' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'animewp_profile_editor_controls' );
