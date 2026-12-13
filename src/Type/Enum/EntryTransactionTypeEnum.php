<?php
/**
 * Enum Type - EntryTransactionTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   0.13.5
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

/**
 * Class - EntryTransactionTypeEnum
 */
class EntryTransactionTypeEnum extends AbstractEnum {
	// Individual elements.
	public const PAYMENT      = 1;
	public const SUBSCRIPTION = 2;

	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'EntryTransactionTypeEnum';

	/**
	 * {@inheritDoc}
	 */
	public static function get_description(): string {
		return __( 'The type of payment transaction for the entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_values(): array {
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
