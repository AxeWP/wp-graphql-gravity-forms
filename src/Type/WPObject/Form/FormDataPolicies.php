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
 * Class - FormDataPolicies
 */
final class FormDataPolicies extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormDataPolicies';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The policies governing which entry data to include when erasing and exporting personal data.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'canExportAndErase'             => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether entry data from this form is included when erasing and exporting personal data.', 'wp-graphql-gravity-forms' ),
			],
			'identificationFieldDatabaseId' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The database ID of the Gravity Forms field used to identify the user.', 'wp-graphql-gravity-forms' ),
			],
			'entryData'                     => [
				'type'        => [ 'list_of' => FormEntryDataPolicy::get_type_name() ],
				'description' => static fn () => __( 'The individual entry data exporting and erasing policies.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
