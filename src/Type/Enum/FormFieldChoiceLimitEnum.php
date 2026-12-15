<?php
/**
 * Enum Type - FormFieldChoiceLimitEnum
 *
 * @package WPGraphQL\GF\Type\Enum
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - FormFieldChoiceLimitEnum
 */
final class FormFieldChoiceLimitEnum extends EnumType {
	// Individual elements.
	public const EXACTLY   = 'exactly';
	public const RANGE     = 'range';
	public const SINGLE    = 'single';
	public const UNLIMITED = 'unlimited';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormFieldChoiceLimitEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'How many choices can be selected.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'EXACTLY'   => [
				'description' => static fn () => __( 'Exactly `choiceLimitNumber` choices.', 'wp-graphql-gravity-forms' ),
				'value'       => self::EXACTLY,
			],
			'RANGE'     => [
				'description' => static fn () => __( 'Between `choiceLimitMin` and `choiceLimitMax` choices.', 'wp-graphql-gravity-forms' ),
				'value'       => self::RANGE,
			],
			'SINGLE'    => [
				'description' => static fn () => __( 'One choice.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SINGLE,
			],
			'UNLIMITED' => [
				'description' => static fn () => __( 'Any number of choices.', 'wp-graphql-gravity-forms' ),
				'value'       => self::UNLIMITED,
			],
		];
	}
}
