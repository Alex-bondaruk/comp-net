<?php
// Налаштування мов Polylang: українська (за замовчуванням) та англійська.
// Запуск: scripts/configure.sh. Ідемпотентно.

$languages = PLL()->model->languages;
$wanted    = array(
	array( 'locale' => 'uk', 'slug' => 'uk', 'name' => 'Українська', 'term_group' => 0, 'flag' => 'ua' ),
	array( 'locale' => 'en_US', 'slug' => 'en', 'name' => 'English', 'term_group' => 1, 'flag' => 'us' ),
);

foreach ( $wanted as $args ) {
	if ( $languages->get( $args['slug'] ) ) {
		echo "Мова {$args['slug']} уже є.\n";
		continue;
	}
	$result = $languages->add( $args );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	echo "Додано мову {$args['slug']}.\n";
}

PLL()->model->options['default_lang'] = 'uk';
PLL()->model->options['force_lang']   = 1; // /en/ у шляху URL.
PLL()->model->options['hide_default'] = 1; // Українська без префікса.
update_option( 'polylang', PLL()->model->options->get_all() ?? get_option( 'polylang' ) );
echo "Мова за замовчуванням: uk.\n";
