<?php
/**
 * Interface - Gravity Forms Entry.
 *
 * @package WPGraphQL\GF\Type\Interface
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface;

use GraphQL\Error\UserError;
use GraphQL\Type\Definition\ResolveInfo;
use GraphQLRelay\Relay;
use Gravity_Forms\Gravity_Forms\Orders\Factories\GF_Order_Factory;
use Gravity_Forms\Gravity_Forms\Orders\Items\GF_Order_Item;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Connection\FormFieldsConnection;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Type\Enum\EntryIdTypeEnum;
use WPGraphQL\GF\Type\WPObject\Order\OrderSummary;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithConnections;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Traits\TypeResolverTrait;

/**
 * Class - FormEntry
 */
final class Entry extends InterfaceType implements TypeWithConnections, TypeWithInterfaces {
	use TypeResolverTrait;

	/**
	 * Field registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $field_name = 'gfEntry';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfEntry';
	}

	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		parent::register();

		$this->register_field();
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_connections(): array {
		return [
			'formFields' => [
				'toType'         => FormField::get_type_name(),
				'connectionArgs' => FormFieldsConnection::get_connection_args(),
				'description'    => static fn () => __( 'The form fields associated with the entry.', 'wp-graphql-gravity-forms' ),
				'resolve'        => static function ( $source, array $args, AppContext $context, ResolveInfo $info ) {
					/** @var ?\WPGraphQL\GF\Model\Form $form */
					$form = $context->get_loader( FormsLoader::$name )->load( $source->formDatabaseId );

					if ( null === $form ) {
						return null;
					}

					if ( empty( $form->formFields ) ) {
						return null;
					}

					return Factory::resolve_form_fields_connection( $form, $args, $context, $info, $source );
				},
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms entry interface.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'createdBy'           => [
				'type'        => 'User',
				'description' => static fn () => __( 'The user who created the entry.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					if ( empty( $source->createdByDatabaseId ) ) {
						return null;
					}

					return $context->get_loader( 'user' )->load_deferred( $source->createdByDatabaseId );
				},
			],
			'createdByDatabaseId' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Database ID of the user that submitted of the form if a logged in user submitted the form.', 'wp-graphql-gravity-forms' ),
			],
			'createdById'         => [
				'type'        => 'ID',
				'description' => static fn () => __( 'Global ID of the user that submitted of the form if a logged in user submitted the form.', 'wp-graphql-gravity-forms' ),
			],
			'dateCreated'         => [
				'type'        => 'String',
				'description' => static fn () => __( 'The date and time that the entry was created in local time.', 'wp-graphql-gravity-forms' ),
			],
			'dateCreatedGmt'      => [
				'type'        => 'String',
				'description' => static fn () => __( 'The date and time that the entry was created in GMT.', 'wp-graphql-gravity-forms' ),
			],
			'dateUpdated'         => [
				'type'        => 'String',
				'description' => static fn () => __( 'The date and time that the entry was created in local time.', 'wp-graphql-gravity-forms' ),
			],
			'dateUpdatedGmt'      => [
				'type'        => 'String',
				'description' => static fn () => __( 'The date and time that the entry was updated in GMT.', 'wp-graphql-gravity-forms' ),
			],
			'ip'                  => [
				'type'        => 'String',
				'description' => static fn () => __( 'Client IP of user who submitted the form.', 'wp-graphql-gravity-forms' ),
			],
			'isDraft'             => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the entry is a draft.', 'wp-graphql-gravity-forms' ),
			],
			'isSubmitted'         => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the entry has been submitted.', 'wp-graphql-gravity-forms' ),
			],
			'sourceUrl'           => [
				'type'        => 'String',
				'description' => static fn () => __( 'Source URL of page that contained the form when it was submitted.', 'wp-graphql-gravity-forms' ),
			],
			'userAgent'           => [
				'type'        => 'String',
				'description' => static fn () => __( 'Provides the name and version of both the browser and operating system from which the entry was submitted.', 'wp-graphql-gravity-forms' ),
			],
			'orderSummary'        => [
				'type'        => OrderSummary::get_type_name(),
				'description' => static fn () => __( 'The entry order summary. Null if the entry has no pricing fields', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					/** @var ?\WPGraphQL\GF\Model\Form $form_model */
					$form_model = $context->get_loader( FormsLoader::$name )->load( $source->formDatabaseId );

					if ( null === $form_model ) {
						return null;
					}

					$order = GF_Order_Factory::create_from_entry( $form_model->form, $source->entry );

					/** @var \Gravity_Forms\Gravity_Forms\Orders\Items\GF_Order_Item[]|\Gravity_Forms\Gravity_Forms\Orders\Items\GF_Order_Item $items */
					$items = $order->get_items();
					if ( empty( $items ) ) {
						return null;
					}

					if ( $items instanceof GF_Order_Item ) {
						$items = [ $items ];
					}

					// Convert order items to array, with the entry their form fields belong to.
					$items = array_map(
						static fn ( $item ) => array_merge( $item->to_array(), [ 'gf_entry' => $source ] ),
						$items,
					);

					$totals   = $order->get_totals();
					$currency = ! empty( $order->currency ) ? $order->currency : null;

					return [
						'currency' => $currency,
						'items'    => $items,
						'subtotal' => $totals['sub_total'] ?? null,
						'total'    => $totals['total'] ?? null,
					];
				},
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [ 'Node', NodeWithForm::get_type_name() ];
	}

	/**
	 * {@inheritDoc}
	 *
	 * @throws \GraphQL\Error\UserError If the type cannot be resolved.
	 */
	protected function get_resolved_type_name( $value ): string {
		$possible_types = Utils::get_registered_entry_types();

		$id_parts = Relay::fromGlobalId( $value->id );

		if ( empty( $id_parts['type'] ) ) {
			throw new UserError( esc_html__( 'The entry type cannot be resolved.', 'wp-graphql-gravity-forms' ) );
		}

		if ( isset( $possible_types[ $id_parts['type'] ] ) ) {
			return $possible_types[ $id_parts['type'] ];
		}

		throw new UserError(
			sprintf(
				/* translators: %s: GF entry type */
				esc_html__( 'The Gravity Forms "%s" type is not supported by the schema.', 'wp-graphql-gravity-forms' ),
				esc_html( $id_parts['type'] )
			)
		);
	}

	/**
	 * Register entry query.
	 */
	protected function register_field(): void {
		register_graphql_field(
			'RootQuery',
			self::$field_name,
			[
				'description' => static fn () => __( 'Get a Gravity Forms entry.', 'wp-graphql-gravity-forms' ),
				'type'        => self::get_type_name(),
				'args'        => [
					'id'     => [
						'type'        => [ 'non_null' => 'ID' ],
						'description' => static fn () => __( 'Unique identifier for the object.', 'wp-graphql-gravity-forms' ),
					],
					'idType' => [
						'type'        => EntryIdTypeEnum::get_type_name(),
						'description' => static fn () => __( 'Type of unique identifier to fetch a content node by. Default is Global ID.', 'wp-graphql-gravity-forms' ),
					],
				],
				'resolve'     => static function ( $root, array $args, AppContext $context ) {
					$id_type = $args['idType'] ?? 'global_id';

					if ( 'global_id' === $id_type ) {
						$id_parts = Relay::fromGlobalId( $args['id'] );

						if ( ! is_array( $id_parts ) || empty( $id_parts['id'] ) || ! isset( Utils::get_registered_entry_types()[ $id_parts['type'] ] ) ) {
							throw new UserError( esc_html__( 'A valid global ID must be provided.', 'wp-graphql-gravity-forms' ) );
						}

						$loader = $id_parts['type'];
						$id     = sanitize_text_field( $id_parts['id'] );
					} else {
						$loader = 'database_id' === $id_type ? EntriesLoader::$name : DraftEntriesLoader::$name;
						$id     = sanitize_text_field( $args['id'] );
					}

					return $context->get_loader( $loader )->load_deferred( $id );
				},
			]
		);
	}
}
