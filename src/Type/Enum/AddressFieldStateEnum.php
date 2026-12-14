<?php
/**
 * Enum Type - AddressFieldStateEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use GF_Fields;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;
use WPGraphQL\Type\WPEnumType;

/**
 * Class - AddressFieldStateEnum
 */
final class AddressFieldStateEnum extends EnumType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'AddressFieldStateEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'US States supported by Gravity Forms Address Field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		/**
		 * A gravity forms address field.
		 *
		 * @var \GF_Field_Address $field
		 */
		$field  = GF_Fields::get( 'address' );
		$states = $field->get_us_states();

		$values = [];

		foreach ( $states as $state ) {
			$values[ WPEnumType::get_safe_name( $state ) ] = [
				'value'       => $state,
				// translators: State.
				'description' => static fn () => sprintf( __( '%s .', 'wp-graphql-gravity-forms' ), $state ),
			];
		}

		return $values;
	}
}
