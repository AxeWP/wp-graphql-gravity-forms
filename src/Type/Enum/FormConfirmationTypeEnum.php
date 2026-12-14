<?php
/**
 * Enum Type - FormConfirmationTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormConfirmationTypeEnum
 */
final class FormConfirmationTypeEnum extends EnumType {
	// Individual elements.
	public const MESSAGE  = 'message';
	public const PAGE     = 'page';
	public const REDIRECT = 'redirect';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormConfirmationTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of form confirmation to be used.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'MESSAGE'  => [
				'description' => static fn () => __( 'Use a confirmation "message".', 'wp-graphql-gravity-forms' ),
				'value'       => self::MESSAGE,
			],
			'PAGE'     => [
				'description' => static fn () => __( 'Use a redirect to a different WordPress "page".', 'wp-graphql-gravity-forms' ),
				'value'       => self::PAGE,
			],
			'REDIRECT' => [
				'description' => static fn () => __( 'Use a "redirect" to a given URL.', 'wp-graphql-gravity-forms' ),
				'value'       => self::REDIRECT,
			],
		];
	}
}
