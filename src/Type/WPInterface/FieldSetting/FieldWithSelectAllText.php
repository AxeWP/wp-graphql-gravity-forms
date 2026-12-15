<?php
/**
 * GraphQL Interface for a FormField with the `select_all_text_setting` setting.
 *
 * @package WPGraphQL\GF\Type\WPInterface\FieldSetting
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithSelectAllText
 */
final class FieldWithSelectAllText extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'select_all_text_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithSelectAllTextSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'selectAllText' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The label of the "Select All" choice. Used when `hasSelectAll` is true and `choiceLimit` is `UNLIMITED` or `RANGE`.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => ! empty( $source->selectAllText ) ? (string) $source->selectAllText : null,
			],
		];
	}
}
