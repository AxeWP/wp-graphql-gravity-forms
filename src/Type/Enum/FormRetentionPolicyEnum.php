<?php
/**
 * Enum Type - FormRetentionPolicyEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.10.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormRetentionPolicyEnum
 */
final class FormRetentionPolicyEnum extends EnumType {
	// Individual elements.
	public const DELETE = 'delete';
	public const RETAIN = 'retain';
	public const TRASH  = 'trash';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormRetentionPolicyEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The Personal Data retention policy.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'DELETE' => [
				'description' => static fn () => __( 'Entries will be deleted automatically after a specified number of days.', 'wp-graphql-gravity-forms' ),
				'value'       => self::DELETE,
			],
			'RETAIN' => [
				'description' => static fn () => __( 'Entries will be retain indefinitely.', 'wp-graphql-gravity-forms' ),
				'value'       => self::RETAIN,
			],
			'TRASH'  => [
				'description' => static fn () => __( 'Entries will be trashed automatically after a specified number of days.', 'wp-graphql-gravity-forms' ),
				'value'       => self::TRASH,
			],
		];
	}
}
