<?php
/**
 * Enum Type - CaptchaFieldBadgePositionEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - CaptchaFieldBadgePositionEnum
 */
final class CaptchaFieldBadgePositionEnum extends EnumType {
	// Individual elements.
	public const BOTTOM_RIGHT = 'bottomright';
	public const BOTTOM_LEFT  = 'bottomleft';
	public const INLINE       = 'inline';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'CaptchaFieldBadgePositionEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The position to place the (invisible) reCaptcha badge.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'BOTTOM_LEFT'  => [
				'description' => static fn () => __( 'Bottom-left position.', 'wp-graphql-gravity-forms' ),
				'value'       => self::BOTTOM_LEFT,
			],
			'BOTTOM_RIGHT' => [
				'description' => static fn () => __( 'Bottom-right position.', 'wp-graphql-gravity-forms' ),
				'value'       => self::BOTTOM_RIGHT,
			],
			'INLINE'       => [
				'description' => static fn () => __( 'Inline position.', 'wp-graphql-gravity-forms' ),
				'value'       => self::INLINE,
			],
		];
	}
}
