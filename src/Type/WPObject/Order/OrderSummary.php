<?php
/**
 * GraphQL Object Type - Gravity Forms Entry Order
 *
 * @see https://docs.gravityforms.com/confirmation/
 *
 * @package WPGraphQL\GF\Type\WPObject\Order
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Order;

use WPGraphQL\GF\Type\Enum\CurrencyEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - OrderSummary
 */
final class OrderSummary extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfOrderSummary';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The entry order information.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'currency' => [
				'type'        => CurrencyEnum::get_type_name(),
				'description' => static fn () => __( 'The currency used for the order', 'wp-graphql-gravity-forms' ),
			],
			'items'    => [
				'type'        => [ 'list_of' => OrderItem::get_type_name() ],
				'description' => static fn () => __( 'The order item details.', 'wp-graphql-gravity-forms' ),
			],
			'subtotal' => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The order subtotal.', 'wp-graphql-gravity-forms' ),
			],
			'total'    => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The order total', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
