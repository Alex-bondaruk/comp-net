<?php
/**
 * Підвал сайту.
 *
 * @package CompNet
 */

?>
<footer class="cn-footer">
	<div class="cn-container cn-footer__inner">
		<a class="cn-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		<?php
		wp_nav_menu(
			array(
				'theme_location'  => 'primary',
				'container'       => 'nav',
				'container_class' => 'cn-footer__nav',
				'menu_class'      => 'cn-menu',
				'fallback_cb'     => false,
				'depth'           => 1,
			)
		);
		?>
		<p class="cn-footer__copy">
			<?php
			/* translators: 1: рік, 2: назва сайту. */
			printf( esc_html__( '© %1$s %2$s', 'comp-net' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
			?>
		</p>
	</div>
</footer>
<?php
wp_footer();
?>
</body>
</html>
