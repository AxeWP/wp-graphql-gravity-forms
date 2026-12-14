<?php
/**
 * GraphQL Object Type - ImageFieldValue
 * An individual property for the 'value' PostImage field property.
 *
 * @package WPGraphQL\GF\Type\WPObject\FormField\FieldValue
 * @since   0.5.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\FormField\FieldValue;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - ImageFieldValue
 */
final class ImageFieldValue extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ImageFieldValue';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The individual properties for each element of the PostImage value field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'altText'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The image alt text.', 'wp-graphql-gravity-forms' ),
			],
			'basePath'    => [
				'type'        => 'String',
				'description' => static fn () => __( 'The path to the parent directory of the file.', 'wp-graphql-gravity-forms' ),
			],
			'baseUrl'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The base url to the parent directory of the file.', 'wp-graphql-gravity-forms' ),
			],
			'caption'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The image caption.', 'wp-graphql-gravity-forms' ),
			],
			'description' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The image description.', 'wp-graphql-gravity-forms' ),
			],
			'filename'    => [
				'type'        => 'String',
				'description' => static fn () => __( 'The filename.', 'wp-graphql-gravity-forms' ),
			],
			'title'       => [
				'type'        => 'String',
				'description' => static fn () => __( 'The image title.', 'wp-graphql-gravity-forms' ),
			],
			'url'         => [
				'type'        => 'String',
				'description' => static fn () => __( 'The url to the file.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
