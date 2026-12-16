<?php
/**
 * Tests Utils functions.
 *
 * @package Tests\WPGraphQL\GF\Integration\Utils
 */

namespace Tests\WPGraphQL\GF\Integration\Utils;

use GraphQL\Error\UserError;
use GraphQLRelay\Relay;
use PHPUnit\Framework\Attributes\CoversClass;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - UtilsTest
 */
#[CoversClass( Utils::class )]
class UtilsTest extends \Tests\WPGraphQL\GF\TestCase\TestCase {
	/**
	 * Tests Utils::to_snake_case() .
	 */
	public function testToSnakeCase() {
		$expected = 'test_string_case';

		$string        = 'testStringCase';
		$to_snake_case = Utils::to_snake_case( $string );
		$this->assertEquals( $expected, $to_snake_case );

		$string        = 'TestStringCase';
		$to_snake_case = Utils::to_snake_case( $string );
		$this->assertEquals( $expected, $to_snake_case );
	}

	/**
	 * Tests Utils::truncate() .
	 */
	public function testTruncate() {
		$string = 'this is a string';

		$truncated = Utils::truncate( $string, 4 );
		$this->assertEquals( 'this', $truncated );

		$truncate = Utils::truncate( $string, 16 );
		$this->assertEquals( $string, $truncate );
	}

	public function testMaybeDecodeJson() {
		$value = [
			'someKey' => 'someData',
		];

		$actual = Utils::maybe_decode_json( $value );
		$this->assertEquals( $value, $actual, 'Unable to pass array.' );

		$expected = json_encode( $value );
		$actual   = Utils::maybe_decode_json( $expected );
		$this->assertEquals( $value, $actual, 'Unable to convert associative array.' );

		$value    = [ 'someData', 'someOtherData' ];
		$expected = json_encode( $value );
		$actual   = Utils::maybe_decode_json( $expected );
		$this->assertEquals( $value, $actual, 'Unable to convert non-associative array.' );

		$expected = 235;
		$actual   = Utils::maybe_decode_json( $expected );
		$this->assertFalse( $actual, 'Unable to pass bad value' );

		$value  = 'some-string';
		$actual = Utils::maybe_decode_json( $value );
		$this->assertEquals( [ $value ], $actual, 'Unable to convert string to array' );
	}

	/**
	 * Tests that a form ID is read from a database ID or a form global ID, and that other IDs are rejected.
	 *
	 * @param int|string $id       The ID to read.
	 * @param ?int       $expected The database ID, or null if the ID is rejected.
	 * @param ?string    $error    The expected error message.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'formIdProvider' )]
	public function testGetFormIdFromId( $id, ?int $expected, ?string $error = null ): void {
		if ( null !== $error ) {
			$this->expectException( UserError::class );
			$this->expectExceptionMessage( $error );
		}

		$this->assertSame( $expected, Utils::get_form_id_from_id( $id ) );
	}

	/**
	 * Data provider for testGetFormIdFromId().
	 *
	 * @return array<string,array{0:int|string,1:?int,2?:string}>
	 */
	public static function formIdProvider(): array {
		return [
			'database ID'     => [ '5', 5 ],
			'form global ID'  => [ Relay::toGlobalId( 'gf_form', '5' ), 5 ],
			'entry global ID' => [ Relay::toGlobalId( 'gf_entry', '5' ), null, 'The ID passed is not a valid Global ID for this type.' ],
			'not an ID'       => [ 'not-an-id', null, 'The ID passed is not a valid Global ID.' ],
		];
	}

	/**
	 * Tests Utils::get_field_input_type() for saved fields without an input type.
	 *
	 * @param string $type     The field type.
	 * @param string $expected The expected input type.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'fieldInputTypeProvider' )]
	public function testGetFieldInputType( string $type, string $expected ): void {
		$field = \GF_Fields::create(
			[
				'id'   => 1,
				'type' => $type,
			]
		);

		$this->assertSame( $expected, Utils::get_field_input_type( $field ) );
	}

	/**
	 * Data provider for testGetFieldInputType().
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	public static function fieldInputTypeProvider(): array {
		return [
			'option'            => [ 'option', 'select' ],
			'post category'     => [ 'post_category', 'select' ],
			'post custom field' => [ 'post_custom_field', 'text' ],
			'post tags'         => [ 'post_tags', 'text' ],
			'product'           => [ 'product', 'singleproduct' ],
			'quantity'          => [ 'quantity', 'number' ],
			'shipping'          => [ 'shipping', 'singleshipping' ],
			'multiple choice'   => [ 'multi_choice', 'radio' ],
			'text'              => [ 'text', 'text' ],
		];
	}
}
