<?php
/**
 * GraphQL Object Type - Gravity Forms 'Save and Continue' data.
 *
 * @package WPGraphQL\GF\Type\WPObject\Form
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Form;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormSaveAndContinue
 */
final class FormSaveAndContinue extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormSaveAndContinue';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms form Save and Continue data.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'hasSaveAndContinue' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the Save And Continue feature is enabled.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['enabled'] ),
			],
			'buttonText'         => [
				'type'        => 'String',
				'description' => static fn () => __( 'Contains the save button text.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => ! empty( $source['button']['text'] ) ? $source['button']['text'] : null,
			],
		];
	}
}
