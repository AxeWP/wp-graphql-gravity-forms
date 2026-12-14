<?php
/**
 * GraphQL Object Type - Gravity Forms form data policies.
 *
 * @package WPGraphQL\GF\Type\WPObject\Form
 * @since   0.10.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Form;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormEntryDataPolicy
 */
final class FormEntryDataPolicy extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormEntryDataPolicy';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The individual entry data exporting and erasing policies.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'key'          => [
				'type'        => 'String',
				'description' => static fn () => __( 'The array key for the Gravity Forms Entry.', 'wp-graphql-gravity-forms' ),
			],
			'shouldErase'  => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this field should be included when erasing personal data.', 'wp-graphql-gravity-forms' ),
			],
			'shouldExport' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether this field should be included when exporting personal data.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
