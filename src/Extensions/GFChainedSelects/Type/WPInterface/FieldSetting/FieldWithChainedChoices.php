<?php
/**
 * GraphQL Interface for a FormField with the `chained_choices_setting` setting.
 *
 * @package  WPGraphQL\GF\Extensions\GFChainedSelects\Type\WPInterface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFChainedSelects\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\WPInterface\FieldSetting\AbstractFieldSetting;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithChoices as FieldWithChoicesSetting;
use WPGraphQL\GF\Type\WPInterface\FieldWithChoices;
use WPGraphQL\GF\Type\WPInterface\FieldWithInputs;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

/**
 * Class - FieldWithChainedChoices
 */
final class FieldWithChainedChoices extends AbstractFieldSetting implements TypeWithInterfaces {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'chained_choices_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithChainedChoicesSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function init(): void {
		add_filter( 'graphql_gf_form_field_settings_with_choices', [ $this, 'add_setting' ], 10 );
		add_filter( 'graphql_gf_form_field_settings_with_inputs', [ $this, 'add_setting' ], 10 );

		parent::init();
	}

	/**
	 * {@inheritDoc}
	 *
	 * This setting is identical to `choices_setting`, so the fields are inherited from the `GfFieldWithChoicesSetting` interface.
	 */
	public function get_fields(): array {
		return [];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [
			FieldWithChoicesSetting::get_type_name(),
			FieldWithChoices::get_type_name(),
			FieldWithInputs::get_type_name(),
		];
	}

	/**
	 * Adds the `chained_choices_setting` setting to the list of settings that have the GraphQL choices field.
	 *
	 * @internal called by `graphql_gf_form_field_settings_with_choices` and `graphql_gf_form_field_settings_with_inputs`
	 *
	 * @param string[] $settings the GF Field settings.
	 *
	 * @return string[]
	 */
	public function add_setting( array $settings ): array {
		if ( ! in_array( self::$field_setting, $settings, true ) ) {
			$settings[] = self::$field_setting;
		}

		return $settings;
	}
}
