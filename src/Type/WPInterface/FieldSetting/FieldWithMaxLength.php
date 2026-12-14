<?php
/**
 * GraphQL Interface for a FormField with the `maxlen_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithMaxLength
 */
final class FieldWithMaxLength extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'maxlen_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithMaxLengthSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'maxLength' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Specifies the maximum number of characters allowed in a text or textarea (paragraph) field.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $field ): ?int {
					return isset( $field->maxLength ) ? (int) $field->maxLength : null;
				},
			],
		];
	}
}
