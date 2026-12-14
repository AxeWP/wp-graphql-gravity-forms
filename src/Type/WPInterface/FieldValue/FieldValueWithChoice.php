<?php
/**
 * Interface - Gravity Forms field value with a connected choice.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldValue
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldValue;

use WPGraphQL\GF\Type\WPInterface\FieldChoice;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;

/**
 * Class - FieldValueWithChoice
 */
final class FieldValueWithChoice extends InterfaceType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldValueWithChoice';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms field value with connected choice.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'connectedChoice' => [
				'type'        => FieldChoice::get_type_name(),
				'description' => static fn () => __( 'The selected Gravity Forms field choice object.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
