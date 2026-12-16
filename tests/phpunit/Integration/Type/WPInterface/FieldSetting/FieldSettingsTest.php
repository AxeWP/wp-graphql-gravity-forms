<?php
/**
 * Tests the field settings shared by several form field types.
 *
 * @package Tests\WPGraphQL\GF\Integration\Type\WPInterface\FieldSetting
 */

namespace Tests\WPGraphQL\GF\Integration\Type\WPInterface\FieldSetting;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\Enum\CaptchaFieldBadgePositionEnum;
use WPGraphQL\GF\Type\Enum\CaptchaFieldThemeEnum;
use WPGraphQL\GF\Type\Enum\CaptchaFieldTypeEnum;
use WPGraphQL\GF\Type\Enum\DateFieldFormatEnum;
use WPGraphQL\GF\Type\Enum\DateFieldTypeEnum;
use WPGraphQL\GF\Type\Enum\FormFieldCalendarIconTypeEnum;
use WPGraphQL\GF\Type\Enum\FormFieldChoiceAlignmentEnum;
use WPGraphQL\GF\Type\Enum\FormFieldChoiceColumnsAlignmentEnum;
use WPGraphQL\GF\Type\Enum\FormFieldChoiceLimitEnum;
use WPGraphQL\GF\Type\Enum\FormFieldDescriptionPlacementEnum;
use WPGraphQL\GF\Type\Enum\FormFieldLabelPlacementEnum;
use WPGraphQL\GF\Type\Enum\FormFieldSizeEnum;
use WPGraphQL\GF\Type\Enum\FormFieldSubLabelPlacementEnum;
use WPGraphQL\GF\Type\Enum\FormFieldVisibilityEnum;
use WPGraphQL\GF\Type\Enum\ImageChoiceLabelVisibilityEnum;
use WPGraphQL\GF\Type\Enum\NumberFieldFormatEnum;
use WPGraphQL\GF\Type\Enum\PasswordFieldMinStrengthEnum;
use WPGraphQL\GF\Type\Enum\TimeFieldFormatEnum;
use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\ChoiceWithChoices;
use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\ChoiceWithImageChoiceUiShowLabel;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithPassword;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithAutocomplete;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithBasePrice;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCalculation;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCaptchaBadge;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCaptchaTheme;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCaptchaType;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithChoiceMinMax;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithChoices;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCssClass;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithDisplayChoicesColumns;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithDuplicates;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithEnhancedUI;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithImageChoiceUiShowLabel;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithLabelPlacement;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithMaxLength;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithNoUrls;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithOtherChoice;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithPasswordStrength;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithPasswordVisibility;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithPostCategoryCheckbox;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithPostCategoryInitialItem;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithPostCustomField;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithPrepopulateField;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithProductField;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithRange;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithSelectAllChoices;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithSelectAllText;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithSize;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithSubLabelPlacement;
use WPGraphQL\GF\Type\WPInterface\FormField;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - FieldSettingsTest
 */
#[CoversClass( CaptchaFieldBadgePositionEnum::class )]
#[CoversClass( CaptchaFieldThemeEnum::class )]
#[CoversClass( CaptchaFieldTypeEnum::class )]
#[CoversClass( ChoiceWithChoices::class )]
#[CoversClass( ChoiceWithImageChoiceUiShowLabel::class )]
#[CoversClass( DateFieldFormatEnum::class )]
#[CoversClass( DateFieldTypeEnum::class )]
#[CoversClass( FieldWithAutocomplete::class )]
#[CoversClass( FieldWithBasePrice::class )]
#[CoversClass( FieldWithCalculation::class )]
#[CoversClass( FieldWithCaptchaBadge::class )]
#[CoversClass( FieldWithCaptchaTheme::class )]
#[CoversClass( FieldWithCaptchaType::class )]
#[CoversClass( FieldWithChoiceMinMax::class )]
#[CoversClass( FieldWithChoices::class )]
#[CoversClass( FieldWithCssClass::class )]
#[CoversClass( FieldWithDisplayChoicesColumns::class )]
#[CoversClass( FieldWithDuplicates::class )]
#[CoversClass( FieldWithEnhancedUI::class )]
#[CoversClass( FieldWithImageChoiceUiShowLabel::class )]
#[CoversClass( FieldWithLabelPlacement::class )]
#[CoversClass( FieldWithMaxLength::class )]
#[CoversClass( FieldWithNoUrls::class )]
#[CoversClass( FieldWithOtherChoice::class )]
#[CoversClass( FieldWithPasswordStrength::class )]
#[CoversClass( FieldWithPasswordVisibility::class )]
#[CoversClass( FieldWithPostCategoryCheckbox::class )]
#[CoversClass( FieldWithPostCategoryInitialItem::class )]
#[CoversClass( FieldWithPostCustomField::class )]
#[CoversClass( FieldWithPrepopulateField::class )]
#[CoversClass( FieldWithProductField::class )]
#[CoversClass( FieldWithRange::class )]
#[CoversClass( FieldWithSelectAllChoices::class )]
#[CoversClass( FieldWithSelectAllText::class )]
#[CoversClass( FieldWithSize::class )]
#[CoversClass( FieldWithSubLabelPlacement::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormFieldCalendarIconTypeEnum::class )]
#[CoversClass( FormFieldChoiceAlignmentEnum::class )]
#[CoversClass( FormFieldChoiceColumnsAlignmentEnum::class )]
#[CoversClass( FormFieldChoiceLimitEnum::class )]
#[CoversClass( FormFieldDescriptionPlacementEnum::class )]
#[CoversClass( FormFieldLabelPlacementEnum::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( FormFieldSizeEnum::class )]
#[CoversClass( FormFieldSubLabelPlacementEnum::class )]
#[CoversClass( FormFieldVisibilityEnum::class )]
#[CoversClass( ImageChoiceLabelVisibilityEnum::class )]
#[CoversClass( InputWithPassword::class )]
#[CoversClass( NumberFieldFormatEnum::class )]
#[CoversClass( PasswordFieldMinStrengthEnum::class )]
#[CoversClass( TimeFieldFormatEnum::class )]
#[CoversClass( Utils::class )]
class FieldSettingsTest extends GFGraphQLTestCase {
	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );
	}

	/**
	 * Tests the value a setting resolves for the first field of the form.
	 *
	 * @param array<int,array<string,mixed>> $fields         The form fields. The first one is queried.
	 * @param string                         $fragment       The fields to query on the form field.
	 * @param array<string,mixed>            $expected       The expected form field data.
	 * @param ?string                        $min_gf_version The Gravity Forms version that added the setting, if newer than the minimum supported.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'settingProvider' )]
	public function testSettingResolvesFieldProperty( array $fields, string $fragment, array $expected, ?string $min_gf_version = null ): void {
		if ( null !== $min_gf_version && version_compare( \GFForms::$version, $min_gf_version, '<' ) ) {
			$this->markTestSkipped( sprintf( 'This setting requires Gravity Forms %s or later.', $min_gf_version ) );
		}

		$form_id = $this->create_form( [ 'fields' => $fields ] );

		$data = $this->query_form( $form_id, 'formFields( first: 1 ) { nodes { ' . $fragment . ' } }' );

		$this->assertSame( $expected, $data['formFields']['nodes'][0] );
	}

	/**
	 * Data provider for testSettingResolvesFieldProperty().
	 *
	 * @return array<string,array{0:array<int,array<string,mixed>>,1:string,2:array<string,mixed>,3?:string}>
	 */
	public static function settingProvider(): array {
		$text = [
			'id'    => 1,
			'type'  => 'text',
			'label' => 'Text',
		];

		$field = static fn ( string $type, array $args = [] ): array => array_merge( $text, [ 'type' => $type ], $args );

		$choices = [
			[
				'text'  => 'One',
				'value' => 'one',
			],
			[
				'text'  => 'Two',
				'value' => 'two',
			],
		];

		return [
			'label placement'                    => [
				[
					$field(
						'text',
						[
							'labelPlacement'       => 'left_label',
							'descriptionPlacement' => 'above',
						]
					),
				],
				'... on GfFieldWithLabelPlacementSetting { labelPlacement descriptionPlacement }',
				[
					'labelPlacement'       => 'LEFT',
					'descriptionPlacement' => 'ABOVE',
				],
			],
			'label placement, from the form'     => [
				[ $text ],
				'... on GfFieldWithLabelPlacementSetting { labelPlacement descriptionPlacement }',
				[
					'labelPlacement'       => 'INHERIT',
					'descriptionPlacement' => 'INHERIT',
				],
			],
			'sub-label placement'                => [
				[ $field( 'name', [ 'subLabelPlacement' => 'below' ] ) ],
				'... on GfFieldWithSubLabelPlacementSetting { subLabelPlacement }',
				[ 'subLabelPlacement' => 'BELOW' ],
			],
			'sub-label placement, from the form' => [
				[ $field( 'name' ) ],
				'... on GfFieldWithSubLabelPlacementSetting { subLabelPlacement }',
				[ 'subLabelPlacement' => 'INHERIT' ],
			],
			'visibility'                         => [
				[ $field( 'text', [ 'visibility' => 'hidden' ] ) ],
				'visibility',
				[ 'visibility' => 'HIDDEN' ],
			],
			'visibility, from admin only'        => [
				[ $field( 'text', [ 'adminOnly' => true ] ) ],
				'visibility',
				[ 'visibility' => 'ADMINISTRATIVE' ],
			],
			'visibility, default'                => [
				[ $text ],
				'visibility',
				[ 'visibility' => 'VISIBLE' ],
			],
			'size'                               => [
				[ $field( 'text', [ 'size' => 'large' ] ) ],
				'... on GfFieldWithSizeSetting { size }',
				[ 'size' => 'LARGE' ],
			],
			'size, unset'                        => [
				[ $text ],
				'... on GfFieldWithSizeSetting { size }',
				[ 'size' => null ],
			],
			'CSS class'                          => [
				[ $field( 'text', [ 'cssClass' => 'first second' ] ) ],
				'... on GfFieldWithCssClassSetting { cssClass }',
				[ 'cssClass' => 'first second' ],
			],
			'max length'                         => [
				[ $field( 'text', [ 'maxLength' => '20' ] ) ],
				'... on GfFieldWithMaxLengthSetting { maxLength }',
				[ 'maxLength' => 20 ],
			],
			'max length, unset'                  => [
				[ $text ],
				'... on GfFieldWithMaxLengthSetting { maxLength }',
				[ 'maxLength' => null ],
			],
			'no URLs'                            => [
				[ $field( 'text', [ 'noURLs' => true ] ) ],
				'... on GfFieldWithNoUrlsSetting { shouldAllowUrls }',
				[ 'shouldAllowUrls' => false ],
				'3.1.0',
			],
			'no duplicates'                      => [
				[ $field( 'text', [ 'noDuplicates' => true ] ) ],
				'... on GfFieldWithDuplicatesSetting { shouldAllowDuplicates }',
				[ 'shouldAllowDuplicates' => false ],
			],
			'duplicates'                         => [
				[ $text ],
				'... on GfFieldWithDuplicatesSetting { shouldAllowDuplicates }',
				[ 'shouldAllowDuplicates' => true ],
			],
			'autocomplete'                       => [
				[
					$field(
						'text',
						[
							'enableAutocomplete'    => true,
							'autocompleteAttribute' => 'email',
						]
					),
				],
				'... on GfFieldWithAutocompleteSetting { hasAutocomplete } ... on TextField { autocompleteAttribute }',
				[
					'hasAutocomplete'       => true,
					'autocompleteAttribute' => 'email',
				],
			],
			'autocomplete, disabled'             => [
				[ $text ],
				'... on GfFieldWithAutocompleteSetting { hasAutocomplete }',
				[ 'hasAutocomplete' => false ],
			],
			'prepopulate'                        => [
				[
					$field(
						'text',
						[
							'allowsPrepopulate' => true,
							'inputName'         => 'param',
						]
					),
				],
				'... on GfFieldWithPrepopulateFieldSetting { canPrepopulate } ... on TextField { inputName }',
				[
					'canPrepopulate' => true,
					'inputName'      => 'param',
				],
			],
			'prepopulate, checkbox'              => [
				[
					$field(
						'checkbox',
						[
							'allowsPrepopulate' => true,
							'inputName'         => 'param',
							'choices'           => [
								[
									'text'  => 'A',
									'value' => 'a',
								],
							],
							'inputs'            => [
								[
									'id'    => '1.1',
									'label' => 'A',
								],
							],
						]
					),
				],
				'... on GfFieldWithPrepopulateFieldSetting { canPrepopulate } ... on CheckboxField { inputName }',
				[
					'canPrepopulate' => true,
					'inputName'      => 'param',
				],
			],
			'calculation'                        => [
				[
					$field(
						'number',
						[
							'enableCalculation'   => true,
							'calculationFormula'  => '{Number:2} * 2',
							'calculationRounding' => '2',
						]
					),
				],
				'... on GfFieldWithCalculationSetting { isCalculation calculationFormula calculationRounding }',
				[
					'isCalculation'       => true,
					'calculationFormula'  => '{Number:2} * 2',
					'calculationRounding' => 2,
				],
			],
			'calculation, currency'              => [
				[
					$field(
						'number',
						[
							'enableCalculation'   => true,
							'numberFormat'        => 'currency',
							'calculationRounding' => '2',
						]
					),
				],
				'... on GfFieldWithCalculationSetting { isCalculation calculationRounding }',
				[
					'isCalculation'       => true,
					'calculationRounding' => null,
				],
			],
			'calculation, no rounding'           => [
				[
					$field(
						'number',
						[
							'enableCalculation'   => true,
							'calculationRounding' => 'norounding',
						]
					),
				],
				'... on GfFieldWithCalculationSetting { isCalculation calculationRounding }',
				[
					'isCalculation'       => true,
					'calculationRounding' => null,
				],
			],
			'calculation, disabled'              => [
				[ $field( 'number', [ 'calculationRounding' => '2' ] ) ],
				'... on GfFieldWithCalculationSetting { isCalculation calculationRounding }',
				[
					'isCalculation'       => false,
					'calculationRounding' => null,
				],
			],
			'base price'                         => [
				[ $field( 'singleproduct', [ 'basePrice' => '$1,000.50' ] ) ],
				'... on GfFieldWithBasePriceSetting { price formattedPrice }',
				[
					'price'          => 1000.5,
					'formattedPrice' => '$1,000.50',
				],
			],
			'base price, unset'                  => [
				[ $field( 'singleproduct' ) ],
				'... on GfFieldWithBasePriceSetting { price formattedPrice }',
				[
					'price'          => null,
					'formattedPrice' => null,
				],
			],
			'choice values'                      => [
				[ $field( 'select', [ 'enableChoiceValue' => true ] ) ],
				'... on GfFieldWithChoicesSetting { hasChoiceValue }',
				[ 'hasChoiceValue' => true ],
			],
			'select all'                         => [
				[ $field( 'checkbox', [ 'enableSelectAll' => true ] ) ],
				'... on GfFieldWithSelectAllChoicesSetting { hasSelectAll }',
				[ 'hasSelectAll' => true ],
			],
			'other choice'                       => [
				[ $field( 'radio', [ 'enableOtherChoice' => true ] ) ],
				'... on GfFieldWithOtherChoiceSetting { hasOtherChoice }',
				[ 'hasOtherChoice' => true ],
			],
			'enhanced UI'                        => [
				[ $field( 'select', [ 'enableEnhancedUI' => true ] ) ],
				'... on GfFieldWithEnhancedUISetting { hasEnhancedUI }',
				[ 'hasEnhancedUI' => true ],
			],
			'date input type and format'         => [
				[
					$field(
						'date',
						[
							'dateType'         => 'datedropdown',
							'calendarIconType' => 'calendar',
							'dateFormat'       => 'dmy_dot',
						]
					),
				],
				'... on GfFieldWithDateInputTypeSetting { dateType calendarIconType } ... on GfFieldWithDateFormatSetting { dateFormat }',
				[
					'dateType'         => 'DROPDOWN',
					'calendarIconType' => 'CALENDAR',
					'dateFormat'       => 'DMY_DOT',
				],
			],
			'range'                              => [
				[
					$field(
						'number',
						[
							'rangeMin' => '1.5',
							'rangeMax' => '10.5',
						]
					),
				],
				'... on GfFieldWithRangeSetting { rangeMin rangeMax }',
				[
					'rangeMin' => 1.5,
					'rangeMax' => 10.5,
				],
			],
			'range, decimal comma'               => [
				[
					$field(
						'number',
						[
							'numberFormat' => 'decimal_comma',
							'rangeMin'     => '1,5',
							'rangeMax'     => '10,5',
						]
					),
				],
				'... on GfFieldWithRangeSetting { rangeMin rangeMax }',
				[
					'rangeMin' => 1.5,
					'rangeMax' => 10.5,
				],
			],
			'range, not numeric'                 => [
				[
					$field(
						'number',
						[
							'rangeMin' => 'low',
							'rangeMax' => 'high',
						]
					),
				],
				'... on GfFieldWithRangeSetting { rangeMin rangeMax }',
				[
					'rangeMin' => null,
					'rangeMax' => null,
				],
			],
			'number format'                      => [
				[ $field( 'number', [ 'numberFormat' => 'currency' ] ) ],
				'... on GfFieldWithNumberFormatSetting { numberFormat }',
				[ 'numberFormat' => 'CURRENCY' ],
			],
			'time format'                        => [
				[ $field( 'time', [ 'timeFormat' => '24' ] ) ],
				'... on GfFieldWithTimeFormatSetting { timeFormat }',
				[ 'timeFormat' => 'H24' ],
			],
			'captcha settings'                   => [
				[
					$field(
						'captcha',
						[
							'captchaType'  => 'math',
							'captchaTheme' => 'dark',
							'captchaBadge' => 'inline',
						]
					),
				],
				'... on GfFieldWithCaptchaTypeSetting { captchaType isInvisible siteKey } ... on GfFieldWithCaptchaThemeSetting { captchaTheme } ... on GfFieldWithCaptchaBadgeSetting { captchaBadgePosition }',
				[
					'captchaType'          => 'MATH',
					'isInvisible'          => null,
					'siteKey'              => null,
					'captchaTheme'         => 'DARK',
					'captchaBadgePosition' => 'INLINE',
				],
			],
			'post categories'                    => [
				[
					$field(
						'post_category',
						[
							'inputType'            => 'select',
							'displayAllCategories' => true,
							'categoryInitialItem'  => 'Pick one',
						]
					),
				],
				'... on GfFieldWithPostCategoryCheckboxSetting { hasAllCategories } ... on GfFieldWithPostCategoryInitialItemSetting { dropdownPlaceholder }',
				[
					'hasAllCategories'    => true,
					'dropdownPlaceholder' => 'Pick one',
				],
			],
			'post categories, unset'             => [
				[ $field( 'post_category', [ 'inputType' => 'select' ] ) ],
				'... on GfFieldWithPostCategoryCheckboxSetting { hasAllCategories } ... on GfFieldWithPostCategoryInitialItemSetting { dropdownPlaceholder }',
				[
					'hasAllCategories'    => false,
					'dropdownPlaceholder' => null,
				],
			],
			'post custom field'                  => [
				[
					$field(
						'post_custom_field',
						[
							'inputType'           => 'text',
							'postCustomFieldName' => 'meta_key',
						]
					),
				],
				'... on GfFieldWithPostCustomFieldSetting { postMetaFieldName }',
				[ 'postMetaFieldName' => 'meta_key' ],
			],
			'post custom field, unset'           => [
				[ $field( 'post_custom_field', [ 'inputType' => 'text' ] ) ],
				'... on GfFieldWithPostCustomFieldSetting { postMetaFieldName }',
				[ 'postMetaFieldName' => null ],
			],
			'connected product field, unset'     => [
				[ $field( 'option', [ 'inputType' => 'select' ] ) ],
				'... on GfFieldWithProductFieldSetting { connectedProductField { databaseId } }',
				[ 'connectedProductField' => null ],
			],
			'password'                           => [
				[
					$field(
						'password',
						[
							'passwordStrengthEnabled'   => true,
							'minPasswordStrength'       => 'good',
							'passwordVisibilityEnabled' => true,
						]
					),
				],
				'... on GfFieldWithPasswordStrengthSetting { hasPasswordStrengthIndicator minPasswordStrength } ... on GfFieldWithPasswordVisibilitySetting { hasPasswordVisibilityToggle }',
				[
					'hasPasswordStrengthIndicator' => true,
					'minPasswordStrength'          => 'GOOD',
					'hasPasswordVisibilityToggle'  => true,
				],
			],
			'password, defaults'                 => [
				[ $field( 'password' ) ],
				'... on GfFieldWithPasswordStrengthSetting { hasPasswordStrengthIndicator minPasswordStrength } ... on GfFieldWithPasswordVisibilitySetting { hasPasswordVisibilityToggle }',
				[
					'hasPasswordStrengthIndicator' => false,
					'minPasswordStrength'          => null,
					'hasPasswordVisibilityToggle'  => false,
				],
			],
			'password autocomplete'              => [
				[
					$field(
						'password',
						[
							'enableAutocomplete' => true,
							'inputs'             => [
								[
									'id'    => '1',
									'label' => 'Enter Password',
									'autocompleteAttribute' => 'new-password',
								],
								[
									'id'    => '1.2',
									'label' => 'Confirm Password',
								],
							],
						]
					),
				],
				'... on PasswordField { hasAutocomplete inputs { ... on PasswordInputProperty { autocompleteAttribute } } }',
				[
					'hasAutocomplete' => true,
					'inputs'          => [
						[ 'autocompleteAttribute' => 'new-password' ],
						[ 'autocompleteAttribute' => null ],
					],
				],
				'3.1.3',
			],
			'choice layout, columns'             => [
				[
					$field(
						'radio',
						[
							'choices'          => $choices,
							'choiceAlignment'  => 'columns',
							'displayColumns'   => '3',
							'displayAlignment' => 'vertical',
						]
					),
				],
				'... on GfFieldWithDisplayChoicesColumnsSetting { choiceAlignment displayAlignment displayColumns }',
				[
					'choiceAlignment'  => 'COLUMNS',
					'displayAlignment' => 'VERTICAL',
					'displayColumns'   => 3,
				],
			],
			'choice layout, 2.9 columns'         => [
				[
					$field(
						'radio',
						[
							'choices'                => $choices,
							'enableDisplayInColumns' => true,
							'displayColumns'         => '2',
						]
					),
				],
				'... on GfFieldWithDisplayChoicesColumnsSetting { choiceAlignment displayColumns }',
				[
					'choiceAlignment' => 'COLUMNS',
					'displayColumns'  => 2,
				],
			],
			'choice layout, horizontal'          => [
				[
					$field(
						'checkbox',
						[
							'choices'         => $choices,
							'inputs'          => [
								[
									'id'    => '1.1',
									'label' => 'One',
								],
								[
									'id'    => '1.2',
									'label' => 'Two',
								],
							],
							'choiceAlignment' => 'horizontal',
						]
					),
				],
				'... on GfFieldWithDisplayChoicesColumnsSetting { choiceAlignment displayColumns }',
				[
					'choiceAlignment' => 'HORIZONTAL',
					'displayColumns'  => null,
				],
			],
			'choice layout, default'             => [
				[ $field( 'radio', [ 'choices' => $choices ] ) ],
				'... on GfFieldWithDisplayChoicesColumnsSetting { choiceAlignment }',
				[ 'choiceAlignment' => 'VERTICAL' ],
			],
		];
	}

	/**
	 * Tests the Multiple Choice and Image Choice fields.
	 */
	public function testMultipleAndImageChoiceFields(): void {
		$attachment_id = self::factory()->attachment->create_object(
			[
				'file'           => 'choice.jpg',
				'post_mime_type' => 'image/jpeg',
			]
		);

		$choices = [
			[
				'text'  => 'One',
				'value' => 'one',
				'key'   => 'k1',
			],
			[
				'text'  => 'Two',
				'value' => 'two',
				'key'   => 'k2',
			],
		];

		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'                => 1,
						'type'              => 'multi_choice',
						'label'             => 'No input type or choice limit',
						'choices'           => [
							$choices[0],
							array_merge( $choices[1], [ 'isOtherChoice' => true ] ),
						],
						'enableOtherChoice' => true,
					],
					[
						'id'              => 2,
						'type'            => 'multi_choice',
						'inputType'       => 'checkbox',
						'label'           => 'Range',
						'choices'         => $choices,
						'inputs'          => [
							[
								'id'    => '2.1',
								'label' => 'One',
								'key'   => 'k1',
							],
							[
								'id'    => '2.2',
								'label' => 'Two',
								'key'   => 'k2',
							],
						],
						'choiceLimit'     => 'range',
						'choiceLimitMin'  => '1',
						'choiceLimitMax'  => '2',
						'enableSelectAll' => true,
						'selectAllText'   => 'Everything',
					],
					[
						'id'                         => 3,
						'type'                       => 'image_choice',
						'inputType'                  => 'radio',
						'label'                      => 'Images',
						'choices'                    => [
							[
								'text'          => 'Image',
								'value'         => 'image',
								'attachment_id' => $attachment_id,
								'file_url'      => 'https://example.com/choice.jpg',
							],
						],
						'imageChoiceLabelVisibility' => 'hide',
					],
				],
			]
		);

		$data = $this->query_form(
			$form_id,
			'formFields {
				nodes {
					databaseId
					__typename
					inputType
					... on GfFieldWithChoiceMinMaxSetting { choiceLimit choiceLimitMin choiceLimitMax choiceLimitNumber }
					... on GfFieldWithSelectAllTextSetting { selectAllText }
					... on GfFieldWithSelectAllChoicesSetting { hasSelectAll }
					... on GfFieldWithOtherChoiceSetting { hasOtherChoice }
					... on GfFieldWithImageChoiceUiShowLabelSetting { choiceLabelVisibility }
					... on GfFieldWithChoices {
						choices {
							... on GfFieldChoiceWithChoicesSetting { key }
							... on GfFieldChoiceWithOtherChoiceSetting { isOtherChoice }
							... on GfFieldChoiceWithImageChoiceSetting { imageDatabaseId imageUrl image { databaseId } }
						}
					}
				}
			}'
		);

		$nodes = array_column( $data['formFields']['nodes'], null, 'databaseId' );

		$this->assertSame( 'MultiChoiceRadioField', $nodes[1]['__typename'] );
		$this->assertSame( 'RADIO', $nodes[1]['inputType'] );
		$this->assertSame( 'SINGLE', $nodes[1]['choiceLimit'] );
		$this->assertSame( 'k1', $nodes[1]['choices'][0]['key'] );
		$this->assertTrue( $nodes[1]['hasOtherChoice'] );
		$this->assertTrue( $nodes[1]['choices'][1]['isOtherChoice'] );
		$this->assertArrayNotHasKey( 'hasSelectAll', $nodes[1] );

		$this->assertSame( 'MultiChoiceCheckboxField', $nodes[2]['__typename'] );
		$this->assertSame( 'CHECKBOX', $nodes[2]['inputType'] );
		$this->assertSame( 'RANGE', $nodes[2]['choiceLimit'] );
		$this->assertSame( 1, $nodes[2]['choiceLimitMin'] );
		$this->assertSame( 2, $nodes[2]['choiceLimitMax'] );
		$this->assertNull( $nodes[2]['choiceLimitNumber'] );
		$this->assertSame( 'Everything', $nodes[2]['selectAllText'] );
		$this->assertTrue( $nodes[2]['hasSelectAll'] );
		$this->assertArrayNotHasKey( 'hasOtherChoice', $nodes[2] );

		$this->assertSame( 'ImageChoiceRadioField', $nodes[3]['__typename'] );
		$this->assertSame( 'HIDE', $nodes[3]['choiceLabelVisibility'] );
		$this->assertSame( $attachment_id, $nodes[3]['choices'][0]['imageDatabaseId'] );
		$this->assertSame( 'https://example.com/choice.jpg', $nodes[3]['choices'][0]['imageUrl'] );
		$this->assertSame( $attachment_id, $nodes[3]['choices'][0]['image']['databaseId'] );
	}

	/**
	 * Tests that reCAPTCHA fields resolve the site key and type from the Gravity Forms settings.
	 */
	public function testRecaptchaSettings(): void {
		update_option( 'rg_gforms_captcha_public_key', 'site-key' );
		update_option( 'rg_gforms_captcha_type', 'invisible' );

		// The form editor saves reCAPTCHA fields without a `captchaType`.
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'    => 1,
						'type'  => 'captcha',
						'label' => 'CAPTCHA',
					],
				],
			]
		);

		$data = $this->query_form( $form_id, 'formFields { nodes { ... on GfFieldWithCaptchaTypeSetting { isInvisible siteKey } } }' );

		delete_option( 'rg_gforms_captcha_public_key' );
		delete_option( 'rg_gforms_captcha_type' );

		$this->assertSame(
			[
				'isInvisible' => true,
				'siteKey'     => 'site-key',
			],
			$data['formFields']['nodes'][0]
		);
	}

	/**
	 * Tests that address, email and name fields, which set autocomplete per input, don't get `autocompleteAttribute`.
	 *
	 * @param string $type_name The GraphQL form field type.
	 * @param bool   $expected  Whether the type should have the field.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'autocompleteAttributeProvider' )]
	public function testAutocompleteAttributeIsOnlyOnFieldsWithoutInputs( string $type_name, bool $expected ): void {
		$query = '
			query( $name: String! ) {
				__type( name: $name ) {
					fields {
						name
					}
				}
			}
		';

		$actual = $this->graphql(
			[
				'query'     => $query,
				'variables' => [ 'name' => $type_name ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( $expected, in_array( 'autocompleteAttribute', array_column( $actual['data']['__type']['fields'], 'name' ), true ) );
	}

	/**
	 * Data provider for testAutocompleteAttributeIsOnlyOnFieldsWithoutInputs().
	 *
	 * @return array<string,array{0:string,1:bool}>
	 */
	public static function autocompleteAttributeProvider(): array {
		return [
			'text'    => [ 'TextField', true ],
			'phone'   => [ 'PhoneField', true ],
			'address' => [ 'AddressField', false ],
			'email'   => [ 'EmailField', false ],
			'name'    => [ 'NameField', false ],
		];
	}
}
