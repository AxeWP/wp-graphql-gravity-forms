<?php
/**
 * Test GraphQL Form Queries.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPObject\Form
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPObject\Form;

use GraphQLRelay\Relay;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\GFHelpers\GFHelpers;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Extensions\GFQuiz\Type\Enum\QuizFieldGradingTypeEnum;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\Form\FormQuiz;
use WPGraphQL\GF\Model\Form as FormModel;
use WPGraphQL\GF\Type\Enum;
use WPGraphQL\GF\Type\Enum\AmPmEnum;
use WPGraphQL\GF\Type\Enum\ConditionalLogicActionTypeEnum;
use WPGraphQL\GF\Type\Enum\ConditionalLogicLogicTypeEnum;
use WPGraphQL\GF\Type\Enum\FormButtonTypeEnum;
use WPGraphQL\GF\Type\Enum\FormColumnLayoutEnum;
use WPGraphQL\GF\Type\Enum\FormConfirmationTypeEnum;
use WPGraphQL\GF\Type\Enum\FormDescriptionPlacementEnum;
use WPGraphQL\GF\Type\Enum\FormFieldRequiredIndicatorEnum;
use WPGraphQL\GF\Type\Enum\FormHoneypotActionEnum;
use WPGraphQL\GF\Type\Enum\FormIdTypeEnum;
use WPGraphQL\GF\Type\Enum\FormLabelPlacementEnum;
use WPGraphQL\GF\Type\Enum\FormLimitEntriesPeriodEnum;
use WPGraphQL\GF\Type\Enum\FormNotificationToTypeEnum;
use WPGraphQL\GF\Type\Enum\FormPageProgressStyleEnum;
use WPGraphQL\GF\Type\Enum\FormPageProgressTypeEnum;
use WPGraphQL\GF\Type\Enum\FormRetentionPolicyEnum;
use WPGraphQL\GF\Type\Enum\FormRuleOperatorEnum;
use WPGraphQL\GF\Type\Enum\FormSubLabelPlacementEnum;
use WPGraphQL\GF\Type\Enum\FormSubmitButtonLocationEnum;
use WPGraphQL\GF\Type\Enum\FormSubmitButtonWidthEnum;
use WPGraphQL\GF\Type\Enum\FormSubmitSpeedCheckModeEnum;
use WPGraphQL\GF\Type\Enum\FormUrlDetectionActionEnum;
use WPGraphQL\GF\Type\Enum\FormValidationPlacementEnum;
use WPGraphQL\GF\Type\Enum\PostFormatTypeEnum;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithSubLabelPlacement;
use WPGraphQL\GF\Type\WPInterface\FieldWithPersonalData;
use WPGraphQL\GF\Type\WPInterface\FormField;
use WPGraphQL\GF\Type\WPObject\ConditionalLogic\ConditionalLogicRule;
use WPGraphQL\GF\Type\WPObject\Form\Form;
use WPGraphQL\GF\Type\WPObject\Form\FormConfirmation;
use WPGraphQL\GF\Type\WPObject\Form\FormNotification;
use WPGraphQL\GF\Type\WPObject\Form\FormNotificationRouting;
use WPGraphQL\GF\Type\WPObject\Form\FormPagination;
use WPGraphQL\GF\Type\WPObject\Form\FormPostCreation;
use WPGraphQL\GF\Type\WPObject\Form\FormSaveAndContinue;
use WPGraphQL\GF\Type\WPObject\Form\FormSpamDetection;

/**
 * Class - FormTest
 */
#[CoversClass( AmPmEnum::class )]
#[CoversClass( ConditionalLogicActionTypeEnum::class )]
#[CoversClass( ConditionalLogicLogicTypeEnum::class )]
#[CoversClass( ConditionalLogicRule::class )]
#[CoversClass( Factory::class )]
#[CoversClass( FieldWithPersonalData::class )]
#[CoversClass( FieldWithSubLabelPlacement::class )]
#[CoversClass( Form::class )]
#[CoversClass( FormButtonTypeEnum::class )]
#[CoversClass( FormColumnLayoutEnum::class )]
#[CoversClass( FormConfirmation::class )]
#[CoversClass( FormConfirmationTypeEnum::class )]
#[CoversClass( FormDescriptionPlacementEnum::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldRequiredIndicatorEnum::class )]
#[CoversClass( FormHoneypotActionEnum::class )]
#[CoversClass( FormIdTypeEnum::class )]
#[CoversClass( FormLabelPlacementEnum::class )]
#[CoversClass( FormLimitEntriesPeriodEnum::class )]
#[CoversClass( FormModel::class )]
#[CoversClass( FormNotification::class )]
#[CoversClass( FormNotificationRouting::class )]
#[CoversClass( FormNotificationToTypeEnum::class )]
#[CoversClass( FormPageProgressStyleEnum::class )]
#[CoversClass( FormPageProgressTypeEnum::class )]
#[CoversClass( FormPagination::class )]
#[CoversClass( FormPostCreation::class )]
#[CoversClass( FormQuiz::class )]
#[CoversClass( FormRetentionPolicyEnum::class )]
#[CoversClass( FormRuleOperatorEnum::class )]
#[CoversClass( FormSaveAndContinue::class )]
#[CoversClass( FormsLoader::class )]
#[CoversClass( FormSpamDetection::class )]
#[CoversClass( FormSubLabelPlacementEnum::class )]
#[CoversClass( FormSubmitButtonLocationEnum::class )]
#[CoversClass( FormSubmitButtonWidthEnum::class )]
#[CoversClass( FormSubmitSpeedCheckModeEnum::class )]
#[CoversClass( FormUrlDetectionActionEnum::class )]
#[CoversClass( FormValidationPlacementEnum::class )]
#[CoversClass( PostFormatTypeEnum::class )]
#[CoversClass( QuizFieldGradingTypeEnum::class )]
class FormTest extends GFGraphQLTestCase {
	private $fields = [];
	private $form_id;
	private $text_field_helper;
	private $text_area_field_helper;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		// Text field.
		$this->text_field_helper = $this->tester->getPropertyHelper( 'TextField' );
		$this->fields[]          = $this->factory->field->create( $this->text_field_helper->values );
		// TextAreaField.
		$this->text_area_field_helper = $this->tester->getPropertyHelper( 'TextAreaField', [ 'id' => 2 ] );
		$this->fields[]               = $this->factory->field->create( $this->text_area_field_helper->values );
		// Form.
		$this->form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => $this->fields ],
				$this->tester->getFormDefaultArgs()
			)
		);
		// Form notifications require a capability.
		wp_set_current_user( $this->admin->ID );
	}

	/**
	 * Data provider for testHiddenFormPermissions.
	 *
	 * @return array<string,array{string,int,string,string[],string}>
	 */
	public static function hiddenFormProvider(): array {
		return [
			'trashed'  => [ 'is_trash', 1, 'TRASHED', [ 'gravityforms_delete_forms', 'gform_full_access' ], 'gravityforms_edit_forms' ],
			'inactive' => [ 'is_active', 0, 'INACTIVE', [ 'gravityforms_edit_forms', 'gravityforms_view_entries', 'gform_full_access' ], 'gravityforms_delete_forms' ],
		];
	}

	/**
	 * Tests that trashed and inactive forms, and their entries, can only be viewed by users with the right capability.
	 *
	 * @param string   $property     The form property that hides the form.
	 * @param int      $value        The value of the property.
	 * @param string   $status       The `FormStatusEnum` value of the hidden form.
	 * @param string[] $allowed_caps The capabilities that can view the form.
	 * @param string   $denied_cap   A form capability that can't view the form.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'hiddenFormProvider' )]
	public function testHiddenFormPermissions( string $property, int $value, string $status, array $allowed_caps, string $denied_cap ): void {
		$owner        = $this->factory()->user->create_and_get( [ 'role' => 'subscriber' ] );
		$entry_id     = $this->factory->entry->create(
			[
				'form_id'    => $this->form_id,
				'created_by' => $owner->ID,
			]
		);
		$resume_token = $this->factory->draft_entry->create(
			[
				'form_id'    => $this->form_id,
				'created_by' => $owner->ID,
			]
		);
		$query        = '
			query( $id: ID!, $status: FormStatusEnum!, $entryId: ID!, $resumeToken: ID! ) {
				gfForm( id: $id, idType: DATABASE_ID ) { databaseId }
				gfForms( where: { status: $status } ) { nodes { databaseId } }
				gfEntry( id: $entryId, idType: DATABASE_ID ) { id }
				gfDraftEntry( id: $resumeToken, idType: RESUME_TOKEN ) { id }
			}
		';
		$variables    = [
			'id'          => $this->form_id,
			'status'      => $status,
			'entryId'     => $entry_id,
			'resumeToken' => $resume_token,
		];

		\GFAPI::update_form_property( $this->form_id, $property, $value );

		$hidden = [
			'gfForm'       => null,
			'gfForms'      => [ 'nodes' => [] ],
			'gfEntry'      => null,
			'gfDraftEntry' => null,
		];

		wp_set_current_user( 0 );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $hidden, $actual['data'] );

		// The owner can't view the form or their entries without the capability.
		$owner  = wp_set_current_user( $owner->ID );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $hidden, $actual['data'] );

		// Not even with another form capability.
		$owner->add_cap( $denied_cap );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $hidden, $actual['data'] );

		$owner->remove_cap( $denied_cap );

		foreach ( $allowed_caps as $cap ) {
			$owner->add_cap( $cap );
			$actual = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertArrayNotHasKey( 'errors', $actual, $cap );
			$this->assertSame( $this->form_id, $actual['data']['gfForm']['databaseId'], $cap );
			$this->assertSame( [ [ 'databaseId' => $this->form_id ] ], $actual['data']['gfForms']['nodes'], $cap );
			$this->assertNotNull( $actual['data']['gfEntry'], $cap );
			$this->assertNotNull( $actual['data']['gfDraftEntry'], $cap );

			$owner->remove_cap( $cap );
		}
	}

	/**
	 * Tests that guests can query a form, but not its notifications.
	 */
	public function testFormNotificationsPermissions(): void {
		$query     = 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { databaseId confirmations { id } notifications { to } } }';
		$variables = [ 'id' => $this->form_id ];

		wp_set_current_user( 0 );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $this->form_id, $actual['data']['gfForm']['databaseId'] );
		$this->assertNotEmpty( $actual['data']['gfForm']['confirmations'] );
		$this->assertNull( $actual['data']['gfForm']['notifications'] );

		wp_set_current_user( $this->admin->ID );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertNotEmpty( $actual['data']['gfForm']['notifications'] );
	}

	/**
	 * Tests `gfForm`.
	 */
	public function testFormQuery(): void {
		$global_id        = Relay::toGlobalId( FormsLoader::$name, $this->form_id );
		$form             = \GFAPI::get_form( $this->form_id );
		$confirmation_key = key( $form['confirmations'] );

		$query = $this->get_form_query();

		// Test with bad ID.
		$variables = [
			'id'     => 99999999,
			'idType' => 'DATABASE_ID',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNull( $actual['data']['gfForm'] );

		// Test with Database ID.
		$variables['id'] = $this->form_id;
		$expected        = $this->expected_field_response( $form, $confirmation_key );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertQuerySuccessful( $actual, $expected );

				// Test with bad global ID.
		$variables = [
			'id'     => 'not-a-real-id',
			'idType' => 'ID',
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertArrayHasKey( 'errors', $actual );

		// Test with Global Id.
		$variables['id'] = $global_id;
		$actual          = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertQuerySuccessful( $actual, $expected );
	}

	/**
	 * Tests the pagination settings of a multi-page form.
	 *
	 * @param array<string,mixed> $pagination The pagination settings, as saved by the form editor.
	 * @param array<string,mixed> $expected   The expected GraphQL response.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'paginationProvider' )]
	public function testFormPagination( array $pagination, array $expected ): void {
		$page_field = $this->factory->field->create( $this->tester->getPropertyHelper( 'PageField', [ 'id' => 3 ] )->values );

		$this->update_form(
			[
				'fields'     => [ $this->fields[0], $page_field, $this->fields[1] ],
				'pagination' => $pagination,
			]
		);

		$query = '
			query ( $id: ID! ) {
				gfForm( id: $id, idType: DATABASE_ID ) {
					pagination {
						type
						style
						backgroundColor
						color
						hasProgressbarOnConfirmation
						progressbarCompletionText
						pageNames
					}
				}
			}
		';

		$variables = [ 'id' => $this->form_id ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $expected, $actual['data']['gfForm']['pagination'] );
	}

	/**
	 * Data provider for testFormPagination().
	 *
	 * @return array<string,array{array<string,mixed>,array<string,mixed>}>
	 */
	public static function paginationProvider(): array {
		$pages = [ 'Contact', 'Details' ];

		// The editor only saves the style and progress bar settings for the percentage type.
		$without_progress_bar = [
			'backgroundColor'                     => null,
			'color'                               => null,
			'display_progressbar_on_confirmation' => null,
			'progressbar_completion_text'         => null,
			'pages'                               => $pages,
		];

		$expected_without_progress_bar = [
			'style'                        => null,
			'backgroundColor'              => null,
			'color'                        => null,
			'hasProgressbarOnConfirmation' => false,
			'progressbarCompletionText'    => null,
			'pageNames'                    => $pages,
		];

		$cases = [
			'no progress indicator' => [
				[ 'type' => 'none' ] + $without_progress_bar,
				[ 'type' => 'NONE' ] + $expected_without_progress_bar,
			],
			'steps'                 => [
				[ 'type' => 'steps' ] + $without_progress_bar,
				[ 'type' => 'STEPS' ] + $expected_without_progress_bar,
			],
		];

		$styles = [
			'blue'    => 'BLUE',
			'gray'    => 'GRAY',
			'green'   => 'GREEN',
			'orange'  => 'ORANGE',
			'red'     => 'RED',
			'spring'  => 'SPRING',
			'blues'   => 'BLUES',
			'rainbow' => 'RAINBOW',
			'custom'  => 'CUSTOM',
		];

		foreach ( $styles as $style => $expected_style ) {
			// Colors are only saved for the custom style.
			$background_color = 'custom' === $style ? '#c6df9c' : null;
			$color            = 'custom' === $style ? '#197b30' : null;

			$cases[ "{$style} progress bar" ] = [
				[
					'type'                                => 'percentage',
					'style'                               => $style,
					'backgroundColor'                     => $background_color,
					'color'                               => $color,
					'display_progressbar_on_confirmation' => true,
					'progressbar_completion_text'         => 'Completed!',
					'pages'                               => $pages,
				],
				[
					'type'                         => 'PERCENTAGE',
					'style'                        => $expected_style,
					'backgroundColor'              => $background_color,
					'color'                        => $color,
					'hasProgressbarOnConfirmation' => true,
					'progressbarCompletionText'    => 'Completed!',
					'pageNames'                    => $pages,
				],
			];
		}

		return $cases;
	}

	/**
	 * Tests that a rule resolves the same everywhere a form uses conditional logic.
	 *
	 * @param string  $action_type       The stored action type.
	 * @param string  $logic_type        The stored logic type.
	 * @param string  $operator          The stored operator.
	 * @param ?string $expected_operator The expected GraphQL operator, or null when the enum doesn't support it.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'conditionalLogicProvider' )]
	public function testFormConditionalLogic( string $action_type, string $logic_type, string $operator, ?string $expected_operator ): void {
		$rule  = [
			'fieldId'  => 1,
			'operator' => $operator,
			'value'    => '5',
		];
		$logic = [
			'actionType' => $action_type,
			'logicType'  => $logic_type,
			'rules'      => [ $rule ],
		];

		$form = \GFAPI::get_form( $this->form_id );

		$form['fields'][1]->conditionalLogic                        = $logic;
		$form['button']['conditionalLogic']                         = $logic;
		$form['confirmations']['5cfec9464e7d7']['conditionalLogic'] = $logic;
		$form['notifications']['5cfec9464e529']['conditionalLogic'] = $logic;
		$form['notifications']['5cfec9464e529']['toType']           = 'routing';
		$form['notifications']['5cfec9464e529']['routing']          = [ $rule + [ 'email' => 'sales@example.com' ] ];

		$this->update_form( $form );

		$query = '
			query ( $id: ID! ) {
				gfForm( id: $id, idType: DATABASE_ID ) {
					confirmations {
						conditionalLogic { ...Logic }
					}
					formFields {
						nodes {
							... on GfFieldWithConditionalLogicSetting {
								conditionalLogic { ...Logic }
							}
						}
					}
					notifications {
						conditionalLogic { ...Logic }
						routing {
							fieldId
							operator
							value
							email
						}
						toType
					}
					submitButton {
						conditionalLogic { ...Logic }
					}
				}
			}

			fragment Logic on ConditionalLogic {
				actionType
				logicType
				rules {
					fieldId
					operator
					value
				}
			}
		';

		$variables = [ 'id' => $this->form_id ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$expected = [
			'actionType' => strtoupper( $action_type ),
			'logicType'  => strtoupper( $logic_type ),
			'rules'      => [
				[
					'fieldId'  => 1.0,
					'operator' => $expected_operator,
					'value'    => '5',
				],
			],
		];

		$actual_form = $actual['data']['gfForm'];

		$this->assertNull( $actual_form['formFields']['nodes'][0]['conditionalLogic'] );
		$this->assertSame( $expected, $actual_form['formFields']['nodes'][1]['conditionalLogic'] );
		$this->assertSame( $expected, $actual_form['submitButton']['conditionalLogic'] );
		$this->assertSame( $expected, $actual_form['confirmations'][0]['conditionalLogic'] );
		$this->assertSame( $expected, $actual_form['notifications'][0]['conditionalLogic'] );
		$this->assertSame( 'ROUTING', $actual_form['notifications'][0]['toType'] );
		$this->assertSame(
			[
				[
					'fieldId'  => 1,
					'operator' => $expected_operator,
					'value'    => '5',
					'email'    => 'sales@example.com',
				],
			],
			$actual_form['notifications'][0]['routing']
		);

		// Unsupported operators should explain how to add them.
		$debug_messages = wp_json_encode( array_column( $actual['extensions']['debug'] ?? [], 'message' ) );

		if ( null === $expected_operator ) {
			$this->assertStringContainsString( 'graphql_FormRuleOperatorEnum_values', $debug_messages );
		} else {
			$this->assertStringNotContainsString( 'graphql_FormRuleOperatorEnum_values', $debug_messages );
		}
	}

	/**
	 * Data provider for testFormConditionalLogic().
	 *
	 * @return array<string,array{string,string,string,?string}>
	 */
	public static function conditionalLogicProvider(): array {
		return [
			'show if all: is'                 => [ 'show', 'all', 'is', 'IS' ],
			'show if any: is not'             => [ 'show', 'any', 'isnot', 'IS_NOT' ],
			'hide if all: contains'           => [ 'hide', 'all', 'contains', 'CONTAINS' ],
			'hide if any: starts with'        => [ 'hide', 'any', 'starts_with', 'STARTS_WITH' ],
			'show if all: ends with'          => [ 'show', 'all', 'ends_with', 'ENDS_WITH' ],
			'show if any: greater than'       => [ 'show', 'any', '>', 'GREATER_THAN' ],
			'hide if all: less than'          => [ 'hide', 'all', '<', 'LESS_THAN' ],
			'hide if any: greater than alias' => [ 'hide', 'any', 'greater_than', 'GREATER_THAN' ],
			'show if all: less than alias'    => [ 'show', 'all', 'less_than', 'LESS_THAN' ],
			'show if any: unsupported'        => [ 'show', 'any', '>=', null ],
		];
	}

	/**
	 * Tests a confirmation whose conditional logic checks both entry meta and a field input.
	 */
	public function testConfirmationConditionalLogicWithEntryMeta(): void {
		$form = \GFAPI::get_form( $this->form_id );

		$form['fields'] = [ $this->factory->field->create( $this->tester->getPropertyHelper( 'NameField', [ 'id' => 1 ] )->values ) ];

		$form['confirmations']['5cfec9464e7d7']['conditionalLogic'] = [
			'actionType' => 'show',
			'logicType'  => 'all',
			'rules'      => [
				[
					'fieldId'  => 'gquiz_score',
					'operator' => '>',
					'value'    => '5',
				],
				[
					'fieldId'  => '1.3',
					'operator' => 'is',
					'value'    => 'Jane',
				],
			],
		];

		$this->update_form( $form );

		$query = '
			query ( $id: ID! ) {
				gfForm( id: $id, idType: DATABASE_ID ) {
					confirmations {
						conditionalLogic {
							rules {
								fieldId
								entryMetaKey
								operator
								value
							}
						}
					}
				}
			}
		';

		$variables = [ 'id' => $this->form_id ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame(
			[
				[
					'fieldId'      => null,
					'entryMetaKey' => 'gquiz_score',
					'operator'     => 'GREATER_THAN',
					'value'        => '5',
				],
				[
					'fieldId'      => 1.3,
					'entryMetaKey' => null,
					'operator'     => 'IS',
					'value'        => 'Jane',
				],
			],
			$actual['data']['gfForm']['confirmations'][0]['conditionalLogic']['rules']
		);
	}

	/**
	 * Tests the form's sub-label placement alongside fields that inherit or override it.
	 *
	 * @param string $form_placement The stored form placement.
	 * @param string $expected       The expected GraphQL form placement.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'subLabelPlacementProvider' )]
	public function testFormSubLabelPlacement( string $form_placement, string $expected ): void {
		// The editor saves an empty string when a field uses the form's setting.
		$placements = [
			1 => [ 'NameField', '', 'INHERIT' ],
			2 => [ 'NameField', 'above', 'ABOVE' ],
			3 => [ 'AddressField', 'below', 'BELOW' ],
			4 => [ 'AddressField', 'hidden_label', 'HIDDEN' ],
		];

		$fields = [];
		foreach ( $placements as $id => [ $type, $placement ] ) {
			$field                    = $this->factory->field->create( $this->tester->getPropertyHelper( $type, [ 'id' => $id ] )->values );
			$field->subLabelPlacement = $placement;
			$fields[]                 = $field;
		}

		$this->update_form(
			[
				'fields'            => $fields,
				'subLabelPlacement' => $form_placement,
			]
		);

		$query = '
			query ( $id: ID! ) {
				gfForm( id: $id, idType: DATABASE_ID ) {
					subLabelPlacement
					formFields {
						nodes {
							databaseId
							... on GfFieldWithSubLabelPlacementSetting {
								subLabelPlacement
							}
						}
					}
				}
			}
		';

		$variables = [ 'id' => $this->form_id ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $expected, $actual['data']['gfForm']['subLabelPlacement'] );
		$this->assertSame(
			array_map( static fn ( array $placement ): string => $placement[2], $placements ),
			array_column( $actual['data']['gfForm']['formFields']['nodes'], 'subLabelPlacement', 'databaseId' )
		);
	}

	/**
	 * Data provider for testFormSubLabelPlacement().
	 *
	 * @return array<string,array{string,string}>
	 */
	public static function subLabelPlacementProvider(): array {
		return [
			'above inputs' => [ 'above', 'ABOVE' ],
			'below inputs' => [ 'below', 'BELOW' ],
		];
	}

	/**
	 * Updates the test form with the given settings.
	 *
	 * @param array<string,mixed> $settings The form settings to replace.
	 */
	private function update_form( array $settings ): void {
		$updated = \GFAPI::update_form( array_merge( \GFAPI::get_form( $this->form_id ), $settings ) );

		$this->assertTrue( $updated );
	}

	/**
	 * Returns the full form query for reuse.
	 */
	private function get_form_query(): string {
		return '
			query getForm( $id: ID!, $idType: FormIdTypeEnum ) {
				gfForm( id: $id, idType: $idType ) {
					confirmations {
						id
						isActive
						isDefault
						message
						name
						pageId
						queryString
						type
						url
						conditionalLogic {
							actionType
							logicType
							rules {
								fieldId
								operator
								value
							}
						}
					}
					cssClass
					customRequiredIndicator
					databaseId
					dateCreated
					dateCreatedGmt
					description
					descriptionPlacement
					entryLimits {
						hasLimit
						limitReachedMessage
						limitationPeriod
						maxEntries
					}
					firstPageCssClass
					formFields {
						nodes {
							type
						}
					}
					hasConditionalLogicAnimation
					hasHoneypot
					hasValidationSummary
					id
					isActive
					isTrash
					labelPlacement
					login {
						isLoginRequired
						loginRequiredMessage
					}
					markupVersion
					nextFieldId
					notifications {
						bcc
						conditionalLogic {
							actionType
							logicType
							rules {
								fieldId
								operator
								value
							}
						}
						event
						from
						fromName
						id
						isActive
						isAutoformatted
						message
						name
						replyTo
						routing {
							email
							fieldId
							operator
							value
						}
						service
						shouldSendAttachments
						subject
						to
						toType
					}
					pagination {
						backgroundColor
						color
						hasProgressbarOnConfirmation
						lastPageButton {
							imageUrl
							text
							type
						}
						pageNames
						progressbarCompletionText
						style
						type
					}
					personalData {
						daysToRetain
						retentionPolicy
						shouldSaveIP
						dataPolicies {
							canExportAndErase
							identificationFieldDatabaseId
							entryData {
								key
								shouldErase
								shouldExport
							}
						}
					}
					postCreation {
						authorDatabaseId
						authorId
						categoryDatabaseId
						contentTemplate
						format
						hasContentTemplate
						hasTitleTemplate
						titleTemplate
						status
						shouldUseCurrentUserAsAuthor
					}
					' . $this->get_quiz_query_fragment() . '
					requiredIndicator
					saveAndContinue {
						buttonText
						hasSaveAndContinue
					}
					scheduling {
						closedMessage
						endDetails {
							amPm
							date
							dateGmt
							hour
							minute
						}
						hasSchedule
						pendingMessage
						startDetails {
							amPm
							date
							dateGmt
							hour
							minute
						}
					}
					subLabelPlacement
					submitButton {
						conditionalLogic {
							actionType
							logicType
							rules {
								fieldId
								operator
								value
							}
						}
						imageUrl
						layoutGridColumnSpan
						location
						text
						type
						width
					}
					title
					version
				}
			}
		';
	}

	/**
	 * {@inheritDoc}
	 */
	public function expected_field_response( array $form, string $confirmation_key ): array {
		return [
			$this->expectedObject(
				'gfForm',
				[
					$this->expectedObject(
						'submitButton',
						[
							$this->get_expected_conditional_logic_fields( $form['button']['conditionalLogic'] ?? [] ),
							$this->expectedField( 'imageUrl', $form['button']['imageUrl'] ),
							$this->expectedField( 'layoutGridColumnSpan', (int) $form['button']['layoutGridColumnSpan'] ),
							$this->expectedField( 'location', 'BOTTOM' ),
							$this->expectedField( 'text', $form['button']['text'] ),
							$this->expectedField( 'type', 'TEXT' ),
							$this->expectedField( 'width', 'FULL' ),
						]
					),
					$this->expectedNode(
						'confirmations',
						[
							$this->expectedField( 'id', $form['confirmations'][ $confirmation_key ]['id'] ),
							$this->expectedField( 'isActive', true ),
							$this->expectedField( 'isDefault', $form['confirmations'][ $confirmation_key ]['isDefault'] ),
							$this->expectedField( 'message', $form['confirmations'][ $confirmation_key ]['message'] ),
							$this->expectedField( 'name', $form['confirmations'][ $confirmation_key ]['name'] ),
							$this->expectedField( 'pageId', $form['confirmations'][ $confirmation_key ]['pageId'] ?? self::IS_NULL ),
							$this->expectedField( 'queryString', $form['confirmations'][ $confirmation_key ]['queryString'] ),
							$this->expectedField( 'type', 'MESSAGE' ),
							$this->expectedField( 'url', $form['confirmations'][ $confirmation_key ]['url'] ),
							$this->get_expected_conditional_logic_fields( $form['confirmations'][ $confirmation_key ]['conditionalLogic'] ?? [] ),
						],
						0
					),
					$this->expectedField( 'cssClass', $form['cssClass'] ),
					$this->expectedField( 'customRequiredIndicator', $form['customRequiredIndicator'] ),
					$this->expectedField( 'databaseId', $form['id'] ),
					$this->expectedField( 'dateCreated', get_date_from_gmt( $form['date_created'] ) ),
					$this->expectedField( 'dateCreatedGmt', $form['date_created'] ),
					$this->expectedField( 'description', $form['description'] ),
					$this->expectedField( 'descriptionPlacement', 'BELOW' ),
					$this->expectedObject(
						'entryLimits',
						[
							$this->expectedField( 'hasLimit', ! empty( $form['limitEntries'] ) ),
							$this->expectedField( 'limitReachedMessage', $form['limitEntriesMessage'] ),
							$this->expectedField( 'limitationPeriod', 'YEAR' ),
							$this->expectedField( 'maxEntries', $form['limitEntriesCount'] ),
						]
					),
					$this->expectedField( 'firstPageCssClass', $form['firstPageCssClass'] ),
					$this->expectedObject(
						'formFields',
						[
							$this->expectedNode(
								'nodes',
								[
									$this->expectedField( 'type', GFHelpers::get_enum_for_value( Enum\FormFieldTypeEnum::get_type_name(), $form['fields'][0]['type'] ) ),
								],
								0
							),
							$this->expectedNode(
								'nodes',
								[
									$this->expectedField( 'type', GFHelpers::get_enum_for_value( Enum\FormFieldTypeEnum::get_type_name(), $form['fields'][1]['type'] ) ),
								],
								1
							),
						]
					),
					$this->expectedField( 'hasConditionalLogicAnimation', $form['enableAnimation'] ),
					$this->expectedField( 'hasHoneypot', $form['enableHoneypot'] ),
					$this->expectedField( 'hasValidationSummary', $form['validationSummary'] ),
					$this->expectedField( 'id', Relay::toGlobalId( FormsLoader::$name, $form['id'] ) ),
					$this->expectedField( 'isActive', (bool) $form['is_active'] ),
					$this->expectedField( 'isTrash', (bool) $form['is_trash'] ),
					$this->expectedField( 'labelPlacement', 'TOP' ),
					$this->expectedObject(
						'login',
						[
							$this->expectedField( 'isLoginRequired', $form['requireLogin'] ),
							$this->expectedField( 'loginRequiredMessage', $form['requireLoginMessage'] ),
						]
					),
					$this->expectedField( 'markupVersion', $form['markupVersion'] ),
					$this->expectedField( 'nextFieldId', $form['nextFieldId'] ),
					$this->expectedNode(
						'notifications',
						[
							$this->expectedField( 'bcc', $form['notifications']['5cfec9464e529']['bcc'] ),
							$this->get_expected_conditional_logic_fields( $form['notifications']['5cfec9464e529']['conditionalLogic'] ),
							$this->expectedField( 'event', $form['notifications']['5cfec9464e529']['event'] ),
							$this->expectedField( 'from', $form['notifications']['5cfec9464e529']['from'] ),
							$this->expectedField( 'fromName', $form['notifications']['5cfec9464e529']['fromName'] ),
							$this->expectedField( 'id', $form['notifications']['5cfec9464e529']['id'] ),
							$this->expectedField( 'isActive', $form['notifications']['5cfec9464e529']['isActive'] ),
							$this->expectedField( 'isAutoformatted', empty( $form['notifications']['5cfec9464e529']['disableAutoformat'] ) ),
							$this->expectedField( 'message', $form['notifications']['5cfec9464e529']['message'] ),
							$this->expectedField( 'name', $form['notifications']['5cfec9464e529']['name'] ),
							$this->expectedField( 'replyTo', $form['notifications']['5cfec9464e529']['replyTo'] ),
							$this->expectedNode(
								'routing',
								[
									$this->expectedField( 'email', $form['notifications']['5cfec9464e529']['routing'][0]['email'] ),
									$this->expectedField( 'fieldId', (int) $form['notifications']['5cfec9464e529']['routing'][0]['fieldId'] ),
									$this->expectedField( 'operator', GFHelpers::get_enum_for_value( Enum\FormRuleOperatorEnum::get_type_name(), $form['notifications']['5cfec9464e529']['routing'][0]['operator'] ) ),
									$this->expectedField( 'value', $form['notifications']['5cfec9464e529']['routing'][0]['value'] ),
								],
								0
							),
							$this->expectedNode(
								'routing',
								[
									$this->expectedField( 'email', $form['notifications']['5cfec9464e529']['routing'][1]['email'] ),
									$this->expectedField( 'fieldId', (int) $form['notifications']['5cfec9464e529']['routing'][1]['fieldId'] ),
									$this->expectedField( 'operator', GFHelpers::get_enum_for_value( Enum\FormRuleOperatorEnum::get_type_name(), $form['notifications']['5cfec9464e529']['routing'][1]['operator'] ) ),
									$this->expectedField( 'value', $form['notifications']['5cfec9464e529']['routing'][1]['value'] ),
								],
								1
							),
							$this->expectedField( 'service', $form['notifications']['5cfec9464e529']['service'] ),
							$this->expectedField( 'shouldSendAttachments', ! empty( $form['notifications']['5cfec9464e529']['enableAttachments'] ) ),
							$this->expectedField( 'subject', $form['notifications']['5cfec9464e529']['subject'] ),
							$this->expectedField( 'to', $form['notifications']['5cfec9464e529']['to'] ),
							$this->expectedField( 'toType', GFHelpers::get_enum_for_value( Enum\FormNotificationToTypeEnum::get_type_name(), $form['notifications']['5cfec9464e529']['toType'] ) ),
						]
					),
					$this->expectedObject(
						'pagination',
						[
							$this->expectedField( 'backgroundColor', $form['pagination']['backgroundColor'] ),
							$this->expectedField( 'color', $form['pagination']['color'] ),
							$this->expectedField( 'hasProgressbarOnConfirmation', ! empty( $form['pagination']['display_progressbar_on_confirmation'] ) ),
							$this->expectedObject(
								'lastPageButton',
								[
									$this->expectedField( 'imageUrl', $form['lastPageButton']['imageUrl'] ),
									$this->expectedField( 'text', $form['lastPageButton']['text'] ),
									$this->expectedField( 'type', 'TEXT' ),
								]
							),
							$this->expectedField( 'pageNames', $form['pagination']['pages'] ),
							$this->expectedField( 'progressbarCompletionText', $form['pagination']['progressbar_completion_text'] ),
							$this->expectedField( 'style', GFHelpers::get_enum_for_value( Enum\FormPageProgressStyleEnum::get_type_name(), $form['pagination']['style'] ) ),
							$this->expectedField( 'type', GFHelpers::get_enum_for_value( Enum\FormPageProgressTypeEnum::get_type_name(), $form['pagination']['type'] ) ),
						]
					),
					$this->expectedObject(
						'personalData',
						[
							$this->expectedField( 'daysToRetain', $form['personalData']['retention']['retain_entries_days'] ),
							$this->expectedField( 'retentionPolicy', 'DELETE' ),
							$this->expectedField( 'shouldSaveIP', empty( $form['personalData']['preventIP'] ) ),
							$this->expectedObject(
								'dataPolicies',
								[
									$this->expectedField( 'canExportAndErase', $form['personalData']['exportingAndErasing']['enabled'] ),
									$this->expectedField( 'identificationFieldDatabaseId', $form['personalData']['exportingAndErasing']['identificationField'] ),
									$this->expectedNode(
										'entryData',
										[
											$this->expectedField( 'key', array_keys( $form['personalData']['exportingAndErasing']['columns'] )[0] ),
											$this->expectedField( 'shouldErase', ! empty( $form['personalData']['exportingAndErasing']['columns'][ array_keys( $form['personalData']['exportingAndErasing']['columns'] )[0] ]['erase'] ) ),
											$this->expectedField( 'shouldExport', ! empty( $form['personalData']['exportingAndErasing']['columns'][ array_keys( $form['personalData']['exportingAndErasing']['columns'] )[0] ]['export'] ) ),
										],
										0
									),
									$this->expectedNode(
										'entryData',
										[
											$this->expectedField( 'key', array_keys( $form['personalData']['exportingAndErasing']['columns'] )[1] ),
											$this->expectedField( 'shouldErase', ! empty( $form['personalData']['exportingAndErasing']['columns'][ array_keys( $form['personalData']['exportingAndErasing']['columns'] )[1] ]['erase'] ) ),
											$this->expectedField( 'shouldExport', ! empty( $form['personalData']['exportingAndErasing']['columns'][ array_keys( $form['personalData']['exportingAndErasing']['columns'] )[1] ]['export'] ) ),
										],
										1
									),
								]
							),
						]
					),
					$this->expectedObject(
						'postCreation',
						[
							$this->expectedField( 'authorDatabaseId', $form['postAuthor'] ),
							$this->expectedField( 'authorId', Relay::toGlobalId( 'user', $form['postAuthor'] ) ),
							$this->expectedField( 'categoryDatabaseId', $form['postCategory'] ),
							$this->expectedField( 'contentTemplate', $form['postContentTemplate'] ),
							$this->expectedField( 'format', 'STANDARD' ),
							$this->expectedField( 'hasContentTemplate', ! empty( $form['postContentTemplateEnabled'] ) ),
							$this->expectedField( 'hasTitleTemplate', ! empty( $form['postTitleTemplateEnabled'] ) ),
							$this->expectedField( 'titleTemplate', $form['postTitleTemplate'] ),
							$this->expectedField( 'status', $form['postStatus'] ),
							$this->expectedField( 'shouldUseCurrentUserAsAuthor', ! empty( $form['useCurrentUserAsAuthor'] ) ),
						]
					),
					...$this->expected_quiz_response( $form ),
					$this->expectedField( 'requiredIndicator', 'ASTERISK' ),
					$this->expectedObject(
						'saveAndContinue',
						[
							$this->expectedField( 'buttonText', $form['save']['button']['text'] ),
							$this->expectedField( 'hasSaveAndContinue', ! empty( $form['save']['enabled'] ) ),
						]
					),
					$this->expectedObject(
						'scheduling',
						[
							$this->expectedField( 'closedMessage', $form['scheduleMessage'] ),
							$this->expectedObject(
								'endDetails',
								[
									$this->expectedField( 'amPm', 'PM' ),
									$this->expectedField( 'date', '2030-01-01 22:45:00' ),
									$this->expectedField( 'dateGmt', get_gmt_from_date( '2030-01-01 22:45:00' ) ),
									$this->expectedField( 'hour', $form['scheduleEndHour'] ),
									$this->expectedField( 'minute', $form['scheduleEndMinute'] ),

								]
							),
							$this->expectedField( 'hasSchedule', ! empty( $form['scheduleForm'] ) ),
							$this->expectedField( 'pendingMessage', $form['schedulePendingMessage'] ),
							$this->expectedObject(
								'startDetails',
								[
									$this->expectedField( 'amPm', 'AM' ),
									$this->expectedField( 'date', '2020-01-01 09:30:00' ),
									$this->expectedField( 'dateGmt', get_gmt_from_date( '2020-01-01 09:30:00' ) ),
									$this->expectedField( 'hour', $form['scheduleStartHour'] ),
									$this->expectedField( 'minute', $form['scheduleStartMinute'] ),

								]
							),
						]
					),
					$this->expectedField( 'subLabelPlacement', GFHelpers::get_enum_for_value( Enum\FormSubLabelPlacementEnum::get_type_name(), $form['subLabelPlacement'] ) ),
					$this->expectedField( 'title', $form['title'] ),
					$this->expectedField( 'version', $form['version'] ),
				]
			),
		];
	}

	/**
	 * Gets the quiz query fragment, if Gravity Forms Quiz is active.
	 */
	private function get_quiz_query_fragment(): string {
		if ( ! class_exists( 'GFQuiz' ) ) {
			return '';
		}

		return '
			quiz {
				failConfirmation {
					isAutoformatted
					message
				}
				grades {
					text
					value
				}
				gradingType
				hasInstantFeedback
				hasLetterConfirmationMessage
				hasPassFailConfirmationMessage
				isShuffleFieldsEnabled
				letterConfirmation {
					isAutoformatted
					message
				}
				maxScore
				passConfirmation {
					isAutoformatted
					message
				}
				passPercent
			}
		';
	}

	/**
	 * Gets the expected quiz response, if Gravity Forms Quiz is active.
	 *
	 * @param array $form The form.
	 */
	private function expected_quiz_response( array $form ): array {
		if ( ! class_exists( 'GFQuiz' ) ) {
			return [];
		}

		return [
			// @todo Quiz fields
			$this->expectedObject(
				'quiz',
				[
					$this->expectedObject(
						'failConfirmation',
						[
							$this->expectedField( 'isAutoformatted', empty( $form['gravityformsquiz']['failConfirmationDisableAutoformat'] ) ),
							$this->expectedField( 'message', $form['gravityformsquiz']['failConfirmationMessage'] ),
						]
					),
					// This is null, since grading type is PASSFAIL.
					$this->expectedField( 'grades', self::IS_NULL ),
					$this->expectedField( 'gradingType', 'PASSFAIL' ),
					$this->expectedField( 'hasInstantFeedback', ! empty( $form['gravityformsquiz']['instantFeedback'] ) ),
					// This is null because grading type is PASSFAIL.
					$this->expectedField( 'hasLetterConfirmationMessage', self::IS_NULL ),
					$this->expectedField( 'hasPassFailConfirmationMessage', ! empty( $form['gravityformsquiz']['passfailDisplayConfirmation'] ) ),
					$this->expectedField( 'isShuffleFieldsEnabled', ! empty( $form['gravityformsquiz']['shuffleFields'] ) ),
					$this->expectedField( 'letterConfirmation', self::IS_NULL ),
					$this->expectedField( 'maxScore', self::IS_NULL ),
					$this->expectedObject(
						'passConfirmation',
						[
							$this->expectedField( 'isAutoformatted', empty( $form['gravityformsquiz']['passConfirmationDisableAutoformat'] ) ),
							$this->expectedField( 'message', $form['gravityformsquiz']['passConfirmationMessage'] ),
						]
					),
					$this->expectedField( 'passPercent', $form['gravityformsquiz']['passPercent'] ),
				]
			),
		];
	}

	/**
	 * Tests the spam detection settings.
	 */
	public function testSpamDetection(): void {
		$query = '
			spamDetection {
				hasHoneypot
				hasSpamConfirmation
				hasSubmitSpeedCheck
				honeypotFieldId
				honeypotAction
				submitSpeedCheckMode
				submitSpeedCheckThreshold
				urlDetectionAction
			}
		';

		// Gravity Forms defaults.
		$actual = $this->query_form( $this->create_form(), $query );

		$this->assertSame(
			[
				'hasHoneypot'               => false,
				'hasSpamConfirmation'       => false,
				'hasSubmitSpeedCheck'       => false,
				'honeypotFieldId'           => null,
				'honeypotAction'            => 'SPAM',
				'submitSpeedCheckMode'      => 'NORMAL',
				'submitSpeedCheckThreshold' => 2000,
				'urlDetectionAction'        => 'SPAM',
			],
			$actual['spamDetection']
		);

		$actual = $this->query_form(
			$this->create_form(
				[
					'enableHoneypot'            => true,
					'enableSpamConfirmation'    => true,
					'enableSubmitSpeedCheck'    => true,
					'honeypotAction'            => 'abort',
					'submitSpeedCheckMode'      => 'strict',
					'submitSpeedCheckThreshold' => 3500,
					'detectURLsAction'          => 'fail_validation',
				]
			),
			$query
		);

		$this->assertSame(
			[
				'hasHoneypot'               => true,
				'hasSpamConfirmation'       => true,
				'hasSubmitSpeedCheck'       => true,
				// The highest field ID + 1.
				'honeypotFieldId'           => 2,
				'honeypotAction'            => 'ABORT',
				'submitSpeedCheckMode'      => 'STRICT',
				'submitSpeedCheckThreshold' => 3500,
				'urlDetectionAction'        => 'FAIL_VALIDATION',
			],
			$actual['spamDetection']
		);
	}

	/**
	 * Tests that the layout settings resolve their saved values, or the Gravity Forms defaults when unset.
	 */
	public function testLayoutSettingsResolveSavedValuesOrGravityFormsDefaults(): void {
		$query = '
			columnLayout
			validationPlacement
			formFields {
				nodes {
					layoutGroupId
				}
			}
		';

		$form_id = $this->create_form(
			[
				'columnLayout'        => 'slide',
				'validationPlacement' => 'above',
			]
		);

		$form                             = \GFAPI::get_form( $form_id );
		$form['fields'][0]->layoutGroupId = 'abc123';
		\GFAPI::update_form( $form );

		$actual = $this->query_form( $form_id, $query );

		$this->assertSame( 'SLIDE', $actual['columnLayout'] );
		$this->assertSame( 'ABOVE', $actual['validationPlacement'] );
		$this->assertSame( 'abc123', $actual['formFields']['nodes'][0]['layoutGroupId'] );

		// Forms without saved values use the Gravity Forms defaults.
		$form = \GFAPI::get_form( $form_id );
		unset( $form['columnLayout'], $form['validationPlacement'] );
		\GFAPI::update_form( $form );

		$actual = $this->query_form( $form_id, 'columnLayout validationPlacement' );

		$this->assertSame( 'FILL', $actual['columnLayout'] );
		$this->assertSame( 'BELOW', $actual['validationPlacement'] );
	}

	/**
	 * Tests that a confirmation keeps its event, defaults to form_submission, and that the notification cc resolves.
	 */
	public function testConfirmationEventDefaultsToFormSubmissionAndNotificationCcResolves(): void {
		$form_id = $this->create_form(
			[
				'confirmations' => [
					'c1' => [
						'id'        => 'c1',
						'name'      => 'Default',
						'isDefault' => true,
						'type'      => 'message',
						'message'   => 'Thanks',
					],
					'c2' => [
						'id'      => 'c2',
						'name'    => 'Spam',
						'event'   => 'spam',
						'type'    => 'message',
						'message' => 'Spam',
					],
				],
				'notifications' => [
					'n1' => [
						'id'      => 'n1',
						'name'    => 'Admin',
						'event'   => 'form_submission',
						'to'      => 'admin@example.com',
						'toType'  => 'email',
						'cc'      => 'cc@example.com',
						'subject' => 'New entry',
						'message' => '{all_fields}',
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'confirmations { id event } notifications { id cc }' );

		$events = array_column( $actual['confirmations'], 'event', 'id' );

		$this->assertSame( 'form_submission', $events['c1'] );
		$this->assertSame( 'spam', $events['c2'] );
		$this->assertSame( 'cc@example.com', $actual['notifications'][0]['cc'] );
	}

	/**
	 * Tests that the schedule uses the site's timezone.
	 */
	public function testScheduleTimezone(): void {
		update_option( 'timezone_string', 'America/New_York' );

		$form_id = $this->create_form(
			[
				'scheduleForm'        => true,
				'scheduleStart'       => '03/15/2024',
				'scheduleStartHour'   => 9,
				'scheduleStartMinute' => 5,
				'scheduleStartAmpm'   => 'pm',
			]
		);

		$actual = $this->query_form( $form_id, 'scheduling { startDetails { date dateGmt } endDetails { date dateGmt } }' );

		$this->assertSame( '2024-03-15 21:05:00', $actual['scheduling']['startDetails']['date'] );
		$this->assertSame( '2024-03-16 01:05:00', $actual['scheduling']['startDetails']['dateGmt'] );
		$this->assertNull( $actual['scheduling']['endDetails']['date'] );
		$this->assertNull( $actual['scheduling']['endDetails']['dateGmt'] );
	}

	/**
	 * Tests that an empty save button text and confirmation page resolve to null.
	 */
	public function testEmptySaveButtonTextAndConfirmationPageResolveToNull(): void {
		// An empty pageId must not resolve to the latest page.
		$this->factory()->post->create(
			[
				'post_type'  => 'page',
				'post_title' => 'Latest page',
			]
		);

		$form_id = $this->create_form(
			[
				'save'          => [
					'enabled' => true,
					'button'  => [ 'text' => '' ],
				],
				'confirmations' => [
					'abc' => [
						'id'      => 'abc',
						'name'    => 'Default',
						'type'    => 'message',
						'message' => 'Thanks',
						'pageId'  => '',
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'saveAndContinue { buttonText } confirmations { page { node { title } } }' );

		$this->assertNull( $actual['saveAndContinue']['buttonText'] );
		$this->assertNull( $actual['confirmations'][0]['page'] );
	}

	/**
	 * Tests that a confirmation with a page ID resolves that page.
	 */
	public function testConfirmationPageResolvesTheSetPage(): void {
		$page_id = $this->factory()->post->create(
			[
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Thank you',
			]
		);
		$this->factory()->post->create(
			[
				'post_type'  => 'page',
				'post_title' => 'Latest page',
			]
		);

		$form_id = $this->create_form(
			[
				'confirmations' => [
					'abc' => [
						'id'     => 'abc',
						'name'   => 'Default',
						'type'   => 'page',
						'pageId' => $page_id,
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'confirmations { page { node { databaseId } } }' );

		$this->assertSame( $page_id, $actual['confirmations'][0]['page']['node']['databaseId'] );
	}

	/**
	 * Tests that the post author resolves the user set as the form's post author.
	 */
	public function testPostCreationAuthor(): void {
		$form_id = $this->create_form( [ 'postAuthor' => $this->admin->ID ] );

		$this->assertSame( [ 'databaseId' => $this->admin->ID ], $this->query_form( $form_id, 'postCreation { author { databaseId } }' )['postCreation']['author'] );
	}

	/**
	 * Tests that `entries.count` is the number of entries submitted to the form.
	 *
	 * @param int $entry_count The number of entries to create.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'entryCountProvider' )]
	public function testEntriesCount( int $entry_count ): void {
		$form_id = $this->create_form();

		for ( $i = 0; $i < $entry_count; $i++ ) {
			$this->factory->entry->create(
				[
					'form_id' => $form_id,
					'1'       => 'Entry ' . $i,
				]
			);
		}

		$actual = $this->query_form( $form_id, 'entries( first: 1 ) { count nodes { id } }' );

		$this->assertSame( $entry_count, $actual['entries']['count'] );
		$this->assertLessThanOrEqual( 1, count( $actual['entries']['nodes'] ) );
	}

	/**
	 * Data provider for testEntriesCount().
	 *
	 * @return array<string,array{int}>
	 */
	public static function entryCountProvider(): array {
		return [
			'no entries'  => [ 0 ],
			'two entries' => [ 2 ],
		];
	}

	/**
	 * Tests that letter grading resolves the letter settings, and the pass/fail settings to null.
	 */
	#[\PHPUnit\Framework\Attributes\RequiresMethod( 'GFQuiz', 'get_instance' )]
	public function testQuizLetterGrading(): void {
		$form_id = $this->create_form(
			[
				'gravityformsquiz' => [
					'grading'                             => 'letter',
					'grades'                              => [
						[
							'text'  => 'A',
							'value' => 90,
						],
					],
					'letterDisplayConfirmation'           => true,
					'letterConfirmationMessage'           => 'You got {quiz_grade}',
					'letterConfirmationDisableAutoformat' => true,
					'passPercent'                         => 50,
				],
			]
		);

		$actual = $this->query_form( $form_id, 'quiz { gradingType grades { text value } hasLetterConfirmationMessage letterConfirmation { isAutoformatted message } hasPassFailConfirmationMessage passPercent passConfirmation { message } failConfirmation { message } }' );

		$this->assertSame(
			[
				'gradingType'                    => 'LETTER',
				'grades'                         => [
					[
						'text'  => 'A',
						'value' => 90,
					],
				],
				'hasLetterConfirmationMessage'   => true,
				'letterConfirmation'             => [
					'isAutoformatted' => false,
					'message'         => 'You got {quiz_grade}',
				],
				'hasPassFailConfirmationMessage' => null,
				'passPercent'                    => null,
				'passConfirmation'               => null,
				'failConfirmation'               => null,
			],
			$actual['quiz']
		);
	}

	/**
	 * Tests the field used to identify the user of an entry.
	 */
	public function testPersonalDataIdentificationField(): void {
		$query = 'personalData { dataPolicies { identificationFieldDatabaseId } } formFields { nodes { ... on TextField { personalData { isIdentificationField } } } }';

		$get_args = static fn ( string $field ): array => [
			'personalData' => [
				'exportingAndErasing' => [
					'enabled'             => true,
					'identificationField' => $field,
				],
			],
		];

		$actual = $this->query_form( $this->create_form( $get_args( '1' ) ), $query );
		$this->assertSame( 1, $actual['personalData']['dataPolicies']['identificationFieldDatabaseId'] );
		$this->assertTrue( $actual['formFields']['nodes'][0]['personalData']['isIdentificationField'] );

		// The user that created the entry isn't a form field.
		$actual = $this->query_form( $this->create_form( $get_args( 'created_by' ) ), $query );
		$this->assertNull( $actual['personalData']['dataPolicies']['identificationFieldDatabaseId'] );
		$this->assertFalse( $actual['formFields']['nodes'][0]['personalData']['isIdentificationField'] );
	}
}
