<?php
/**
 * GraphQL Interface for a FormField with the `prepopulate_field_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use GF_Field;

/**
 * Class - FieldWithPrepopulateField
 */
final class FieldWithPrepopulateField extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'prepopulate_field_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithPrepopulateFieldSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function init(): void {
		add_filter( 'graphql_gf_form_field_setting_fields', [ $this, 'add_fields_to_child_type' ], 10, 4 );

		parent::init();
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'canPrepopulate' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Determines if the field’s value can be pre-populated dynamically.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->allowsPrepopulate ),
			],
		];
	}

	/**
	 * Registers a GraphQL field to the GraphQL type that implements this interface.
	 *
	 * @internal called by `graphql_gf_form_field_setting_fields`
	 *
	 * @param array<string,array<string,mixed>> $fields An array of GraphQL field configs.
	 * @param \GF_Field                         $field The Gravity Forms Field object.
	 * @param string[]                          $settings The `form_editor_field_settings()` keys.
	 * @param string[]                          $interfaces The list of interfaces for the GraphQL type.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public function add_fields_to_child_type( array $fields, GF_Field $field, array $settings, array $interfaces ): array {
		// Bail early.
		if (
			! in_array( self::get_type_name(), $interfaces, true ) ||
			(
				'checkbox' !== $field->type &&
				( ! empty( $field->inputs ) || in_array( $field->inputType, [ 'email', 'time', 'password' ], true ) )
			)
		) {
			return $fields;
		}

		$fields['inputName'] = [
			'type'        => 'String',
			'description' => static fn () => __( 'Assigns a name to this field so that it can be populated dynamically via this input name. Only applicable when canPrepopulate is `true`.', 'wp-graphql-gravity-forms' ),
		];

		return $fields;
	}
}
