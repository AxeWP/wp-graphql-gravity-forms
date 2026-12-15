<?php
/**
 * GraphQL Object Type - Gravity Forms Form Entry
 *
 * @see https://docs.gravityforms.com/entry-object/
 *
 * @package WPGraphQL\GF\Type\WPObject\Entry
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Entry;

use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Type\Enum\CurrencyEnum;
use WPGraphQL\GF\Type\Enum\EntryStatusEnum;
use WPGraphQL\GF\Type\Enum\EntryTransactionTypeEnum;
use WPGraphQL\GF\Type\Enum\SubmittedEntryIdTypeEnum;
use WPGraphQL\GF\Type\WPInterface\Entry;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

/**
 * Class - Submitted
 */
final class SubmittedEntry extends ObjectType implements TypeWithInterfaces {
	/**
	 * Field registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $field_name = 'gfSubmittedEntry';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfSubmittedEntry';
	}

	/**
	 * {@inheritDoc}
	 *
	 * Sets the model, so WPGraphQL's query analyzer (and WPGraphQL Smart Cache) can track the resolved nodes.
	 */
	protected function get_type_config(): array {
		$config = parent::get_type_config();

		$config['model'] = \WPGraphQL\GF\Model\SubmittedEntry::class;

		return $config;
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
	protected function get_description(): string {
		return __( 'A Gravity Forms submitted entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'currency'        => [
				'type'        => CurrencyEnum::get_type_name(),
				'description' => static fn () => __( 'The currency of the entry.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => Utils::get_supported_enum_value( CurrencyEnum::get_type_name(), $source->currency ),
			],
			'isStarred'       => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Indicates if the entry has been starred (i.e marked with a star).', 'wp-graphql-gravity-forms' ),
			],
			'isRead'          => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the entry has been read.', 'wp-graphql-gravity-forms' ),
			],
			'paymentAmount'   => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The amount of the payment, set by payment add-ons. Requires the `gravityforms_view_entries` or `gform_full_access` capability.', 'wp-graphql-gravity-forms' ),
			],
			'paymentDate'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The date of the payment, in the site timezone. Requires the `gravityforms_view_entries` or `gform_full_access` capability.', 'wp-graphql-gravity-forms' ),
			],
			'paymentDateGmt'  => [
				'type'        => 'String',
				'description' => static fn () => __( 'The date of the payment, in GMT. Requires the `gravityforms_view_entries` or `gform_full_access` capability.', 'wp-graphql-gravity-forms' ),
			],
			'paymentMethod'   => [
				'type'        => 'String',
				'description' => static fn () => __( 'The payment method (e.g. the card type), set by payment add-ons. Requires the `gravityforms_view_entries` or `gform_full_access` capability.', 'wp-graphql-gravity-forms' ),
			],
			'paymentStatus'   => [
				'type'        => 'String',
				'description' => static fn () => __( 'The payment status (e.g. `Paid`, `Authorized`, `Refunded`), set by payment add-ons. The list of statuses can be changed with the `gform_payment_statuses` filter. Requires the `gravityforms_view_entries` or `gform_full_access` capability.', 'wp-graphql-gravity-forms' ),
			],
			'post'            => [
				'type'        => 'Post',
				'description' => static fn () => __( 'For forms with Post fields, this is the post object that was created.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source, array $args, AppContext $context ) => ! empty( $source->postDatabaseId ) ? $context->get_loader( 'post' )->load_deferred( $source->postDatabaseId ) : null,
			],
			'postDatabaseId'  => [
				'type'        => 'Int',
				'description' => static fn () => __( 'For forms with Post fields, this property contains the Id of the Post that was created.', 'wp-graphql-gravity-forms' ),
			],
			'status'          => [
				'type'        => EntryStatusEnum::get_type_name(),
				'description' => static fn () => __( 'The current status of the entry.', 'wp-graphql-gravity-forms' ),
			],
			'transactionId'   => [
				'type'        => 'String',
				'description' => static fn () => __( 'The transaction ID from the payment gateway, set by payment add-ons. Requires the `gravityforms_view_entries` or `gform_full_access` capability.', 'wp-graphql-gravity-forms' ),
			],
			'transactionType' => [
				'type'        => EntryTransactionTypeEnum::get_type_name(),
				'description' => static fn () => __( 'The type of payment transaction, set by payment add-ons. Requires the `gravityforms_view_entries` or `gform_full_access` capability.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [ 'DatabaseIdentifier', Entry::get_type_name() ];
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
						'type'        => SubmittedEntryIdTypeEnum::get_type_name(),
						'description' => static fn () => __( 'Type of unique identifier to fetch a content node by. Default is Global ID.', 'wp-graphql-gravity-forms' ),
					],
				],
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$id = Utils::get_entry_id_from_id( $args['id'] );

					return Factory::resolve_entry( (int) $id, $context );
				},
			]
		);
	}
}
