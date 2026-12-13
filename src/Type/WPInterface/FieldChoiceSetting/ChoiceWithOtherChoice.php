<?php
/**
 * GraphQL Interface for a FormField with the `other_choice_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldChoiceSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting;

use GF_Field;
use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\AbstractFieldChoiceSetting;

/**
 * Class - ChoiceWithOtherChoice
 */
class ChoiceWithOtherChoice extends AbstractFieldChoiceSetting {
	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'GfFieldChoiceWithOtherChoiceSetting';

	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'other_choice_setting';

	/**
	 * {@inheritDoc}
	 */
	public static function register_hooks(): void {
		add_filter( 'graphql_gf_form_field_setting_choice_fields', [ self::class, 'add_fields_to_child_type' ], 10, 5 );

		parent::register_hooks();
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_fields(): array {
		return [
			'isOtherChoice' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Indicates the radio button item is the “Other” choice.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * Registers a GraphQL field to the GraphQL type that implements this interface.
	 *
	 * @param array<string,array<string,mixed>> $fields An array of GraphQL field configs.
	 * @param string                            $choice_name The name of the choice type.
	 * @param \GF_Field                         $field The Gravity Forms Field object.
	 * @param string[]                          $settings The `form_editor_field_settings()` keys.
	 * @param string[]                          $interfaces The list of interfaces for the GraphQL type.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function add_fields_to_child_type( array $fields, string $choice_name, GF_Field $field, array $settings, array $interfaces ): array {
		if (
			! in_array( self::get_type_name(), $interfaces, true ) ||
			'quiz' === $field->type
		) {
			return $fields;
		}

		$fields['isOtherChoice'] = [
			'type'        => 'Boolean',
			'description' => static fn () => __( 'Indicates the radio button item is the “Other” choice.', 'wp-graphql-gravity-forms' ),
		];

		return $fields;
	}
}
