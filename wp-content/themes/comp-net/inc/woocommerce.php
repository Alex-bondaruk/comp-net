<?php
/**
 * Інтеграція з WooCommerce: обгортки сторінок і бічна панель фільтрів.
 *
 * @package CompNet
 */

namespace CompNet\Theme;

defined( 'ABSPATH' ) || exit;

// Прибираємо стандартні обгортки WooCommerce, підставляємо власні.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

/**
 * Відкриває контейнер сторінки магазину.
 */
function shop_wrapper_start(): void {
	echo '<div class="cn-container cn-shop"><main class="cn-shop__main">';
}
add_action( 'woocommerce_before_main_content', __NAMESPACE__ . '\shop_wrapper_start', 10 );

/**
 * Закриває основну колонку.
 */
function shop_main_end(): void {
	echo '</main>';
}
add_action( 'woocommerce_after_main_content', __NAMESPACE__ . '\shop_main_end', 10 );

/**
 * Закриває контейнер після бічної панелі (хук викликається завжди).
 */
function shop_wrapper_end(): void {
	echo '</div>';
}
add_action( 'woocommerce_sidebar', __NAMESPACE__ . '\shop_wrapper_end', 20 );

/**
 * Реєструє бічну панель із фільтрами каталогу.
 */
function register_shop_sidebar(): void {
	register_sidebar(
		array(
			'id'            => 'shop-filters',
			'name'          => __( 'Фільтри магазину', 'comp-net' ),
			'before_widget' => '<section class="cn-filter %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="cn-filter__title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', __NAMESPACE__ . '\register_shop_sidebar' );
