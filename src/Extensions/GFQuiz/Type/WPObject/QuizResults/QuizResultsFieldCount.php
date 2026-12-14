<?php
/**
 * GraphQL Object Type - Gravity Forms Quiz Results Field Count
 *
 * @package WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults
 * @since   0.10.4
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithConnections;

/**
 * Class - QuizResultsFieldCount
 */
final class QuizResultsFieldCount extends ObjectType implements TypeWithConnections {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfQuizResultsFieldCount';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_connections(): array {
		return [
			'formField' => [
				'toType'      => 'QuizField',
				'description' => static fn () => __( 'The quiz field.', 'wp-graphql-gravity-forms' ),
				'oneToOne'    => true,
				'resolve'     => static function ( $source ): array {
					return [ 'node' => $source['field'] ];
				},
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The quiz results summary for an individual quiz field.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'choiceCounts'   => [
				'type'        => [ 'list_of' => QuizResultsChoiceCount::get_type_name() ],
				'description' => static fn () => __( 'A list of the individual responses and their counts.', 'wp-graphql-gravity-forms' ),
			],
			'correctCount'   => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The number of correct responses across all entries received.', 'wp-graphql-gravity-forms' ),
			],
			'fieldId'        => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The quiz field ID.', 'wp-graphql-gravity-forms' ),
			],
			'incorrectCount' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The number of incorrect responses across all entries received.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
