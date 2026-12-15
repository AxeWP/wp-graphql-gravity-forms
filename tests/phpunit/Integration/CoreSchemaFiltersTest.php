<?php
/**
 * Tests the filters that modify core schema.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\TestCase;
use WPGraphQL\GF\CoreSchemaFilters;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - CoreSchemaFiltersTest
 */
#[CoversClass( CoreSchemaFilters::class )]
class CoreSchemaFiltersTest extends TestCase {
	/**
	 * Tests which content types are allowed for HTTP requests.
	 *
	 * @param bool   $is_valid     Whether WPGraphQL considers the content type valid.
	 * @param string $content_type The content type of the request.
	 * @param bool   $expected     The expected result.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'contentTypeProvider' )]
	public function testHttpContentType( bool $is_valid, string $content_type, bool $expected ): void {
		if ( ! Utils::is_graphql_upload_enabled() ) {
			$this->markTestSkipped( 'WPGraphQL Upload is not active.' );
		}

		$this->assertSame( $expected, apply_filters( 'graphql_is_valid_http_content_type', $is_valid, $content_type ) );
	}

	/**
	 * Data provider for testHttpContentType().
	 *
	 * @return array<string,array{0:bool,1:string,2:bool}>
	 */
	public static function contentTypeProvider(): array {
		return [
			'json'             => [ true, 'application/json', true ],
			'multipart'        => [ false, 'multipart/form-data; boundary=----abc', true ],
			'uppercase'        => [ false, 'Multipart/Form-Data; boundary=----abc', true ],
			'multipart, mixed' => [ false, 'multipart/mixed; boundary=----abc', false ],
			'not a prefix'     => [ false, 'text/plain; multipart/form-data', false ],
			'form'             => [ false, 'application/x-www-form-urlencoded', false ],
			'text'             => [ false, 'text/plain', false ],
		];
	}
}
