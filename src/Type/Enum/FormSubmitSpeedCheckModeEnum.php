<?php
/**
 * Enum Type - FormSubmitSpeedCheckModeEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormSubmitSpeedCheckModeEnum
 */
final class FormSubmitSpeedCheckModeEnum extends EnumType {
	// Individual elements.
	public const NORMAL = 'normal';
	public const STRICT = 'strict';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormSubmitSpeedCheckModeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'How strictly the submission speed check is applied.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'NORMAL' => [
				'description' => static fn () => __( 'At least one recorded submission speed must meet the threshold.', 'wp-graphql-gravity-forms' ),
				'value'       => self::NORMAL,
			],
			'STRICT' => [
				'description' => static fn () => __( 'Every recorded submission speed must meet the threshold.', 'wp-graphql-gravity-forms' ),
				'value'       => self::STRICT,
			],
		];
	}
}
