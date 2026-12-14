<?php
/**
 * GraphQL Object Type - Gravity Forms Entry Order Item
 *
 * @package WPGraphQL\GF\Type\WPObject\Order
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Order;

use GraphQL\Executor\Promise\Adapter\SyncPromise;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Loader\FormFieldsLoader;
use WPGraphQL\GF\Model\FormField as FormFieldModel;
use WPGraphQL\GF\Type\Enum\CurrencyEnum;
use WPGraphQL\GF\Type\WPInterface\FormField;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - OrderItem
 */
final class OrderItem extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfOrderItem';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The entry order item.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'section'            => [
				'type'        => 'String',
				'description' => static fn () => __( 'The section this order item belongs to.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => $source['belongs_to'] ?? null,
			],
			'currency'           => [
				'type'        => CurrencyEnum::get_type_name(),
				'description' => static fn () => __( 'The currency used for the order item', 'wp-graphql-gravity-forms' ),
			],
			'description'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'The item description', 'wp-graphql-gravity-forms' ),
			],
			'isDiscount'         => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this is a discount item', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['is_discount'] ),
			],
			'isLineItem'         => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this is a line item', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['is_line_item'] ),
			],
			'isRecurring'        => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this is a recurring item', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['is_recurring'] ),
			],
			'isSetupFee'         => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this is a setup fee', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['is_setup'] ),
			],
			'isShipping'         => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this is a shipping fee', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['is_shipping'] ),
			],
			'isTrial'            => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this is a trial item', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['is_trial'] ),
			],
			'name'               => [
				'type'        => 'String',
				'description' => static fn () => __( 'The item name', 'wp-graphql-gravity-forms' ),
			],
			'options'            => [
				'type'        => [ 'list_of' => OrderItemOption::get_type_name() ],
				'description' => static fn () => __( 'The item options', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source ) {
					if ( empty( $source['options'] ) ) {
						return null;
					}

					return array_map( static fn ( $option ) => array_merge( $option, [ 'gf_entry' => $source['gf_entry'] ?? null ] ), $source['options'] );
				},
			],
			'price'              => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The item price', 'wp-graphql-gravity-forms' ),
			],
			'quantity'           => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The item quantity', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => isset( $source['quantity'] ) ? (float) $source['quantity'] : null,
			],
			'subtotal'           => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The item subtotal', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => isset( $source['sub_total'] ) ? (float) $source['sub_total'] : null,
			],
			'connectedFormField' => [
				'type'        => FormField::get_type_name(),
				'description' => static fn () => __( 'The form field that the order item is connected to', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					if ( ! isset( $source['gf_entry'] ) || empty( $source['id'] ) ) {
						return null;
					}

					return self::resolve_connected_form_field( $source['gf_entry'], (int) $source['id'], $context );
				},
			],
		];
	}

	/**
	 * Resolves the form field connected to an order item or option.
	 *
	 * @param \WPGraphQL\GF\Model\SubmittedEntry|\WPGraphQL\GF\Model\DraftEntry $entry    The entry the order belongs to.
	 * @param int                                                               $field_id The form field ID.
	 * @param \WPGraphQL\AppContext                                             $context  The AppContext object.
	 */
	public static function resolve_connected_form_field( $entry, int $field_id, AppContext $context ): ?SyncPromise {
		$id_for_loader = FormFieldsLoader::prepare_loader_id( (int) $entry->formDatabaseId, $field_id );

		return $context->get_loader( FormFieldsLoader::$name )->load_deferred( $id_for_loader )?->then(
			static fn ( $field ) => $field instanceof FormFieldModel ? $field->with_entry( $entry ) : null
		);
	}
}
