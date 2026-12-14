<?php
/**
 * Enum Type - QuizFieldGradingTypeEnum
 *
 * @package WPGraphQL\GF\Extensions\GFQuiz\Type\Enum,
 * @since   0.9.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - QuizFieldGradingTypeEnum
 */
final class QuizFieldGradingTypeEnum extends EnumType {
	// Individual elements.
	public const NONE     = 'none';
	public const PASSFAIL = 'passfail';
	public const LETTER   = 'letter';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'QuizFieldGradingTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Type of grading system used by Gravity Forms Quiz. Default is `NONE`.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'NONE'     => [
				'description' => static fn () => __( 'No grading.', 'wp-graphql-gravity-forms' ),
				'value'       => self::NONE,
			],
			'PASSFAIL' => [
				'description' => static fn () => __( 'Pass-fail grading system.', 'wp-graphql-gravity-forms' ),
				'value'       => self::PASSFAIL,
			],
			'LETTER'   => [
				'description' => static fn () => __( 'Letter grading system.', 'wp-graphql-gravity-forms' ),
				'value'       => self::LETTER,
			],
		];
	}
}
