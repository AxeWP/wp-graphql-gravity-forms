<?php
/**
 * Enum Type - ConditionalLogicLogicTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - ConditionalLogicLogicTypeEnum
 */
final class ConditionalLogicLogicTypeEnum extends EnumType {
	// Individual elements.
	public const ALL = 'all';
	public const ANY = 'any';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ConditionalLogicLogicTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Determines how to the rules should be evaluated.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ALL' => [
				'description' => static fn () => __( 'Evaulate all logic rules.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ALL,
			],
			'ANY' => [
				'description' => static fn () => __( 'Evaluate any logic rule.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ANY,
			],
		];
	}
}
