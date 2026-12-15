<?php
/**
 * Enum Type - FormUrlDetectionActionEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormUrlDetectionActionEnum
 */
final class FormUrlDetectionActionEnum extends EnumType {
	// Individual elements.
	public const FAIL_VALIDATION = 'fail_validation';
	public const SPAM            = 'spam';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormUrlDetectionActionEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'What happens when links or URLs are found in fields that do not allow them.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'FAIL_VALIDATION' => [
				'description' => static fn () => __( 'Fail validation and show an error.', 'wp-graphql-gravity-forms' ),
				'value'       => self::FAIL_VALIDATION,
			],
			'SPAM'            => [
				'description' => static fn () => __( 'Create the entry and mark it as spam.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SPAM,
			],
		];
	}
}
