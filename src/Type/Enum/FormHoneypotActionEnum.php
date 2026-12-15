<?php
/**
 * Enum Type - FormHoneypotActionEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormHoneypotActionEnum
 */
final class FormHoneypotActionEnum extends EnumType {
	// Individual elements.
	public const ABORT = 'abort';
	public const SPAM  = 'spam';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormHoneypotActionEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'What happens when the honeypot catches a submission.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ABORT' => [
				'description' => static fn () => __( 'Do not create the entry. The user sees the confirmation.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ABORT,
			],
			'SPAM'  => [
				'description' => static fn () => __( 'Create the entry and mark it as spam.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SPAM,
			],
		];
	}
}
