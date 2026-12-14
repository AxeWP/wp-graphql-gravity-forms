<?php
/**
 * GraphQL Object Type - Gravity Forms form field data policies.
 *
 * @package WPGraphQL\GF\Type\WPObject\FormField
 * @since   0.10.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\FormField;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormFieldDataPolicy
 */
final class FormFieldDataPolicy extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldDataPolicy';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The form field-specifc policies for exporting and erasing personal data.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'shouldErase'           => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this field should be included when erasing personal data.', 'wp-graphql-gravity-forms' ),
			],
			'shouldExport'          => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this field should be included when exporting personal data.', 'wp-graphql-gravity-forms' ),
			],
			'isIdentificationField' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this field is used to identify the user\'s personal data.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
