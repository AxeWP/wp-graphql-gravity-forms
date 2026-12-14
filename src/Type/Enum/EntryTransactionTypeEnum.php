<?php
/**
 * Enum Type - EntryTransactionTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   0.13.5
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - EntryTransactionTypeEnum
 */
final class EntryTransactionTypeEnum extends EnumType {
	// Individual elements.
	public const PAYMENT      = 1;
	public const SUBSCRIPTION = 2;

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'EntryTransactionTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The type of payment transaction for the entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'PAYMENT'      => [
				'description' => static fn () => __( 'A one-time payment.', 'wp-graphql-gravity-forms' ),
				'value'       => self::PAYMENT,
			],
			'SUBSCRIPTION' => [
				'description' => static fn () => __( 'A subscription.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SUBSCRIPTION,
			],
		];
	}
}
