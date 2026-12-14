<?php
/**
 * Enum Type - ChainedSelectFieldAlignmentEnum
 *
 * @package WPGraphQL\GF\Extensions\GFChainedSelects\Type\Enum
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFChainedSelects\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - ChainedSelectFieldAlignmentEnum
 */
final class ChainedSelectFieldAlignmentEnum extends EnumType {
	// Individual elements.
	public const HORIZONTAL = 'horizontal';
	public const VERTICAL   = 'vertical';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ChainedSelectFieldAlignmentEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Alignment of the dropdown fields.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'HORIZONTAL' => [
				'description' => static fn () => __( 'Horizontal alignment (in a row).', 'wp-graphql-gravity-forms' ),
				'value'       => self::HORIZONTAL,
			],
			'VERTICAL'   => [
				'description' => static fn () => __( 'Vertical alignment (in a column).', 'wp-graphql-gravity-forms' ),
				'value'       => self::VERTICAL,
			],
		];
	}
}
