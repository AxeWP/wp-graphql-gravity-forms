<?php
/**
 * GraphQL Interface for a FormField with the `post_image_featured_image` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithPostImageFeaturedImage
 */
final class FieldWithPostImageFeaturedImage extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'post_image_featured_image';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithPostImageFeaturedImageSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'isFeaturedImage' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( "Whether the image field should be used to set the post's Featured Image", 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->postFeaturedImage ),
			],
		];
	}
}
