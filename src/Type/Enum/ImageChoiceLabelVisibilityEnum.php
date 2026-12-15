<?php
/**
 * Enum Type - ImageChoiceLabelVisibilityEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - ImageChoiceLabelVisibilityEnum
 */
final class ImageChoiceLabelVisibilityEnum extends EnumType {
	// Individual elements.
	public const HIDE = 'hide';
	public const SHOW = 'show';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ImageChoiceLabelVisibilityEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Whether the labels of image choices are displayed.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'HIDE' => [
				'description' => static fn () => __( 'The labels are hidden.', 'wp-graphql-gravity-forms' ),
				'value'       => self::HIDE,
			],
			'SHOW' => [
				'description' => static fn () => __( 'The labels are displayed.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SHOW,
			],
		];
	}
}
