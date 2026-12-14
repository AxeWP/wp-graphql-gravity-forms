<?php
/**
 * Enum Type - FormPageProgressStyleEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormPageProgressStyleEnum
 */
final class FormPageProgressStyleEnum extends EnumType {
	// Individual elements.
	public const BLUE    = 'blue';
	public const GRAY    = 'gray';
	public const GREEN   = 'green';
	public const ORANGE  = 'orange';
	public const RED     = 'red';
	public const SPRING  = 'spring';
	public const BLUES   = 'blues';
	public const RAINBOW = 'rainbow';
	public const CUSTOM  = 'custom';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormPageProgressStyleEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Style of progress bar.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'BLUE'    => [
				'description' => static fn () => __( 'Blue progress bar style.', 'wp-graphql-gravity-forms' ),
				'value'       => self::BLUE,
			],
			'GRAY'    => [
				'description' => static fn () => __( 'Gray progress bar style.', 'wp-graphql-gravity-forms' ),
				'value'       => self::GRAY,
			],
			'GREEN'   => [
				'description' => static fn () => __( 'Green progress bar style.', 'wp-graphql-gravity-forms' ),
				'value'       => self::GREEN,
			],
			'ORANGE'  => [
				'description' => static fn () => __( 'Orange progress bar style.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ORANGE,
			],
			'RED'     => [
				'description' => static fn () => __( 'Red progress bar style.', 'wp-graphql-gravity-forms' ),
				'value'       => self::RED,
			],
			'SPRING'  => [
				'description' => static fn () => __( 'Spring progress bar style.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SPRING,
			],
			'BLUES'   => [
				'description' => static fn () => __( 'Blues progress bar style.', 'wp-graphql-gravity-forms' ),
				'value'       => self::BLUES,
			],
			'RAINBOW' => [
				'description' => static fn () => __( 'Rainbow progress bar style.', 'wp-graphql-gravity-forms' ),
				'value'       => self::RAINBOW,
			],
			'CUSTOM'  => [
				'description' => static fn () => __( 'Custom progress bar style.', 'wp-graphql-gravity-forms' ),
				'value'       => self::CUSTOM,
			],
		];
	}
}
