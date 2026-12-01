<?php
/**
 * Plugin Name: Comp-Net Core
 * Description: Business logic of the comp-net online store.
 * Domain Path: /languages
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Text Domain: comp-net-core
 *
 * @package CompNetCore
 */

namespace CompNet\Core;

defined( 'ABSPATH' ) || exit;

const VERSION = '0.1.0';

require_once __DIR__ . '/includes/class-catalog.php';
require_once __DIR__ . '/includes/class-checkout.php';
require_once __DIR__ . '/includes/class-compat.php';
require_once __DIR__ . '/includes/class-specs.php';

register_activation_hook( __FILE__, array( Catalog::class, 'seed' ) );

Compat::init( __FILE__ );

add_action(
	'init',
	static function (): void {
		load_plugin_textdomain( 'comp-net-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}
);

add_action( 'plugins_loaded', array( Checkout::class, 'init' ) );
