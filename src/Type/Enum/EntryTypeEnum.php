<?php
/**
 * Enum Type - EntryTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - EntryTypeEnum
 */
final class EntryTypeEnum extends EnumType {
	// Individual elements.
	public const DRAFT     = 'draft';
	public const PARTIAL   = 'partial';
	public const SUBMITTED = 'submitted';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'EntryTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The type of Gravity Forms entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'DRAFT'     => [
				'description' => static fn () => __( 'A Gravity Forms draft entry.', 'wp-graphql-gravity-forms' ),
				'value'       => self::DRAFT,
			],
			'PARTIAL'   => [
				'description' => static fn () => __( 'A Gravity Forms partial entry.', 'wp-graphql-gravity-forms' ),
				'value'       => self::PARTIAL,
			],
			'SUBMITTED' => [
				'description' => static fn () => __( 'A submitted Gravity Forms entry.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SUBMITTED,
			],
		];
	}
}
