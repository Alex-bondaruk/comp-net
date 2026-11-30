<?php
/**
 * Бічна панель фільтрів — лише на списках товарів.
 *
 * @package CompNet
 */

if ( ! is_shop() && ! is_product_taxonomy() ) {
	return;
}
?>
<aside class="cn-shop__filters" aria-label="<?php esc_attr_e( 'Фільтри', 'comp-net' ); ?>">
	<?php dynamic_sidebar( 'shop-filters' ); ?>
</aside>
