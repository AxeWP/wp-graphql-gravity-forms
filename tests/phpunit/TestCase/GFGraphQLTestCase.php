<?php
/**
 * WPGraphQL test case
 *
 * For testing WPGraphQL responses.
 *
 * @since 0.8.0
 * @package Tests\WPGraphQL\TestCase
 */

namespace Tests\WPGraphQL\GF\TestCase;

use Tests\WPGraphQL\GF\Factory\Factory;
use Tests\WPGraphQL\GF\Helper\GFHelpers\GFHelpers;
use Tests\WPGraphQL\GF\Helper\TestHelper;
use WPGraphQL\GF\Registry\FieldChoiceRegistry;
use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Type\Enum;

/**
 * Class - GraphQLTestCase
 *
 * @property \Tests\WPGraphQL\GF\Factory\Factory $factory
 */
class GFGraphQLTestCase extends TestCase {
	/**
	 * Helper for generating the expected field properties.
	 *
	 * @var \Tests\WPGraphQL\GF\Helper\TestHelper
	 */
	protected $tester;

	/**
	 * Holds the User ID of a user whith the "admin" role. For use through the tests for the purpose of testing user access levels.
	 *
	 * @var \WP_User
	 */
	protected $admin;

	/**
	 * Holds a helper class to easily get default properties.
	 *
	 * @var \Tests\WPGraphQL\GF\Helper\GFHelpers\PropertyHelper
	 */
	protected $property_helper;

	/**
	 * {@inheritDoc}
	 *
	 * Adds the Gravity Forms factories.
	 *
	 * @return \Tests\WPGraphQL\GF\Factory\Factory
	 */
	protected static function factory() {
		static $factory = null;

		if ( null === $factory ) {
			$factory = new Factory();
		}

		return $factory;
	}

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$this->tester = new TestHelper();

		// Clean up any leftover GF data from previous test runs.
		$this->cleanup_gf_data();

		$this->admin = $this->factory()->user->create_and_get( [ 'role' => 'administrator' ] );
		$this->admin->add_cap( 'gravityforms_view_entries' );
		$this->admin->add_cap( 'gravityforms_delete_entries' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function tearDown(): void {
		wp_delete_user( $this->admin->ID );
		global $_gf_uploaded_files;
		$_gf_uploaded_files = [];
		$_FILES             = [];
		$_POST              = [];

		if ( class_exists( 'GFFormsModel' ) ) {
			\GFFormsModel::$uploaded_files = [];
		}

		// Reset the parsed form state, so state validation isn't skipped or reused by later tests.
		\WPGraphQL\GF\Utils\GFUtils::flush_form_state();

		parent::tearDown();
	}

	/**
	 * {@inheritDoc}
	 *
	 * Also resets the choice and input types, which are only registered once.
	 */
	public function clearSchema(): void {
		parent::clearSchema();

		FieldChoiceRegistry::$registered_types = [];
		FieldInputRegistry::$registered_types  = [];
	}

	/**
	 * Clean up all Gravity Forms data from previous test runs.
	 *
	 * This ensures test isolation by removing any leftover entries and forms
	 * that may have persisted from interrupted or failed tests.
	 */
	protected function cleanup_gf_data(): void {
		// Delete all entries.
		$entries = \GFAPI::get_entries( 0 );
		if ( ! empty( $entries ) && ! is_wp_error( $entries ) ) {
			$entry_ids = wp_list_pluck( $entries, 'id' );
			foreach ( $entry_ids as $entry_id ) {
				\GFAPI::delete_entry( $entry_id );
			}
		}

		// Delete all forms.
		$forms = \GFAPI::get_forms();
		if ( ! empty( $forms ) && ! is_wp_error( $forms ) ) {
			$form_ids = wp_list_pluck( $forms, 'id' );
			\GFAPI::delete_forms( $form_ids );
		}
	}

	public function get_expected_conditional_logic_fields( $conditional_logic ) {
		if ( empty( $conditional_logic ) ) {
			return $this->expectedField( 'conditionalLogic', self::IS_NULL );
		}

		return $this->expectedObject(
			'conditionalLogic',
			[
				$this->expectedField( 'actionType', ! empty( $conditional_logic['actionType'] ) ? GFHelpers::get_enum_for_value( Enum\ConditionalLogicActionTypeEnum::get_type_name(), $conditional_logic['actionType'] ) : self::IS_NULL ),
				$this->expectedField(
					'logicType',
					! empty( $conditional_logic['actionType'] ) ? GFHelpers::get_enum_for_value( Enum\ConditionalLogicLogicTypeEnum::get_type_name(), $conditional_logic['logicType'] ) : self::IS_NULL
				),
				$this->expectedNode(
					'rules',
					[
						$this->expectedField( 'fieldId', ! empty( $conditional_logic['rules'][0]['fieldId'] ) ? (float) $conditional_logic['rules'][0]['fieldId'] : self::IS_NULL ),
						$this->expectedField( 'operator', ! empty( $conditional_logic['rules'][0]['operator'] ) ? GFHelpers::get_enum_for_value( Enum\FormRuleOperatorEnum::get_type_name(), $conditional_logic['rules'][0]['operator'] ) : self::IS_NULL ),
						$this->expectedField( 'value', ! empty( $conditional_logic['rules'][0]['value'] ) ? $conditional_logic['rules'][0]['value'] : self::IS_NULL ),
					],
					0
				),
			]
		);
	}

	/**
	 * Creates a form with the Gravity Forms API. It has a single text field unless `$args` sets the fields.
	 *
	 * @param array<string,mixed> $args The form args.
	 */
	protected function create_form( array $args = [] ): int {
		return (int) \GFAPI::add_form(
			array_merge(
				[
					'title'  => 'Test form',
					'fields' => [
						[
							'id'    => 1,
							'type'  => 'text',
							'label' => 'Text',
						],
					],
				],
				$args
			)
		);
	}

	/**
	 * Queries fields of a form with `gfForm`, and asserts the query has no errors.
	 *
	 * @param int    $form_id The form ID.
	 * @param string $fields  The `GfForm` fields to query.
	 *
	 * @return array<string,mixed>
	 */
	protected function query_form( int $form_id, string $fields ): array {
		$actual = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { ' . $fields . ' } }',
				'variables' => [ 'id' => $form_id ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );

		return $actual['data']['gfForm'];
	}

	/**
	 * Creates a form from property helpers. Fields get IDs in order, starting at 1.
	 *
	 * @param array{0:string,1:array<string,mixed>} ...$fields The property helper name and the field properties to override.
	 */
	protected function create_form_with_fields( array ...$fields ): int {
		$form_fields = [];

		foreach ( $fields as $index => [ $helper, $args ] ) {
			$form_fields[] = $this->factory->field->create( array_merge( $this->tester->getPropertyHelper( $helper )->values, [ 'id' => $index + 1 ], $args ) );
		}

		return $this->factory->form->create( array_merge( [ 'fields' => $form_fields ], $this->tester->getFormDefaultArgs() ) );
	}

	/**
	 * Creates a form with a weighted radio quiz field, and an entry that chose its first (correct) choice.
	 *
	 * @return array{0:int,1:int} The form ID and the entry ID.
	 */
	protected function create_quiz_form_with_entry(): array {
		$field = $this->factory->field->create(
			array_merge(
				$this->tester->getPropertyHelper( 'QuizField' )->values,
				[
					'id'                        => 1,
					'inputType'                 => 'radio',
					'gquizFieldType'            => 'radio',
					'gquizWeightedScoreEnabled' => true,
				]
			)
		);

		$form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => [ $field ] ],
				$this->tester->getFormDefaultArgs()
			)
		);

		$entry_id = $this->factory->entry->create(
			[
				'form_id'    => $form_id,
				'created_by' => $this->admin->ID,
				'1'          => $field['choices'][0]['value'],
			]
		);

		return [ $form_id, $entry_id ];
	}

	/**
	 * Runs a mutation, asserts it has no GraphQL errors, and returns its payload.
	 *
	 * @param string              $query The mutation.
	 * @param array<string,mixed> $input The mutation input.
	 *
	 * @return array<string,mixed>
	 */
	protected function mutate( string $query, array $input ): array {
		$actual = $this->graphql(
			[
				'query'     => $query,
				'variables' => [ 'input' => $input ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );

		return reset( $actual['data'] );
	}

	/**
	 * Submits a form with `submitGfForm`, and returns the entry ID and the field errors.
	 *
	 * @param int                   $form_id      The form ID.
	 * @param array<string,mixed>[] $field_values The field values.
	 *
	 * @return array{entry:?array{databaseId:int},errors:?array<array{id:float,message:string}>}
	 */
	protected function submit_form( int $form_id, array $field_values ): array {
		return $this->mutate(
			'mutation( $input: SubmitGfFormInput! ) {
				submitGfForm( input: $input ) {
					entry { ... on GfSubmittedEntry { databaseId } }
					errors { id message }
				}
			}',
			[
				'id'          => $form_id,
				'fieldValues' => $field_values,
			]
		);
	}
}
