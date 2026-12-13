<?php
/**
 * Function mocks for code that requires real HTTP uploads.
 *
 * @package Tests\WPGraphQL\GF\Helper
 */

namespace WPGraphQL\GF\Data;

/**
 * Treats the test files in /tmp as uploaded files, since tests can't upload files via HTTP POST.
 *
 * @param string $filename The file path.
 */
function is_uploaded_file( string $filename ): bool {
	return 0 === strpos( $filename, '/tmp/img' );
}
