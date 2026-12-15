<?php
/**
 * GraphQL Object Type - Gravity Forms entry note.
 *
 * @see https://docs.gravityforms.com/managing-notes-with-the-gfapi/
 *
 * @package WPGraphQL\GF\Type\WPObject\Entry
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Entry;

use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Model\EntryNote as EntryNoteModel;
use WPGraphQL\GF\Type\Enum\EntryNoteIdTypeEnum;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

/**
 * Class - EntryNote
 */
final class EntryNote extends ObjectType implements TypeWithInterfaces {
	/**
	 * Field registered to the RootQuery.
	 *
	 * @var string
	 */
	public static string $field_name = 'gfEntryNote';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfEntryNote';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_type_config(): array {
		$config = parent::get_type_config();

		$config['model'] = EntryNoteModel::class;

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
		return __( 'A Gravity Forms entry note.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'dateCreated'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The date the note was created, in the site timezone.', 'wp-graphql-gravity-forms' ),
			],
			'dateCreatedGmt'  => [
				'type'        => 'String',
				'description' => static fn () => __( 'The date the note was created, in GMT.', 'wp-graphql-gravity-forms' ),
			],
			'entry'           => [
				'type'        => SubmittedEntry::get_type_name(),
				'description' => static fn () => __( 'The entry the note belongs to.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( EntryNoteModel $source, array $args, AppContext $context ) => ! empty( $source->entryDatabaseId ) ? Factory::resolve_entry( $source->entryDatabaseId, $context ) : null,
			],
			'entryDatabaseId' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The database ID of the entry the note belongs to.', 'wp-graphql-gravity-forms' ),
			],
			'entryId'         => [
				'type'        => 'ID',
				'description' => static fn () => __( 'The global ID of the entry the note belongs to.', 'wp-graphql-gravity-forms' ),
			],
			'noteType'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'The type of note. Gravity Forms uses `user` for notes added by users, and `notification` for notification logs. Add-ons use their own types, such as their slug.', 'wp-graphql-gravity-forms' ),
			],
			'subType'         => [
				'type'        => 'String',
				'description' => static fn () => __( 'The note sub-type, such as `success` or `error`.', 'wp-graphql-gravity-forms' ),
			],
			'user'            => [
				'type'        => 'User',
				'description' => static fn () => __( 'The user who created the note.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( EntryNoteModel $source, array $args, AppContext $context ) => ! empty( $source->userDatabaseId ) ? $context->get_loader( 'user' )->load_deferred( $source->userDatabaseId ) : null,
			],
			'userDatabaseId'  => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The database ID of the user who created the note.', 'wp-graphql-gravity-forms' ),
			],
			'userId'          => [
				'type'        => 'ID',
				'description' => static fn () => __( 'The global ID of the user who created the note.', 'wp-graphql-gravity-forms' ),
			],
			'userName'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'The name of the note author. This is the user display name, or the name stored with the note when there is no user.', 'wp-graphql-gravity-forms' ),
			],
			'value'           => [
				'type'        => 'String',
				'description' => static fn () => __( 'The note content.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [ 'Node', 'DatabaseIdentifier' ];
	}

	/**
	 * Registers the `gfEntryNote` field to the RootQuery.
	 */
	protected function register_field(): void {
		register_graphql_field(
			'RootQuery',
			self::$field_name,
			[
				'description' => static fn () => __( 'Get a Gravity Forms entry note.', 'wp-graphql-gravity-forms' ),
				'type'        => self::get_type_name(),
				'args'        => [
					'id'     => [
						'type'        => [ 'non_null' => 'ID' ],
						'description' => static fn () => __( 'Unique identifier for the object.', 'wp-graphql-gravity-forms' ),
					],
					'idType' => [
						'type'        => EntryNoteIdTypeEnum::get_type_name(),
						'description' => static fn () => __( 'Type of unique identifier to fetch the entry note by. Default is Global ID.', 'wp-graphql-gravity-forms' ),
					],
				],
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					$id = Utils::get_entry_note_id_from_id( $args['id'] );

					return Factory::resolve_entry_note( $id, $context );
				},
			]
		);
	}
}
