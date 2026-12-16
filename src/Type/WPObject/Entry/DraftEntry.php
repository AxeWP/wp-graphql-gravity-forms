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
use WPGraphQL\GF\Type\Enum\DraftEntryIdTypeEnum;
use WPGraphQL\GF\Type\WPInterface\Entry;
use WPGraphQL\GF\Utils\Utils;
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
				'resolve'     => static fn ( $root, array $args, AppContext $context ) => Factory::resolve_draft_entry( Utils::get_resume_token_from_id( $args['id'], $args['idType'] ?? 'global_id' ), $context ),
			]
		);
	}
}
