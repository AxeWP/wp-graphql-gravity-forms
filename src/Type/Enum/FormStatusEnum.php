<?php
/**
 * Enum Type - FormStatusEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.0.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormStatusEnum
 */
final class FormStatusEnum extends EnumType {
	// Individual elements.
	public const ACTIVE           = 'ACTIVE';
	public const INACTIVE         = 'INACTIVE';
	public const TRASHED          = 'TRASHED';
	public const INACTIVE_TRASHED = 'INACTIVE_TRASHED';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormStatusEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Status of forms to get. Default is ACTIVE.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			self::ACTIVE           => [
				'description' => static fn () => __( 'Active forms (default).', 'wp-graphql-gravity-forms' ),
				'value'       => self::ACTIVE,
			],
			self::INACTIVE         => [
				'description' => static fn () => __( 'Inactive forms.', 'wp-graphql-gravity-forms' ),
				'value'       => self::INACTIVE,
			],
			self::TRASHED          => [
				'description' => static fn () => __( 'Active forms in the trash.', 'wp-graphql-gravity-forms' ),
				'value'       => self::TRASHED,
			],
			self::INACTIVE_TRASHED => [
				'description' => static fn () => __( 'Inactive forms in the trash.', 'wp-graphql-gravity-forms' ),
				'value'       => self::INACTIVE_TRASHED,
			],
		];
	}
}
