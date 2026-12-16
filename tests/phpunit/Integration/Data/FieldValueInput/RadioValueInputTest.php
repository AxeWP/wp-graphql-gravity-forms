<?php
/**
 * Tests the RadioValueInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\FieldValueInput\RadioValueInput;

/**
 * Tests updating Radio field values.
 */
#[CoversClass( RadioValueInput::class )]
class RadioValueInputTest extends GFGraphQLTestCase {
	/**
	 * Tests that updating a required Radio field validates the text of the "other" choice.
	 *
	 * @param string  $value    The updated value.
	 * @param ?string $expected The expected field error, or null if the update is valid.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'otherChoiceProvider' )]
	public function testUpdateOtherChoice( string $value, ?string $expected ): void {
		wp_set_current_user( $this->admin->ID );

		$form_id  = $this->create_form(
			[
				'fields' => [
					[
						'id'                => 1,
						'type'              => 'radio',
						'label'             => 'Radio',
						'isRequired'        => true,
						'enableOtherChoice' => true,
						'choices'           => [
							[
								'text'  => 'One',
								'value' => 'one',
							],
						],
					],
				],
			]
		);
		$entry_id = (int) \GFAPI::add_entry(
			[
				'form_id' => $form_id,
				'1'       => 'one',
			]
		);

		$actual = $this->mutate(
			'mutation( $input: UpdateGfEntryInput! ) { updateGfEntry( input: $input ) { errors { message } } }',
			[
				'id'          => $entry_id,
				'fieldValues' => [
					[
						'id'    => 1,
						'value' => $value,
					],
				],
			]
		);

		$this->assertSame( $expected, $actual['errors'][0]['message'] ?? null );
	}

	/**
	 * Data provider for testUpdateOtherChoice().
	 *
	 * @return array<string,array{0:string,1:?string}>
	 */
	public static function otherChoiceProvider(): array {
		return [
			'choice'             => [ 'one', null ],
			'other choice'       => [ 'Something else', null ],
			'blank other choice' => [ '', 'This field is required.' ],
		];
	}
}
