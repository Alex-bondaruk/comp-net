<?php
// Polylang languages: Ukrainian (default) and English.
// Run via scripts/configure.sh. Idempotent.

$languages = PLL()->model->languages;
$wanted    = array(
	array( 'locale' => 'uk', 'slug' => 'uk', 'name' => 'Українська', 'term_group' => 0, 'flag' => 'ua' ),
	array( 'locale' => 'en_US', 'slug' => 'en', 'name' => 'English', 'term_group' => 1, 'flag' => 'us' ),
);

foreach ( $wanted as $args ) {
	if ( $languages->get( $args['slug'] ) ) {
		echo "Language {$args['slug']} already exists.\n";
		continue;
	}
	$result = $languages->add( $args );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	echo "Added language {$args['slug']}.\n";
}

PLL()->model->options['default_lang'] = 'uk';
PLL()->model->options['force_lang']   = 1; // /en/ in the URL path.
PLL()->model->options['hide_default'] = 1; // Ukrainian without a prefix.
update_option( 'polylang', PLL()->model->options->get_all() ?? get_option( 'polylang' ) );
echo "Default language: uk.\n";
