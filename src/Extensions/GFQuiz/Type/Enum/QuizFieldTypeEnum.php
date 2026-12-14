<?php
/**
 * Enum Type - QuizFieldTypeEnum
 *
 * @package WPGraphQL\GF\Extensions\GFQuiz\Type\Enum,
 * @since   0.9.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz\Type\Enum;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\EnumType;

/**
 * Class - QuizFieldTypeEnum
 */
final class QuizFieldTypeEnum extends EnumType {
	// Individual elements.
	public const CHECKBOX = 'checkbox';
	public const RADIO    = 'radio';
	public const SELECT   = 'select';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'QuizFieldTypeEnum';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The Gravity Forms field type used to display the current Quiz Field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_values(): array {
		return [
			'CHECKBOX' => [
				'description' => static fn () => __( 'Gravity Forms `CheckboxField`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::CHECKBOX,
			],
			'RADIO'    => [
				'description' => static fn () => __( 'Gravity Forms `RadioField`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::RADIO,
			],
			'SELECT'   => [
				'description' => static fn () => __( 'Gravity Forms `SelectField`.', 'wp-graphql-gravity-forms' ),
				'value'       => self::SELECT,
			],
		];
	}
}
