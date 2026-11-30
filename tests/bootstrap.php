<?php
/**
 * Bootstrap юніт-тестів: автозавантаження та константи WordPress.
 *
 * @package CompNetCore
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

// Файли плагіна починаються з перевірки ABSPATH.
define( 'ABSPATH', __DIR__ . '/' );

require_once dirname( __DIR__ ) . '/tests/Unit/TestCase.php';
