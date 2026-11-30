<?php
/**
 * Шапка сайту: логотип, меню, мови, кошик.
 *
 * @package CompNet
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="cn-header">
	<div class="cn-container cn-header__inner">
		<a class="cn-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php bloginfo( 'name' ); ?>
		</a>

		<nav class="cn-header__nav" aria-label="<?php esc_attr_e( 'Головне меню', 'comp-net' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'cn-menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<div class="cn-header__tools">
			<?php if ( function_exists( 'pll_the_languages' ) ) : ?>
				<ul class="cn-lang">
					<?php
					pll_the_languages(
						array(
							'show_wrapper'  => false,
							'show_flags'    => false,
							'show_labels'   => 'codes',
							'hide_if_empty' => false,
						)
					);
					?>
				</ul>
			<?php endif; ?>

			<?php if ( function_exists( 'WC' ) ) : ?>
				<a class="cn-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php esc_html_e( 'Кошик', 'comp-net' ); ?>
					<span class="cn-cart__count"><?php echo esc_html( (string) WC()->cart->get_cart_contents_count() ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>
