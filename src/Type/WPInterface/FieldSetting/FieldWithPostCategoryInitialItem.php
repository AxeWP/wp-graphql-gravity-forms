<?php
/**
 * GraphQL Interface for a FormField with the `post_category_initial_item_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithPostCategoryInitialItem
 */
final class FieldWithPostCategoryInitialItem extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'post_category_initial_item_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithPostCategoryInitialItemSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'dropdownPlaceholder' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The dropdown placeholder for the field.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->categoryInitialItem ) ? $source->categoryInitialItem : null,
			],
		];
	}
}
