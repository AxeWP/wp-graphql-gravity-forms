<?php
/**
 * GraphQL Interface for a FormField with the `textarea_height_setting` setting.
 *
 * @package WPGraphQL\GF\Type\WPInterface\FieldSetting
 * @since   0.13.5
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\FormFieldSizeEnum;

/**
 * Class - FieldWithTextareaHeight
 */
final class FieldWithTextareaHeight extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'textarea_height_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithTextareaHeightSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'textareaHeight' => [
				'type'        => FormFieldSizeEnum::get_type_name(),
				'description' => static fn () => __( 'The height of the textarea.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source ): ?string {
					// Older forms, and Post fields saved in the form editor, still store the height in `size`.
					if ( ! empty( $source->textareaHeight ) ) {
						return $source->textareaHeight;
					}

					return ! empty( $source->size ) ? $source->size : null;
				},
			],
		];
	}
}
