<?php
/**
 * Enum Type - FormFieldTypeEnum
 *
 * @package WPGraphQL\GF\Type\Enum,
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;
use WPGraphQL\Type\WPEnumType;

/**
 * Class - FormFieldTypeEnum
 */
final class FormFieldTypeEnum extends EnumType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms Field Type.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		$fields = Utils::get_registered_form_field_types();

		$values = [];

		foreach ( array_keys( $fields ) as $gf_type ) {
			$values[ WPEnumType::get_safe_name( $gf_type ) ] = [
				'value'       => $gf_type,
				// translators: GF Field type.
				'description' => static fn () => sprintf( __( 'A Gravity Forms %s field.', 'wp-graphql-gravity-forms' ), $gf_type ),
			];
		}

		return $values;
	}
}
