<?php
/**
 * Enum Type - SubmissionConfirmationTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   0.11.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - SubmissionConfirmationTypeEnum
 */
final class SubmissionConfirmationTypeEnum extends EnumType {
	// Individual elements.
	public const MESSAGE  = 'message';
	public const REDIRECT = 'redirect';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'SubmissionConfirmationTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of confirmation returned by the submission.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'MESSAGE'  => [
				'description' => static fn () => __( 'A confirmation "message".', 'wp-graphql-gravity-forms' ),
				'value'       => self::MESSAGE,
			],
			'REDIRECT' => [
				'description' => static fn () => __( 'A "redirect" to a given URL.', 'wp-graphql-gravity-forms' ),
				'value'       => self::REDIRECT,
			],
		];
	}
}
