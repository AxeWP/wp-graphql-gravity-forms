<?php
/**
 * Enum Type - EntryNoteIdTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - EntryNoteIdTypeEnum
 */
final class EntryNoteIdTypeEnum extends EnumType {
	// Individual elements.
	public const ID          = 'global_id';
	public const DATABASE_ID = 'database_id';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'EntryNoteIdTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The Type of Identifier used to fetch a single entry note.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ID'          => [
				'description' => static fn () => __( 'Unique global ID for the object.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ID,
			],
			'DATABASE_ID' => [
				'description' => static fn () => __( 'The database ID assigned by Gravity Forms.', 'wp-graphql-gravity-forms' ),
				'value'       => self::DATABASE_ID,
			],
		];
	}
}
