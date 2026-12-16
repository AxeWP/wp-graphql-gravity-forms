<?php
/**
 * Connection - EntryNotes
 *
 * Registers connections to GfEntryNote.
 *
 * @package WPGraphQL\GF\Connection
 * @since @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Connection;

use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Type\WPObject\Entry\EntryNote;
use WPGraphQL\GF\Type\WPObject\Entry\SubmittedEntry;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ConnectionType;

/**
 * Class - EntryNotesConnection
 */
final class EntryNotesConnection extends ConnectionType {
	/**
	 * {@inheritDoc}
	 */
	public function register(): void {
		// RootQuery to EntryNote.
		register_graphql_connection(
			[
				'fromType'       => 'RootQuery',
				'toType'         => EntryNote::get_type_name(),
				'fromFieldName'  => 'gfEntryNotes',
				'connectionArgs' => self::get_connection_args(),
				'resolve'        => static function ( $root, array $args, AppContext $context, ResolveInfo $info ) {
					return Factory::resolve_entry_notes_connection( $root, $args, $context, $info );
				},
			]
		);

		// SubmittedEntry to EntryNote.
		register_graphql_connection(
			[
				'fromType'       => SubmittedEntry::get_type_name(),
				'toType'         => EntryNote::get_type_name(),
				'fromFieldName'  => 'notes',
				'description'    => static fn () => __( 'The notes for the entry.', 'wp-graphql-gravity-forms' ),
				'connectionArgs' => self::get_connection_args( [ 'noteType', 'subType', 'userDatabaseId' ] ),
				'resolve'        => static function ( $source, array $args, AppContext $context, ResolveInfo $info ) {
					return Factory::resolve_entry_notes_connection( $source, $args, $context, $info );
				},
			]
		);
	}

	/**
	 * {@inheritDoc}
	 */
	protected static function connection_args(): array {
		return [
			'entryIds'       => [
				'type'        => [ 'list_of' => 'ID' ],
				'description' => static fn () => __( 'Limit results to notes for these entries. Accepts global or database IDs.', 'wp-graphql-gravity-forms' ),
			],
			'noteType'       => [
				'type'        => 'String',
				'description' => static fn () => __( 'Limit results to notes of this type, such as `user` or `notification`.', 'wp-graphql-gravity-forms' ),
			],
			'subType'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'Limit results to notes of this sub-type, such as `success` or `error`.', 'wp-graphql-gravity-forms' ),
			],
			'userDatabaseId' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Limit results to notes created by this user.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
