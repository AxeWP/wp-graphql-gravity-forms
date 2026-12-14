<?php
/**
 * GraphQL Object Type - FileUploadFieldValue
 * An individual property for the 'fileUpload' field property.
 *
 * @package WPGraphQL\GF\Type\WPObject\FormField\FieldValue
 * @since   0.11.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\FormField\FieldValue;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FileUploadFieldValue
 */
final class FileUploadFieldValue extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FileUploadFieldValue';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The individual file properties from an uploaded file.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'basePath' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The path to the parent directory of the file.', 'wp-graphql-gravity-forms' ),
			],
			'baseUrl'  => [
				'type'        => 'String',
				'description' => static fn () => __( 'The base url to the parent directory of the file.', 'wp-graphql-gravity-forms' ),
			],
			'filename' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The filename.', 'wp-graphql-gravity-forms' ),
			],
			'url'      => [
				'type'        => 'String',
				'description' => static fn () => __( 'The url to the file.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
