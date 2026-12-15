<?php
/**
 * GraphQL Interface for a FormField with the `choice_min_max_setting` setting.
 *
 * @package WPGraphQL\GF\Type\WPInterface\FieldSetting
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\FormFieldChoiceLimitEnum;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - FieldWithChoiceMinMax
 */
final class FieldWithChoiceMinMax extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'choice_min_max_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithChoiceMinMaxSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'choiceLimit'       => [
				'type'        => FormFieldChoiceLimitEnum::get_type_name(),
				'description' => static fn () => __( 'How many choices can be selected.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => Utils::get_supported_enum_value( FormFieldChoiceLimitEnum::get_type_name(), ! empty( $source->choiceLimit ) ? $source->choiceLimit : FormFieldChoiceLimitEnum::SINGLE ),
			],
			'choiceLimitMax'    => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The maximum number of choices that can be selected, when `choiceLimit` is `RANGE`.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?int => isset( $source->choiceLimitMax ) && is_numeric( $source->choiceLimitMax ) ? (int) $source->choiceLimitMax : null,
			],
			'choiceLimitMin'    => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The minimum number of choices that must be selected, when `choiceLimit` is `RANGE`.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?int => isset( $source->choiceLimitMin ) && is_numeric( $source->choiceLimitMin ) ? (int) $source->choiceLimitMin : null,
			],
			'choiceLimitNumber' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The number of choices that must be selected, when `choiceLimit` is `EXACTLY`.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?int => isset( $source->choiceLimitNumber ) && is_numeric( $source->choiceLimitNumber ) ? (int) $source->choiceLimitNumber : null,
			],
		];
	}
}
