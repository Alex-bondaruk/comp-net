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

/**
 * Оновлює лічильник кошика в шапці після додавання товару (AJAX-фрагмент).
 *
 * @param array<string, string> $fragments Фрагменти WooCommerce.
 * @return array<string, string>
 */
function cart_count_fragment( array $fragments ): array {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;

	$fragments['span.cn-cart__count'] = '<span class="cn-cart__count">' . esc_html( (string) $count ) . '</span>';

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', __NAMESPACE__ . '\cart_count_fragment' );

/**
 * Виводить таблицю характеристик у картці товару в списку.
 * Вибір рядків робить плагін (Specs); без нього таблиці немає.
 */
function loop_specs(): void {
	global $product;

	if ( ! $product instanceof \WC_Product || ! class_exists( '\CompNet\Core\Specs' ) ) {
		return;
	}

	$specs = array();
	foreach ( \CompNet\Core\Specs::slugs() as $slug ) {
		$taxonomy       = wc_attribute_taxonomy_name( $slug );
		$specs[ $slug ] = array(
			'label' => wc_attribute_label( $taxonomy ),
			'value' => $product->get_attribute( $taxonomy ),
		);
	}

	$rows = \CompNet\Core\Specs::loop_rows( $specs );
	if ( ! $rows ) {
		return;
	}

	echo '<dl class="cn-specs">';
	foreach ( $rows as $row ) {
		printf(
			'<div class="cn-specs__row"><dt>%1$s</dt><dd>%2$s</dd></div>',
			esc_html( $row['label'] ),
			esc_html( $row['value'] )
		);
	}
	echo '</dl>';
}
add_action( 'woocommerce_after_shop_loop_item_title', __NAMESPACE__ . '\loop_specs', 6 );

/**
 * Адреса категорії товарів за slug; якщо категорії немає — сторінка магазину.
 *
 * @param string $slug Slug категорії.
 * @return string
 */
function category_link( string $slug ): string {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	$link = $term ? get_term_link( $term ) : '';

	return is_string( $link ) && '' !== $link ? $link : wc_get_page_permalink( 'shop' );
}
