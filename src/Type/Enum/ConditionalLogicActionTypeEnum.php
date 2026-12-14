<?php
/**
 * Enum Type - ConditionalLogicActionTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - ConditionalLogicActionTypeEnum
 */
final class ConditionalLogicActionTypeEnum extends EnumType {
	// Individual elements.
	public const SHOW = 'show';
	public const HIDE = 'hide';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ConditionalLogicActionTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The type of action the conditional logic will perform.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'SHOW' => [
				'description' => static fn () => __( 'Image button.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SHOW,
			],
			'HIDE' => [
				'description' => static fn () => __( 'Text button (default).', 'wp-graphql-gravity-forms' ),
				'value'       => self::HIDE,
			],
		];
	}
}
