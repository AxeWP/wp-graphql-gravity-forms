<?php
/**
 * GraphQL Object Type - Gravity Forms Entry Order Item option.
 *
 * @package WPGraphQL\GF\Type\WPObject\Order
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Order;

use WPGraphQL\AppContext;
use WPGraphQL\GF\Type\WPInterface\FormField;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - OrderItemOption
 */
final class OrderItemOption extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfOrderItemOption';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'An option on an Order item.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'connectedFormField' => [
				'type'        => FormField::get_type_name(),
				'description' => static fn () => __( 'The form field that the order item is connected to', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					if ( ! isset( $source['gf_entry'] ) || empty( $source['id'] ) ) {
						return null;
					}

					return OrderItem::resolve_connected_form_field( $source['gf_entry'], (int) $source['id'], $context );
				},
			],
			'fieldLabel'         => [
				'type'        => 'String',
				'description' => static fn () => __( 'The option\'s field label.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => $source['field_label'] ?? null,
			],
			'name'               => [
				'type'        => 'String',
				'description' => static fn () => __( 'The option name.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => $source['option_name'] ?? null,
			],
			'optionLabel'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'The option label.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => $source['option_label'] ?? null,
			],
			'price'              => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The option price.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => $source['price'] ?? null,
			],
		];
	}
}
