<?php
/**
 * Enum Type - DraftEntryIdTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - DraftEntryIdTypeEnum
 */
final class DraftEntryIdTypeEnum extends EnumType {
	// Individual elements.
	public const ID           = 'global_id';
	public const RESUME_TOKEN = 'resume_token';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'DraftEntryIdTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The Type of Identifier used to fetch a single resource.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'ID'           => [
				'description' => static fn () => __( 'Unique global ID for the object.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ID,
			],
			'RESUME_TOKEN' => [
				'description' => static fn () => __( 'The resume token assigned by Gravity Forms. Used by draft entries.', 'wp-graphql-gravity-forms' ),
				'value'       => self::RESUME_TOKEN,
			],
		];
	}
}
