<?php
/**
 * GraphQL Interface for a FormField with the `gquiz-setting-show-answer-explanation` setting.
 *
 * @package  WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldSetting;

use WPGraphQL\AppContext;
use WPGraphQL\GF\Extensions\GFQuiz\GFQuiz;
use WPGraphQL\GF\Model\FormField;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\AbstractFieldSetting;

/**
 * Class - FieldWithQuizShowAnswerExplanation
 */
class FieldWithQuizShowAnswerExplanation extends AbstractFieldSetting {
	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'GfFieldWithQuizShowAnswerExplanationSetting';

	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'gquiz-setting-show-answer-explanation';

	/**
	 * {@inheritDoc}
	 */
	public static function get_fields(): array {
		return [
			'answerExplanation'           => [
				'type'        => 'String',
				'description' => static fn () => __( 'The explanation for the correct answer and/or incorrect answers.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ): ?string {
					if ( ! $source instanceof FormField || empty( $source->gquizAnswerExplanation ) ) {
						return null;
					}

					if ( GFQuiz::current_user_can_view_answers() ) {
						return $source->gquizAnswerExplanation;
					}

					// Mirrors how Gravity Forms uses instant feedback in a browser.
					return ! empty( $source->gquizShowAnswerExplanation ) && GFQuiz::shows_instant_feedback( $source->gfField, $context ) ? $source->gquizAnswerExplanation : null;
				},
			],
			'shouldShowAnswerExplanation' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether to show an answer explanation.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): bool => ! empty( $source->gquizShowAnswerExplanation ),
			],
		];
	}
}
