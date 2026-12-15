<?php
/**
 * Tests the plugin's GraphQL schema.
 *
 * @package Tests\WPGraphQL\GF\Integration\Registry
 */

namespace Tests\WPGraphQL\GF\Integration\Registry;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Extensions\GFChainedSelects\Type\Input\ChainedSelectFieldInput;
use WPGraphQL\GF\Extensions\GFChainedSelects\Type\WPInterface\FieldInputSetting\InputWithChainedChoices;
use WPGraphQL\GF\Extensions\GFChainedSelects\Type\WPInterface\FieldSetting\FieldWithChainedSelectsAlignment;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldSetting\FieldWithQuizQuestion;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\Form\FormQuizConfirmation;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\Form\FormQuizGrades;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults\QuizResultsChoiceCount;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults\QuizResultsGradeCount;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults\QuizResultsScoreCount;
use WPGraphQL\GF\Extensions\GFSignature\Type\WPInterface\FieldSetting\FieldWithBackgroundColor;
use WPGraphQL\GF\Extensions\GFSignature\Type\WPInterface\FieldSetting\FieldWithBorderColor;
use WPGraphQL\GF\Extensions\GFSignature\Type\WPInterface\FieldSetting\FieldWithBorderStyle;
use WPGraphQL\GF\Extensions\GFSignature\Type\WPInterface\FieldSetting\FieldWithBorderWidth;
use WPGraphQL\GF\Extensions\GFSignature\Type\WPInterface\FieldSetting\FieldWithBoxWidth;
use WPGraphQL\GF\Extensions\GFSignature\Type\WPInterface\FieldSetting\FieldWithPenColor;
use WPGraphQL\GF\Extensions\GFSignature\Type\WPInterface\FieldSetting\FieldWithPenSize;
use WPGraphQL\GF\Registry\TypeRegistry;
use WPGraphQL\GF\Type\Input\AddressFieldInput;
use WPGraphQL\GF\Type\Input\CheckboxFieldInput;
use WPGraphQL\GF\Type\Input\EmailFieldInput;
use WPGraphQL\GF\Type\Input\EntriesConnectionOrderbyInput;
use WPGraphQL\GF\Type\Input\EntriesDateFiltersInput;
use WPGraphQL\GF\Type\Input\EntriesFieldFiltersInput;
use WPGraphQL\GF\Type\Input\FormFieldValuesInput;
use WPGraphQL\GF\Type\Input\FormsConnectionOrderbyInput;
use WPGraphQL\GF\Type\Input\ListFieldInput;
use WPGraphQL\GF\Type\Input\NameFieldInput;
use WPGraphQL\GF\Type\Input\PostImageFieldInput;
use WPGraphQL\GF\Type\Input\ProductFieldInput;
use WPGraphQL\GF\Type\Input\SubmitFormMetaInput;
use WPGraphQL\GF\Type\Input\UpdateDraftEntryMetaInput;
use WPGraphQL\GF\Type\Input\UpdateEntryMetaInput;
use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\ChoiceWithColumns;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\AbstractFieldInputSetting;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithAddress;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithDateFormat;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithEmailConfirmation;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithPassword;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithSelectAllChoices;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithSingleProduct;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithTimeFormat;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\AbstractFieldSetting;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithAddIconUrl;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithAdminLabel;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCaptchaBackground;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCaptchaForeground;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCaptchaLanguage;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCaptchaSize;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCheckboxLabel;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithConditionalLogic;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithContent;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithDateInputType;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithDefaultValue;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithDeleteIconUrl;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithDescription;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithErrorMessage;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithLabel;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithMaxRows;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithName;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithNextButton;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithNumberFormat;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithPassword;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithPlaceholder;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithPreviousButton;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithRules;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithSingleProductInputs;
use WPGraphQL\GF\Type\WPInterface\FieldValue\FieldValueWithChoice;
use WPGraphQL\GF\Type\WPInterface\FieldValue\FieldValueWithInput;
use WPGraphQL\GF\Type\WPInterface\FieldWithChoices;
use WPGraphQL\GF\Type\WPInterface\FieldWithInputs;
use WPGraphQL\GF\Type\WPObject\Button\FormButton;
use WPGraphQL\GF\Type\WPObject\Button\FormLastPageButton;
use WPGraphQL\GF\Type\WPObject\ConditionalLogic\ConditionalLogic;
use WPGraphQL\GF\Type\WPObject\Form\FormDataPolicies;
use WPGraphQL\GF\Type\WPObject\Form\FormEntryDataPolicy;
use WPGraphQL\GF\Type\WPObject\Form\FormEntryLimits;
use WPGraphQL\GF\Type\WPObject\Form\FormLogin;
use WPGraphQL\GF\Type\WPObject\Form\FormPersonalData;
use WPGraphQL\GF\Type\WPObject\Form\FormSchedule;
use WPGraphQL\GF\Type\WPObject\Form\FormScheduleDetails;
use WPGraphQL\GF\Type\WPObject\Form\FormSubmitButton;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\AddressFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FileUploadFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\ImageFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\ListFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\NameFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\ProductFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\TimeFieldValue;
use WPGraphQL\GF\Type\WPObject\FormField\FormFieldDataPolicy;
use WPGraphQL\GF\Type\WPObject\Order\OrderSummary;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\MutationType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\GraphQLType;

/**
 * Class - TypeRegistryTest
 */
#[CoversClass( AbstractFieldInputSetting::class )]
#[CoversClass( AbstractFieldSetting::class )]
#[CoversClass( AddressFieldInput::class )]
#[CoversClass( AddressFieldValue::class )]
#[CoversClass( ChainedSelectFieldInput::class )]
#[CoversClass( CheckboxFieldInput::class )]
#[CoversClass( ChoiceWithColumns::class )]
#[CoversClass( ConditionalLogic::class )]
#[CoversClass( EmailFieldInput::class )]
#[CoversClass( EntriesConnectionOrderbyInput::class )]
#[CoversClass( EntriesDateFiltersInput::class )]
#[CoversClass( EntriesFieldFiltersInput::class )]
#[CoversClass( FieldValueWithChoice::class )]
#[CoversClass( FieldValueWithInput::class )]
#[CoversClass( FieldWithAddIconUrl::class )]
#[CoversClass( FieldWithAdminLabel::class )]
#[CoversClass( FieldWithBackgroundColor::class )]
#[CoversClass( FieldWithBorderColor::class )]
#[CoversClass( FieldWithBorderStyle::class )]
#[CoversClass( FieldWithBorderWidth::class )]
#[CoversClass( FieldWithBoxWidth::class )]
#[CoversClass( FieldWithCaptchaBackground::class )]
#[CoversClass( FieldWithCaptchaForeground::class )]
#[CoversClass( FieldWithCaptchaLanguage::class )]
#[CoversClass( FieldWithCaptchaSize::class )]
#[CoversClass( FieldWithChainedSelectsAlignment::class )]
#[CoversClass( FieldWithCheckboxLabel::class )]
#[CoversClass( FieldWithChoices::class )]
#[CoversClass( FieldWithConditionalLogic::class )]
#[CoversClass( FieldWithContent::class )]
#[CoversClass( FieldWithDateInputType::class )]
#[CoversClass( FieldWithDefaultValue::class )]
#[CoversClass( FieldWithDeleteIconUrl::class )]
#[CoversClass( FieldWithDescription::class )]
#[CoversClass( FieldWithErrorMessage::class )]
#[CoversClass( FieldWithInputs::class )]
#[CoversClass( FieldWithLabel::class )]
#[CoversClass( FieldWithMaxRows::class )]
#[CoversClass( FieldWithName::class )]
#[CoversClass( FieldWithNextButton::class )]
#[CoversClass( FieldWithNumberFormat::class )]
#[CoversClass( FieldWithPassword::class )]
#[CoversClass( FieldWithPenColor::class )]
#[CoversClass( FieldWithPenSize::class )]
#[CoversClass( FieldWithPlaceholder::class )]
#[CoversClass( FieldWithPreviousButton::class )]
#[CoversClass( FieldWithQuizQuestion::class )]
#[CoversClass( FieldWithRules::class )]
#[CoversClass( FieldWithSingleProductInputs::class )]
#[CoversClass( FileUploadFieldValue::class )]
#[CoversClass( FormButton::class )]
#[CoversClass( FormDataPolicies::class )]
#[CoversClass( FormEntryDataPolicy::class )]
#[CoversClass( FormEntryLimits::class )]
#[CoversClass( FormFieldDataPolicy::class )]
#[CoversClass( FormFieldValuesInput::class )]
#[CoversClass( FormLastPageButton::class )]
#[CoversClass( FormLogin::class )]
#[CoversClass( FormPersonalData::class )]
#[CoversClass( FormQuizConfirmation::class )]
#[CoversClass( FormQuizGrades::class )]
#[CoversClass( FormSchedule::class )]
#[CoversClass( FormScheduleDetails::class )]
#[CoversClass( FormsConnectionOrderbyInput::class )]
#[CoversClass( FormSubmitButton::class )]
#[CoversClass( ImageFieldValue::class )]
#[CoversClass( InputWithAddress::class )]
#[CoversClass( InputWithChainedChoices::class )]
#[CoversClass( InputWithDateFormat::class )]
#[CoversClass( InputWithEmailConfirmation::class )]
#[CoversClass( InputWithPassword::class )]
#[CoversClass( InputWithSelectAllChoices::class )]
#[CoversClass( InputWithSingleProduct::class )]
#[CoversClass( InputWithTimeFormat::class )]
#[CoversClass( ListFieldInput::class )]
#[CoversClass( ListFieldValue::class )]
#[CoversClass( NameFieldInput::class )]
#[CoversClass( NameFieldValue::class )]
#[CoversClass( OrderSummary::class )]
#[CoversClass( PostImageFieldInput::class )]
#[CoversClass( ProductFieldInput::class )]
#[CoversClass( ProductFieldValue::class )]
#[CoversClass( QuizResultsChoiceCount::class )]
#[CoversClass( QuizResultsGradeCount::class )]
#[CoversClass( QuizResultsScoreCount::class )]
#[CoversClass( SubmitFormMetaInput::class )]
#[CoversClass( TimeFieldValue::class )]
#[CoversClass( TypeRegistry::class )]
#[CoversClass( UpdateDraftEntryMetaInput::class )]
#[CoversClass( UpdateEntryMetaInput::class )]
class TypeRegistryTest extends GFGraphQLTestCase {
	/**
	 * Registered types that nothing in the schema references, so they aren't in it.
	 */
	private const UNREFERENCED_TYPES = [
		'CreditCardFieldValue',
		'FormFormCreditCardTypeEnum',
		'GfFieldWithCreditCardSetting',
		'GfFieldWithForceSSLFieldSetting',
		'QuizFieldTypeEnum',
	];

	/**
	 * The filters TypeRegistry runs its class lists through.
	 */
	private const CLASS_FILTERS = [
		'graphql_gf_registered_enum_classes',
		'graphql_gf_registered_input_classes',
		'graphql_gf_registered_interface_classes',
		'graphql_gf_registered_object_classes',
		'graphql_gf_registered_field_classes',
		'graphql_gf_registered_connection_classes',
		'graphql_gf_registered_mutation_classes',
	];

	/**
	 * The classes TypeRegistry registered.
	 *
	 * @var class-string<\WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\GraphQLType>[]
	 */
	private array $registered_classes = [];

	/**
	 * The schema types, keyed by name.
	 *
	 * @var array<string,array<string,mixed>>
	 */
	private array $types = [];

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		foreach ( self::CLASS_FILTERS as $filter ) {
			add_filter(
				$filter,
				function ( array $classes ): array {
					$this->registered_classes = array_merge( $this->registered_classes, $classes );
					return $classes;
				},
				PHP_INT_MAX
			);
		}

		$this->reregister_types();

		wp_set_current_user( $this->admin->ID );

		$query = '
			query {
				__schema {
					types {
						name
						description
						interfaces {
							name
						}
						fields {
							name
							description
							args {
								name
								description
							}
						}
						inputFields {
							name
							description
						}
						enumValues {
							name
							description
						}
					}
				}
			}
		';

		$actual = $this->graphql( compact( 'query' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$this->types = array_column( $actual['data']['__schema']['types'], null, 'name' );
	}

	/**
	 * Tests that the plugin's types, fields, arguments and enum values all have descriptions.
	 */
	public function testPluginTypesHaveDescriptions(): void {
		$type_names = [];

		foreach ( $this->registered_classes as $class_name ) {
			// Field classes add fields to other types, and mutation names are root fields.
			if ( method_exists( $class_name, 'get_type_name' ) && ! is_a( $class_name, MutationType::class, true ) ) {
				$type_names[] = $class_name::get_type_name();
			}
		}

		// Form fields, their choices and inputs, connections and mutation types.
		foreach ( $this->types as $type_name => $type ) {
			if ( str_contains( $type_name, 'Gf' ) ) {
				$type_names[] = $type_name;
			}
		}

		// Types that implement one of the plugin's interfaces.
		do {
			$count = count( $type_names );

			foreach ( $this->types as $type_name => $type ) {
				if ( array_intersect( array_column( $type['interfaces'] ?? [], 'name' ), $type_names ) ) {
					$type_names[] = $type_name;
				}
			}

			$type_names = array_unique( $type_names );
			$has_more   = count( $type_names ) > $count;
		} while ( $has_more );

		$undocumented = [];
		$missing      = [];

		foreach ( array_diff( $type_names, self::UNREFERENCED_TYPES ) as $type_name ) {
			if ( ! isset( $this->types[ $type_name ] ) ) {
				$missing[] = $type_name;
				continue;
			}

			$type = $this->types[ $type_name ];

			if ( empty( $type['description'] ) ) {
				$undocumented[] = $type_name;
			}

			foreach ( [ 'fields', 'inputFields', 'enumValues' ] as $key ) {
				$undocumented = array_merge( $undocumented, $this->get_undocumented( $type_name, $type[ $key ] ?? [] ) );
			}
		}

		// The fields the plugin adds to the root types.
		foreach ( [ 'RootQuery', 'RootMutation' ] as $type_name ) {
			$fields = array_filter(
				$this->types[ $type_name ]['fields'],
				static fn ( array $field ): bool => 1 === preg_match( '/^gf|Gf/', $field['name'] )
			);

			$this->assertNotEmpty( $fields, sprintf( 'The plugin should add fields to %s.', $type_name ) );

			$undocumented = array_merge( $undocumented, $this->get_undocumented( $type_name, $fields ) );
		}

		$this->assertSame( [], $missing, 'The registered types should be in the schema.' );
		$this->assertSame( [], $undocumented, 'The schema members should have descriptions.' );
	}

	/**
	 * Tests that each active add-on's types are in the schema.
	 *
	 * @param string   $plugin     The add-on's main plugin class.
	 * @param string[] $type_names The types the add-on registers.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'addonTypesProvider' )]
	public function testAddonTypesAreRegistered( string $plugin, array $type_names ): void {
		if ( ! class_exists( $plugin ) ) {
			$this->markTestSkipped( sprintf( '%s is not active.', $plugin ) );
		}

		foreach ( $type_names as $type_name ) {
			$this->assertArrayHasKey( $type_name, $this->types, sprintf( 'The %s type should be in the schema.', $type_name ) );
		}
	}

	/**
	 * Data provider for testAddonTypesAreRegistered().
	 *
	 * @return array<string,array{0:string,1:string[]}>
	 */
	public static function addonTypesProvider(): array {
		return [
			'Chained Selects'  => [
				'GFChainedSelects',
				[ 'ChainedSelectField', 'ChainedSelectFieldChoice', 'ChainedSelectInputProperty', 'ChainedSelectFieldInput', 'ChainedSelectFieldAlignmentEnum', 'GfFieldWithChainedChoicesSetting' ],
			],
			'Quiz'             => [
				'GFQuiz',
				[ 'QuizField', 'QuizCheckboxField', 'QuizRadioField', 'QuizSelectField', 'QuizFieldChoice', 'FormQuiz', 'FormQuizConfirmation', 'FormQuizGrades', 'EntryQuizResults', 'QuizFieldGradingTypeEnum' ],
			],
			'Signature'        => [
				'GFSignature',
				[ 'SignatureField', 'SignatureFieldBorderStyleEnum', 'SignatureFieldBorderWidthEnum' ],
			],
			'WPGraphQL Upload' => [
				'WPGraphQL\Upload\Type\Upload',
				[ 'Upload', 'ImageInput' ],
			],
		];
	}

	/**
	 * Registers the plugin's types again, so the filters the test adds apply. `graphql_init` fires before the tests run.
	 */
	private function reregister_types(): void {
		global $wp_filter;

		// Drops the GraphQLType callbacks registered at bootstrap. Form field types are registered again and WPGraphQL ignores the duplicates.
		foreach ( $wp_filter['graphql_register_types']->callbacks as $priority => $callbacks ) {
			foreach ( $callbacks as $callback ) {
				if ( is_array( $callback['function'] ) && $callback['function'][0] instanceof GraphQLType ) {
					remove_action( 'graphql_register_types', $callback['function'], $priority );
				}
			}
		}

		( new TypeRegistry() )->init();
		$this->clearSchema();
	}

	/**
	 * Gets the schema members (and their args) missing a description.
	 *
	 * @param string                         $type_name The parent type name.
	 * @param array<int,array<string,mixed>> $members   The fields, input fields, or enum values.
	 *
	 * @return string[]
	 */
	private function get_undocumented( string $type_name, array $members ): array {
		$undocumented = [];

		foreach ( $members as $member ) {
			$path = $type_name . '.' . $member['name'];

			if ( empty( $member['description'] ) ) {
				$undocumented[] = $path;
			}

			foreach ( $member['args'] ?? [] as $arg ) {
				if ( empty( $arg['description'] ) ) {
					$undocumented[] = $path . '(' . $arg['name'] . ':)';
				}
			}
		}

		return $undocumented;
	}
}
