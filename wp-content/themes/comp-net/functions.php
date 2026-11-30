<?php
/**
 * Підключення функцій теми.
 *
 * @package CompNet
 */

namespace CompNet\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Реєструє підтримку можливостей теми.
 */
function setup(): void {
	load_theme_textdomain( 'comp-net', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );

	register_nav_menus(
		array(
			'primary' => __( 'Головне меню', 'comp-net' ),
		)
	);
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

/**
 * Підключає стилі теми. Версія — час зміни файла, щоб оновлювався кеш.
 */
function enqueue_assets(): void {
	$path = get_template_directory() . '/assets/css/main.css';
	wp_enqueue_style(
		'comp-net-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		(string) filemtime( $path )
	);

	$script = get_template_directory() . '/assets/js/filters.js';
	wp_enqueue_script(
		'comp-net-filters',
		get_template_directory_uri() . '/assets/js/filters.js',
		array(),
		(string) filemtime( $script ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );

require_once __DIR__ . '/inc/woocommerce.php';
require_once __DIR__ . '/inc/home.php';
