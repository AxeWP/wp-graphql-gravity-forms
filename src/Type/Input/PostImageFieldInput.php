<?php
/**
 * GraphQL Input Type - PostImageFieldInput
 * Input fields for a single Post Image.
 *
 * @package WPGraphQL\GF\Type\Input
 * @since   0.7.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Input;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InputType;

/**
 * Class - PostImageFieldInput
 */
final class PostImageFieldInput extends InputType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ImageInput';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Input fields for a single post Image.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'image'       => [
				'type'        => [ 'non_null' => 'Upload' ],
				'description' => static fn () => __( 'The image to be uploaded.', 'wp-graphql-gravity-forms' ),
			],
			'altText'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The image alt text.', 'wp-graphql-gravity-forms' ),
			],
			'title'       => [
				'type'        => 'String',
				'description' => static fn () => __( 'The image title.', 'wp-graphql-gravity-forms' ),
			],
			'caption'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'The image caption.', 'wp-graphql-gravity-forms' ),
			],
			'description' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The image description.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
