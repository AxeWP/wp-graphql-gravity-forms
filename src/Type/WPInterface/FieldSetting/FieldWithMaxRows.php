<?php
/**
 * GraphQL Interface for a FormField with the `maxrows_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithMaxRows
 */
final class FieldWithMaxRows extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'maxrows_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithMaxRowsSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'maxRows' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The maximum number of rows the user can add to the field.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
