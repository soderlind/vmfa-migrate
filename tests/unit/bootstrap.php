<?php
/**
 * Unit test bootstrap.
 *
 * @package VmfaMigrate
 */

declare(strict_types=1);

// Source files bail out with `defined( 'ABSPATH' ) || exit;`, which would silently kill the test run.
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__, 2 ) . '/' );
}

require_once dirname( __DIR__, 2 ) . '/vendor/autoload.php';

\Brain\Monkey\setUp();
