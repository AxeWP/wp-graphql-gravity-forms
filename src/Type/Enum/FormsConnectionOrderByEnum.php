<?php
/**
 * Enum Type - FormsConnectionOrderByEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since   0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormsConnectionOrderByEnum
 */
final class FormsConnectionOrderByEnum extends EnumType {
	// Individual elements.
	public const DATE_CREATED = 'date_created';
	public const ID           = 'id';
	public const IS_ACTIVE    = 'is_active';
	public const IS_TRASH     = 'is_trash';
	public const TITLE        = 'title';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormsConnectionOrderByEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of button to be displayed. Default is TEXT.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'DATE_CREATED' => [
				'description' => static fn () => __( 'The date the form was created.', 'wp-graphql-gravity-forms' ),
				'value'       => self::DATE_CREATED,
			],
			'ID'           => [
				'description' => static fn () => __( 'The database ID of the form.', 'wp-graphql-gravity-forms' ),
				'value'       => self::ID,
			],
			'IS_ACTIVE'    => [
				'description' => static fn () => __( 'The Form\'s active status.', 'wp-graphql-gravity-forms' ),
				'value'       => self::IS_ACTIVE,
			],
			'IS_TRASH'     => [
				'description' => static fn () => __( 'The form\'s trash status .', 'wp-graphql-gravity-forms' ),
				'value'       => self::IS_TRASH,
			],
			'TITLE'        => [
				'description' => static fn () => __( 'The title of the form.', 'wp-graphql-gravity-forms' ),
				'value'       => self::TITLE,
			],
		];
	}
}
