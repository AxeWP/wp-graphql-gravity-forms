<?php
/**
 * Enum Type - FormFieldChoiceColumnsAlignmentEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormFieldChoiceColumnsAlignmentEnum
 */
final class FormFieldChoiceColumnsAlignmentEnum extends EnumType {
	// Individual elements.
	public const HORIZONTAL = 'horizontal';
	public const VERTICAL   = 'vertical';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldChoiceColumnsAlignmentEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The order in which choices fill the columns.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'HORIZONTAL' => [
				'description' => static fn () => __( 'Left to right, then the next row.', 'wp-graphql-gravity-forms' ),
				'value'       => self::HORIZONTAL,
			],
			'VERTICAL'   => [
				'description' => static fn () => __( 'Top to bottom, then the next column.', 'wp-graphql-gravity-forms' ),
				'value'       => self::VERTICAL,
			],
		];
	}
}
