<?php
/**
 * GraphQL Object Type - Gravity Forms Personal Data data.
 *
 * @package WPGraphQL\GF\Type\WPObject\Form
 * @since   0.10.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Form;

use WPGraphQL\GF\Type\Enum\FormRetentionPolicyEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormPersonalData
 */
final class FormPersonalData extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormPersonalData';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms form Personal Data settings.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'daysToRetain'    => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The number of days to retain entries. `null` if `retentionPolicy` is set to `RETAIN` entries indefinitely.', 'wp-graphql-gravity-forms' ),
			],
			'retentionPolicy' => [
				'type'        => FormRetentionPolicyEnum::get_type_name(),
				'description' => static fn () => __( 'The policy for retaining old entry data.', 'wp-graphql-gravity-forms' ),
			],
			'shouldSaveIP'    => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the IP address should be saved to the form submission.', 'wp-graphql-gravity-forms' ),
			],
			'dataPolicies'    => [
				'type'        => FormDataPolicies::get_type_name(),
				'description' => static fn () => __( 'The policies governing which entry data to include when erasing and exporting personal data.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
