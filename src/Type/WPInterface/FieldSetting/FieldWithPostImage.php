<?php
/**
 * GraphQL Interface for a FormField with the `conditional_logic_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

/**
 * Class - FieldWithPostImage
 */
final class FieldWithPostImage extends AbstractFieldSetting implements TypeWithInterfaces {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'post_image_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithPostImageSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'hasAlt'         => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Controls the visibility of the alt metadata for Post Image fields.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->displayAlt ),
			],
			'hasCaption'     => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Controls the visibility of the caption metadata for Post Image fields.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->displayCaption ),
			],
			'hasDescription' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Controls the visibility of the description metadata for Post Image fields.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->displayDescription ),
			],
			'hasTitle'       => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Controls the visibility of the title metadata for Post Image fields.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->displayTitle ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [ FieldWithFileExtensions::get_type_name() ];
	}
}
