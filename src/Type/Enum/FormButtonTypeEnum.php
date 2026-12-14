<?php
/**
 * Enum Type - FormButtonTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormButtonTypeEnum
 */
final class FormButtonTypeEnum extends EnumType {
	// Individual elements.
	public const TEXT  = 'text';
	public const IMAGE = 'image';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormButtonTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of button to be displayed. Default is TEXT.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'IMAGE' => [
				'description' => static fn () => __( 'Image button.', 'wp-graphql-gravity-forms' ),
				'value'       => self::IMAGE,
			],
			'TEXT'  => [
				'description' => static fn () => __( 'Text button (default).', 'wp-graphql-gravity-forms' ),
				'value'       => self::TEXT,
			],
		];
	}
}
