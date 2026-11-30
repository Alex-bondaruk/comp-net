<?php
/**
 * Секції головної сторінки.
 *
 * @package CompNet
 */

namespace CompNet\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Hero із плитками завдань.
 */
function render_hero(): void {
	$tasks = array(
		array(
			'title'    => __( 'Офіс', 'comp-net' ),
			'text'     => __( 'Ноутбуки та системні блоки для документів, пошти й браузера', 'comp-net' ),
			'category' => 'desktops',
		),
		array(
			'title'    => __( 'Навчання', 'comp-net' ),
			'text'     => __( 'Ноутбуки для лекцій, онлайн-занять і домашніх завдань', 'comp-net' ),
			'category' => 'laptops',
		),
		array(
			'title'    => __( 'Ігри', 'comp-net' ),
			'text'     => __( 'Потужні процесори й багато пам\'яті для сучасних ігор', 'comp-net' ),
			'category' => 'components',
		),
		array(
			'title'    => __( 'Графіка й відео', 'comp-net' ),
			'text'     => __( 'Швидкі накопичувачі та обсяг пам\'яті для монтажу', 'comp-net' ),
			'category' => 'components',
		),
	);
	?>
	<section class="cn-container cn-hero">
		<h1 class="cn-hero__title"><?php esc_html_e( 'Підберіть техніку за завданням', 'comp-net' ); ?></h1>
		<p class="cn-hero__lead"><?php esc_html_e( 'Порівнюйте процесор, пам\'ять і гарантію одним поглядом. Доставка Новою поштою по всій Україні.', 'comp-net' ); ?></p>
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
 * Плитки категорій.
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
		<h2 class="cn-section__title"><?php esc_html_e( 'Категорії', 'comp-net' ); ?></h2>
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
 * Добірка ноутбуків тими самими картками, що й у каталозі.
 */
function render_featured(): void {
	if ( ! function_exists( 'WC' ) || ! term_exists( 'laptops', 'product_cat' ) ) {
		return;
	}
	?>
	<section class="cn-container cn-section cn-featured">
		<div class="cn-section__head">
			<h2 class="cn-section__title"><?php esc_html_e( 'Ноутбуки', 'comp-net' ); ?></h2>
			<a class="cn-section__link" href="<?php echo esc_url( category_link( 'laptops' ) ); ?>"><?php esc_html_e( 'Усі ноутбуки', 'comp-net' ); ?></a>
		</div>
		<?php echo do_shortcode( '[products category="laptops" limit="4" columns="4"]' ); ?>
	</section>
	<?php
}

/**
 * Смуга з перевагами; усе в ній відповідає налаштуванням магазину.
 */
function render_trust(): void {
	$items = array(
		array(
			'title' => __( 'Доставка Новою поштою', 'comp-net' ),
			'text'  => __( 'По всій Україні: на відділення або кур\'єром.', 'comp-net' ),
		),
		array(
			'title' => __( 'Оплата при отриманні', 'comp-net' ),
			'text'  => __( 'Розраховуйтесь, коли отримаєте замовлення.', 'comp-net' ),
		),
		array(
			'title' => __( 'Гарантія в кожній картці', 'comp-net' ),
			'text'  => __( 'Термін гарантії видно до покупки, без пошуку в описі.', 'comp-net' ),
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
