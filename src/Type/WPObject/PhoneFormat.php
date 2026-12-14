<?php
/**
 * Object Type - PhoneFormat
 *
 * @package WPGraphQL\GF\Type\WPObject
 * @since   0.13.4
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject;

use WPGraphQL\GF\Type\Enum\PhoneFieldFormatEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - PhoneFormat
 */
final class PhoneFormat extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfPhoneFormat';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Properties of a phone number format, including label, mask, regex, instruction and type.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'label'       => [
				'type'        => 'String',
				'description' => static fn () => __( 'The display label for the phone format.', 'wp-graphql-gravity-forms' ),
			],
			'mask'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'The input mask for the phone format (e.g., "(999) 999-9999").', 'wp-graphql-gravity-forms' ),
			],
			'regex'       => [
				'type'        => 'String',
				'description' => static fn () => __( 'The regex pattern for validating the phone format.', 'wp-graphql-gravity-forms' ),
			],
			'instruction' => [
				'type'        => 'String',
				'description' => static fn () => __( 'The instruction text displayed to users for this phone format.', 'wp-graphql-gravity-forms' ),
			],
			'type'        => [
				'type'        => PhoneFieldFormatEnum::get_type_name(),
				'description' => static fn () => __( 'The internal type identifier for the phone format.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => PhoneFieldFormatEnum::normalize( $source['type'] ?? null ),
			],
		];
	}
}
