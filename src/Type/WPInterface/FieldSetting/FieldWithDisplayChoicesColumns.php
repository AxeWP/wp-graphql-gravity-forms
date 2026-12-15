<?php
/**
 * GraphQL Interface for a FormField with the `display_choices_columns_setting` setting.
 *
 * @package WPGraphQL\GF\Type\WPInterface\FieldSetting
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\FormFieldChoiceAlignmentEnum;
use WPGraphQL\GF\Type\Enum\FormFieldChoiceColumnsAlignmentEnum;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - FieldWithDisplayChoicesColumns
 */
final class FieldWithDisplayChoicesColumns extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'display_choices_columns_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithDisplayChoicesColumnsSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'choiceAlignment'  => [
				'type'        => FormFieldChoiceAlignmentEnum::get_type_name(),
				'description' => static fn () => __( 'How the choices are laid out.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => Utils::get_supported_enum_value( FormFieldChoiceAlignmentEnum::get_type_name(), $source->gfField->get_field_choice_alignment( $source->gfField ) ),
			],
			'displayAlignment' => [
				'type'        => FormFieldChoiceColumnsAlignmentEnum::get_type_name(),
				'description' => static fn () => __( 'The order in which choices fill the columns, when `choiceAlignment` is `COLUMNS`.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => Utils::get_supported_enum_value( FormFieldChoiceColumnsAlignmentEnum::get_type_name(), $source->displayAlignment ?? null ),
			],
			'displayColumns'   => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The number of columns (1-5), when `choiceAlignment` is `COLUMNS`.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?int => ! empty( $source->displayColumns ) ? absint( $source->displayColumns ) : null,
			],
		];
	}
}
