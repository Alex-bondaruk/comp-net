<?php
/**
 * Home page sections.
 *
 * @package CompNet
 */

namespace CompNet\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Hero with task tiles.
 */
function render_hero(): void {
	$tasks = array(
		array(
			'title'    => __( 'Office', 'comp-net' ),
			'text'     => __( 'Laptops and desktops for documents, email and browsing', 'comp-net' ),
			'category' => 'desktops',
		),
		array(
			'title'    => __( 'Study', 'comp-net' ),
			'text'     => __( 'Laptops for lectures, online classes and homework', 'comp-net' ),
			'category' => 'laptops',
		),
		array(
			'title'    => __( 'Gaming', 'comp-net' ),
			'text'     => __( 'Powerful processors and plenty of memory for modern games', 'comp-net' ),
			'category' => 'components',
		),
		array(
			'title'    => __( 'Graphics and video', 'comp-net' ),
			'text'     => __( 'Fast storage and plenty of memory for editing', 'comp-net' ),
			'category' => 'components',
		),
	);
	?>
	<section class="cn-container cn-hero">
		<h1 class="cn-hero__title"><?php esc_html_e( 'Choose your gear by task', 'comp-net' ); ?></h1>
		<p class="cn-hero__lead"><?php esc_html_e( 'Compare processor, memory and warranty at a glance. Nova Poshta delivery across Ukraine.', 'comp-net' ); ?></p>
		<ul class="cn-tasks">
			<?php foreach ( $tasks as $task ) : ?>
				<li>
					<a class="cn-tasks__item" href="<?php echo esc_url( category_link( $task['category'] ) ); ?>">
						<span class="cn-tasks__title"><?php echo esc_html( $task['title'] ); ?></span>
						<span class="cn-tasks__text"><?php echo esc_html( $task['text'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php
}

/**
 * Category tiles.
 */
function render_categories(): void {
	$categories = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			'orderby'    => 'term_id',
		)
	);
	if ( is_wp_error( $categories ) || ! $categories ) {
		return;
	}
	?>
	<section class="cn-container cn-section">
		<h2 class="cn-section__title"><?php esc_html_e( 'Categories', 'comp-net' ); ?></h2>
		<ul class="cn-cats">
			<?php foreach ( $categories as $category ) : ?>
				<?php $thumb_id = (int) get_term_meta( $category->term_id, 'thumbnail_id', true ); ?>
				<li>
					<a class="cn-cats__item" href="<?php echo esc_url( get_term_link( $category ) ); ?>">
						<span class="cn-cats__photo">
							<?php
							if ( $thumb_id ) {
								echo wp_get_attachment_image( $thumb_id, 'woocommerce_thumbnail' );
							}
							?>
						</span>
						<span class="cn-cats__name"><?php echo esc_html( $category->name ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php
}

/**
 * Laptop selection using the same cards as the catalog.
 */
function render_featured(): void {
	if ( ! function_exists( 'WC' ) || ! term_exists( 'laptops', 'product_cat' ) ) {
		return;
	}
	?>
	<section class="cn-container cn-section cn-featured">
		<div class="cn-section__head">
			<h2 class="cn-section__title"><?php esc_html_e( 'Laptops', 'comp-net' ); ?></h2>
			<a class="cn-section__link" href="<?php echo esc_url( category_link( 'laptops' ) ); ?>"><?php esc_html_e( 'All laptops', 'comp-net' ); ?></a>
		</div>
		<?php echo do_shortcode( '[products category="laptops" limit="4" columns="4"]' ); ?>
	</section>
	<?php
}

/**
 * Benefits strip; every claim in it matches the store configuration.
 */
function render_trust(): void {
	$items = array(
		array(
			'title' => __( 'Nova Poshta delivery', 'comp-net' ),
			'text'  => __( 'Across Ukraine: to a branch or by courier.', 'comp-net' ),
		),
		array(
			'title' => __( 'Pay on delivery', 'comp-net' ),
			'text'  => __( 'Pay when you receive your order.', 'comp-net' ),
		),
		array(
			'title' => __( 'Warranty in every card', 'comp-net' ),
			'text'  => __( 'The warranty period is visible before you buy, no digging through descriptions.', 'comp-net' ),
		),
	);
	?>
	<section class="cn-trust">
		<ul class="cn-container cn-trust__list">
			<?php foreach ( $items as $item ) : ?>
				<li>
					<h3 class="cn-trust__title"><?php echo esc_html( $item['title'] ); ?></h3>
					<p class="cn-trust__text"><?php echo esc_html( $item['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php
}
