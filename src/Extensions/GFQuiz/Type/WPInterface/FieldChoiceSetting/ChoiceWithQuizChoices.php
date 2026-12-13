<?php
/**
 * GraphQL Interface for choice on a FormField with the `gquiz-setting-choices` setting.
 *
 * @package  WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldChoiceSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldChoiceSetting;

use WPGraphQL\AppContext;
use WPGraphQL\GF\Extensions\GFQuiz\GFQuiz;
use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\AbstractFieldChoiceSetting;

/**
 * Class - ChoiceWithQuizChoices
 */
class ChoiceWithQuizChoices extends AbstractFieldChoiceSetting {
	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'GfFieldChoiceWithQuizChoices';

	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'gquiz-setting-choices';

	/**
	 * {@inheritDoc}
	 */
	public static function get_fields(): array {
		return [
			'isCorrect'     => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Indicates the choice item is the correct answer.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ): ?bool {
					if ( ! GFQuiz::current_user_can_view_answers() && ! GFQuiz::shows_instant_feedback( $source['gf_field'], $context ) ) {
						return null;
					}

					return ! empty( $source['gquizIsCorrect'] );
				},
			],
			'weight'        => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The weighted score awarded for the choice.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source ): ?float {
					// Instant feedback doesn't send the weights to the browser.
					if ( ! GFQuiz::current_user_can_view_answers() ) {
						return null;
					}

					// Without weighted scores, a correct choice counts as 1.
					if ( empty( $source['gf_field']->gquizWeightedScoreEnabled ) ) {
						return ! empty( $source['gquizIsCorrect'] ) ? 1.0 : 0.0;
					}

					return is_numeric( $source['gquizWeight'] ?? null ) ? (float) $source['gquizWeight'] : null;
				},
			],
			'isOtherChoice' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Indicates the choice item is the "Other" choice.', 'wp-graphql-gravity-forms' ),
			],
			'isSelected'    => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Determines if this choice should be selected by default when displayed. The value true will select the choice, whereas false will display it unselected.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
