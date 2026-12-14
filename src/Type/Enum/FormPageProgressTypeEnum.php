<?php
/**
 * Enum Type - FormPageProgressTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormPageProgressTypeEnum
 */
final class FormPageProgressTypeEnum extends EnumType {
	// Individual elements.
	public const PERCENTAGE = 'percentage';
	public const STEPS      = 'steps';
	public const NONE       = 'none';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormPageProgressTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of page progress indicator to be displayed.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'PERCENTAGE' => [
				'description' => static fn () => __( 'Show page progress indicator as a percentage.', 'wp-graphql-gravity-forms' ),
				'value'       => self::PERCENTAGE,
			],
			'STEPS'      => [
				'description' => static fn () => __( 'Show page progress indicator as steps.', 'wp-graphql-gravity-forms' ),
				'value'       => self::STEPS,
			],
			'NONE'       => [
				'description' => static fn () => __( "Don't show a page progress indicator.", 'wp-graphql-gravity-forms' ),
				'value'       => self::NONE,
			],
		];
	}
}
