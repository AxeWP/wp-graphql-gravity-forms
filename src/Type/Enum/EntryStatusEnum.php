<?php
/**
 * Enum Type - EntryStatusEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - EntryStatusEnum
 */
final class EntryStatusEnum extends EnumType {
	// Individual elements.
	public const ACTIVE = 'active';
	public const ALL    = 'ALL';
	public const SPAM   = 'spam';
	public const TRASH  = 'trash';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'EntryStatusEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Status of entries to get. Default is ACTIVE.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ACTIVE' => [
				'description' => static fn () => __( 'Active entries (default).', 'wp-graphql-gravity-forms' ),
				'value'       => self::ACTIVE,
			],
			'SPAM'   => [
				'description' => static fn () => __( 'Spam entries.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SPAM,
			],
			'TRASH'  => [
				'description' => static fn () => __( 'Entries in the trash.', 'wp-graphql-gravity-forms' ),
				'value'       => self::TRASH,
			],
			'ALL'    => [
				'description' => static fn () => __( 'All entries.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ALL,
			],
		];
	}
}
