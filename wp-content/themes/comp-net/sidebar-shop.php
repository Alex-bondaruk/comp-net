<?php
/**
 * Filters sidebar - product listings only.
 *
 * @package CompNet
 */

if ( ! is_shop() && ! is_product_taxonomy() ) {
	return;
}
?>
<details class="cn-shop__filters" open>
	<summary class="cn-shop__filters-toggle"><?php esc_html_e( 'Filters', 'comp-net' ); ?></summary>
	<?php dynamic_sidebar( 'shop-filters' ); ?>
</details>
