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

use GraphQL\Error\UserError;
use GraphQLRelay\Relay;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Type\Enum\DraftEntryIdTypeEnum;
use WPGraphQL\GF\Type\WPInterface\Entry;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

/**
 * Class - Draft
 */
final class DraftEntry extends ObjectType implements TypeWithInterfaces {
	/**
	 * Field registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $field_name = 'gfDraftEntry';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfDraftEntry';
	}

	/**
	 * {@inheritDoc}
	 *
	 * Sets the model, so WPGraphQL's query analyzer (and WPGraphQL Smart Cache) can track the resolved nodes.
	 */
	protected function get_type_config(): array {
		$config = parent::get_type_config();

		$config['model'] = \WPGraphQL\GF\Model\DraftEntry::class;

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
		return __( 'A Gravity Forms draft entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'resumeToken' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The resume token. Only applies to draft entries.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [ Entry::get_type_name() ];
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
						'type'        => DraftEntryIdTypeEnum::get_type_name(),
						'description' => static fn () => __( 'Type of unique identifier to fetch a content node by. Default is Global ID.', 'wp-graphql-gravity-forms' ),
					],
				],
				'resolve'     => static function ( $root, array $args, AppContext $context ) {
					$idType = $args['idType'] ?? 'global_id';

					if ( 'global_id' === $idType ) {
						$id_parts = Relay::fromGlobalId( $args['id'] );

						if ( ! is_array( $id_parts ) || empty( $id_parts['id'] ) || empty( $id_parts['type'] ) ) {
							throw new UserError( esc_html__( 'A valid global ID must be provided.', 'wp-graphql-gravity-forms' ) );
						}

						$id = sanitize_text_field( $id_parts['id'] );
					} else {
						$id = sanitize_text_field( $args['id'] );
					}

					return Factory::resolve_draft_entry( $id, $context );
				},
			]
		);
	}
}
