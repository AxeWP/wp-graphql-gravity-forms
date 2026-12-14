<?php
/**
 * GraphQL Object Type - Gravity Forms Quiz Results Score Count
 *
 * @package WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults
 * @since   0.10.4
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - QuizResultsScoreCount
 */
final class QuizResultsScoreCount extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfQuizResultsScoreCount';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'A quiz score and its count.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'count' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The number of entries that received this score across all entries received.', 'wp-graphql-gravity-forms' ),
			],
			'score' => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The quiz score.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
