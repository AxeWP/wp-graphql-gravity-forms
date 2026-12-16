<?php
/**
 * Tests the validateGfForm mutation.
 *
 * @package Tests\WPGraphQL\GF\Integration\Mutation
 */

namespace Tests\WPGraphQL\GF\Integration\Mutation;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Mutation\ValidateForm;
use WPGraphQL\GF\Utils\GFUtils;

/**
 * Tests the `validateGfForm` mutation.
 */
#[CoversClass( GFUtils::class )]
#[CoversClass( ValidateForm::class )]
class ValidateFormTest extends GFGraphQLTestCase {
	private $form_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );

		// Page 1: a required text field. Page 2: a required number field.
		$fields = [
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'TextField' )->values,
					[
						'id'         => 1,
						'pageNumber' => 1,
						'isRequired' => true,
					]
				)
			),
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PageField' )->values,
					[
						'id'               => 2,
						'pageNumber'       => 2,
						'conditionalLogic' => null,
					]
				)
			),
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'NumberField' )->values,
					[
						'id'         => 3,
						'pageNumber' => 2,
						'isRequired' => true,
					]
				)
			),
		];

		$this->form_id = $this->factory->form->create( array_merge( [ 'fields' => $fields ], $this->tester->getFormDefaultArgs() ) );
	}

	/**
	 * Runs the mutation.
	 *
	 * @param array<string,mixed> $input The mutation input.
	 */
	private function validate( array $input ): array {
		$query = '
			mutation Validate( $input: ValidateGfFormInput! ) {
				validateGfForm( input: $input ) {
					errors {
						id
						message
					}
					isSpam
					isValid
					targetPageNumber
				}
			}
		';

		return $this->graphql(
			[
				'query'     => $query,
				'variables' => [ 'input' => $input ],
			]
		);
	}

	/**
	 * Tests validating all the form values.
	 */
	public function testValidateForm(): void {
		$entry_count = \GFAPI::count_entries( $this->form_id );

		// Missing required values.
		$actual = $this->validate(
			[
				'id'          => $this->toRelayId( FormsLoader::$name, (string) $this->form_id ),
				'fieldValues' => [],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertFalse( $actual['data']['validateGfForm']['isValid'] );
		$this->assertNull( $actual['data']['validateGfForm']['isSpam'] );
		$this->assertEquals( [ 1, 3 ], array_column( $actual['data']['validateGfForm']['errors'], 'id' ) );
		$this->assertSame( 2, $actual['data']['validateGfForm']['targetPageNumber'], 'Gravity Forms returns the last page with an error.' );

		// Invalid value.
		$actual = $this->validate(
			[
				'id'          => $this->form_id,
				'fieldValues' => [
					[
						'id'    => 1,
						'value' => 'Text',
					],
					[
						'id'    => 3,
						'value' => 'not a number',
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertFalse( $actual['data']['validateGfForm']['isValid'] );
		$this->assertEquals( [ 3 ], array_column( $actual['data']['validateGfForm']['errors'], 'id' ) );
		$this->assertSame( 2, $actual['data']['validateGfForm']['targetPageNumber'] );

		// Valid values.
		$actual = $this->validate(
			[
				'id'          => $this->form_id,
				'fieldValues' => [
					[
						'id'    => 1,
						'value' => 'Text',
					],
					[
						'id'    => 3,
						'value' => '5',
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertTrue( $actual['data']['validateGfForm']['isValid'] );
		$this->assertFalse( $actual['data']['validateGfForm']['isSpam'] );
		$this->assertNull( $actual['data']['validateGfForm']['errors'] );
		$this->assertNull( $actual['data']['validateGfForm']['targetPageNumber'] );

		$this->assertSame( $entry_count, \GFAPI::count_entries( $this->form_id ), 'Validating should not create an entry.' );
	}

	/**
	 * Tests validating a single page of a multi-page form.
	 */
	public function testValidateFormPage(): void {
		// Only the fields on the source page are validated.
		$actual = $this->validate(
			[
				'id'          => $this->form_id,
				'sourcePage'  => 1,
				'targetPage'  => 2,
				'fieldValues' => [
					[
						'id'    => 1,
						'value' => 'Text',
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertTrue( $actual['data']['validateGfForm']['isValid'] );
		$this->assertNull( $actual['data']['validateGfForm']['isSpam'], 'Spam is only checked for final submissions.' );
		$this->assertSame( 2, $actual['data']['validateGfForm']['targetPageNumber'] );

		$actual = $this->validate(
			[
				'id'          => $this->form_id,
				'sourcePage'  => 1,
				'targetPage'  => 2,
				'fieldValues' => [],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertFalse( $actual['data']['validateGfForm']['isValid'] );
		$this->assertEquals( [ 1 ], array_column( $actual['data']['validateGfForm']['errors'], 'id' ) );
		$this->assertSame( 1, $actual['data']['validateGfForm']['targetPageNumber'] );
	}

	/**
	 * Tests validating an inactive form.
	 */
	public function testValidateInactiveForm(): void {
		\GFFormsModel::update_form_active( $this->form_id, false );

		$actual = $this->validate(
			[
				'id'          => $this->form_id,
				'fieldValues' => [],
			]
		);

		$this->assertArrayHasKey( 'errors', $actual );
	}
}
