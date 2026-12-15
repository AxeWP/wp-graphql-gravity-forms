<?php
/**
 * Enum Type - FormFieldChoiceAlignmentEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormFieldChoiceAlignmentEnum
 */
final class FormFieldChoiceAlignmentEnum extends EnumType {
	// Individual elements.
	public const COLUMNS    = 'columns';
	public const HORIZONTAL = 'horizontal';
	public const VERTICAL   = 'vertical';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldChoiceAlignmentEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'How the choices of a field are laid out.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'COLUMNS'    => [
				'description' => static fn () => __( 'In columns. See `displayColumns` and `displayAlignment`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::COLUMNS,
			],
			'HORIZONTAL' => [
				'description' => static fn () => __( 'In a row.', 'wp-graphql-gravity-forms' ),
				'value'       => self::HORIZONTAL,
			],
			'VERTICAL'   => [
				'description' => static fn () => __( 'In a list.', 'wp-graphql-gravity-forms' ),
				'value'       => self::VERTICAL,
			],
		];
	}
}
