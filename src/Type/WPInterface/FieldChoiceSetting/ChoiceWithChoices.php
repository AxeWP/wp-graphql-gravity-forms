<?php
/**
 * GraphQL Interface for a FormField with the `choices_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldChoiceSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting;

use GFCommon;
use GF_Field;
use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\AbstractFieldChoiceSetting;

/**
 * Class - ChoiceWithChoices
 */
final class ChoiceWithChoices extends AbstractFieldChoiceSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'choices_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldChoiceWithChoicesSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function init(): void {
		add_filter( 'graphql_gf_form_field_setting_choice_fields', [ $this, 'add_fields_to_child_type' ], 10, 5 );

		parent::init();
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'key'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'The unique key of the choice. Links checkbox choices to their inputs.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => ! empty( $source['key'] ) ? (string) $source['key'] : null,
			],
			'isSelected' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Determines if this choice should be selected by default when displayed. The value true will select the choice, whereas false will display it unselected.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * Registers a GraphQL field to the GraphQL type that implements this interface.
	 *
	 * @internal called by `graphql_gf_form_field_setting_choice_fields`
	 *
	 * @param array<string,array<string,mixed>> $fields An array of GraphQL field configs.
	 * @param string                            $choice_name The name of the choice type.
	 * @param \GF_Field                         $field The Gravity Forms Field object.
	 * @param string[]                          $settings The `form_editor_field_settings()` keys.
	 * @param string[]                          $interfaces The list of interfaces for the GraphQL type.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public function add_fields_to_child_type( array $fields, string $choice_name, GF_Field $field, array $settings, array $interfaces ): array {
		if (
			! in_array( self::get_type_name(), $interfaces, true ) ||
			( empty( $field->enablePrice ) && ! in_array( $field->type, [ 'product', 'quantity', 'option', 'shipping' ], true ) )
		) {
			return $fields;
		}

		$fields['price']          = [
			'type'        => 'Float',
			'description' => static fn () => __( 'The price associated with the choice.', 'wp-graphql-gravity-forms' ),
			'resolve'     => static fn ( $source ) => ! empty( $source['price'] ) ? (float) GFCommon::to_number( $source['price'] ) : null,
		];
		$fields['formattedPrice'] = [
			'type'        => 'String',
			'description' => static fn () => __( 'The price associated with the choice.', 'wp-graphql-gravity-forms' ),
			'resolve'     => static fn ( $source ) => ! empty( $source['price'] ) ? $source['price'] : null,
		];

		return $fields;
	}
}
