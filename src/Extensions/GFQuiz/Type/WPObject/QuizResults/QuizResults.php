<?php
/**
 * GraphQL Object Type - Gravity Forms Quiz Results Summary
 *
 * @package WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults
 * @since   0.10.4
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults;

use GFAPI;
use GFCommon;
use GFFormsModel;
use GFQuiz;
use GF_Field;
use WPGraphQL\GF\Interfaces\Field;
use WPGraphQL\GF\Model\FormField as FormFieldModel;
use WPGraphQL\GF\Type\WPInterface\Entry;
use WPGraphQL\GF\Type\WPObject\AbstractObject;
use WPGraphQL\GF\Type\WPObject\Form\Form;
use WPGraphQL\GF\Utils\Compat;

/**
 * Class - QuizResults
 */
class QuizResults extends AbstractObject implements Field {
	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'GfQuizResults';

	/**
	 * Field registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $field_name = 'quizResults';

	// @todo grab search criteria from connection args.
	/**
	 * @var array<string,string>
	 */
	private const SEARCH_CRITERIA = [ 'status' => 'active' ];

	/**
	 * {@inheritDoc}
	 */
	public static function register(): void {
		parent::register();

		self::register_field();
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_description(): string {
		return __( 'The quiz results for all entries.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_fields(): array {
		return [
			'averagePercentage' => [
				'type'        => 'Float',
				'description' => static fn () => __( 'Average percentage score as calculated across all entries received.', 'wp-graphql-gravity-forms' ),
			],
			'averageScore'      => [
				'type'        => 'Float',
				'description' => static fn () => __( 'Average score as calculated across all entries received.', 'wp-graphql-gravity-forms' ),
			],
			'entryCount'        => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Quantity of all the entries received for this quiz.', 'wp-graphql-gravity-forms' ),
			],
			'fieldCounts'       => [
				'type'        => [ 'list_of' => QuizResultsFieldCount::get_type_name() ],
				'description' => static fn () => __( 'A list of fields and frequency of each answer provided.', 'wp-graphql-gravity-forms' ),
			],
			'gradeCounts'       => [
				'type'        => [ 'list_of' => QuizResultsGradeCount::get_type_name() ],
				'description' => static fn () => __( 'If using letter grades, will show the frequency of each letter grade across all entries received.', 'wp-graphql-gravity-forms' ),
			],
			'passRate'          => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The pass-fail rate for all the entries received for this quiz.', 'wp-graphql-gravity-forms' ),
			],
			'scoreCounts'       => [
				'type'        => [ 'list_of' => QuizResultsScoreCount::get_type_name() ],
				'description' => static fn () => __( 'Displays a frequency bar chart showing the spread of each quiz score.', 'wp-graphql-gravity-forms' ),
			],
			'sum'               => [
				'type'        => 'Float',
				'description' => static fn () => __( 'The total sum of all entry scores. Useful for calculating custom result statistics.', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * Register quizResults.
	 */
	public static function register_field(): void {
		$from_type = sprintf( '%1$sTo%2$sConnection', Form::get_type_name(), Entry::get_type_name() );

		register_graphql_field(
			$from_type,
			self::$field_name,
			Compat::resolve_graphql_config(
				[
					'type'        => static::get_type_name(),
					'description' => static fn () => __( 'The quiz results for the given form.', 'wp-graphql-gravity-forms' ),
					'resolve'     => static function ( $source ) {
						$form_model = $source['gf_form'] ?? null;

						if ( ! isset( $form_model ) || ! self::can_view_results( $form_model->databaseId ) ) {
							return null;
						}

						$quiz           = GFQuiz::get_instance();
						$results_config = $quiz->get_results_page_config();

						$results = self::get_quiz_results_data( $form_model->form, $results_config );

						return self::prepare_results_data( $results, $form_model->form );
					},
				]
			)
		);
	}

	/**
	 * Whether the current user can view the quiz results of a form.
	 *
	 * @param int $form_id The form ID.
	 */
	private static function can_view_results( int $form_id ): bool {
		$can_view = GFCommon::current_user_can_any( [ 'gravityforms_quiz_results', 'gravityforms_view_entries' ] );

		/**
		 * Filters whether the current user can view the entries of a form.
		 *
		 * Applied to each entry, and once per form to entry connections and `quizResults`, with a null `$entry`.
		 *
		 * @since 0.13.5
		 *
		 * @param bool                     $can_view Whether the current user can view the entries.
		 * @param int                      $form_id  The form ID.
		 * @param ?array<int|string,mixed> $entry    The entry, or null when checking the form's entries as a whole.
		 */
		return (bool) apply_filters( 'graphql_gf_can_view_form_entries', $can_view, $form_id, null );
	}

	/**
	 * Gets the Quiz Results data.
	 *
	 * @param array<string,mixed> $form           The form array.
	 * @param array<string,mixed> $results_config The GFQuiz config array.
	 *
	 * @return array<string,mixed>
	 */
	protected static function get_quiz_results_data( array $form, array $results_config ): array {
		if ( ! class_exists( 'GFResults' ) ) {
			require_once GFCommon::get_base_path() . '/includes/addon/class-gf-results.php'; // phpcs:ignore WordPressVIPMinimum.Files.IncludingFile.UsingCustomConstant
		}

		if ( isset( $results_config['callbacks']['filters'] ) ) {
			add_filter( 'gform_filters_pre_results', $results_config['callbacks']['filters'], 10, 2 );
		}

		$gf_results = new \GFResults( 'gravityformsquiz', $results_config );

		$fields = $results_config['callbacks']['fields']( $form );

		return $gf_results->get_results_data( $form, $fields, self::SEARCH_CRITERIA );
	}

	/**
	 * Transforms the results data for the GraphQL response.
	 *
	 * @param array<string,mixed> $data The Quiz Results data.
	 * @param array<string,mixed> $form The form array.
	 *
	 * @return array<string,mixed>
	 */
	protected static function prepare_results_data( array $data, array $form ): array {
		if ( empty( $data['entry_count'] ) ) {
			return [];
		}

		$entry_count = (int) $data['entry_count'];
		$sum         = ! empty( $data['sum'] ) ? (float) $data['sum'] : 0.0;
		$max_score   = ! empty( $data['score_frequencies'] ) && is_array( $data['score_frequencies'] ) ? max( array_keys( $data['score_frequencies'] ) ) : null;
		$pass_rate   = $data['pass_rate'] ?? null;

		$average_score = round( $sum / $entry_count, 2 );

		$average_percent = ! empty( $max_score ) && is_int( $max_score ) ? round( ( $sum / ( $max_score * $entry_count ) ) * 100 ) : null;

		$score_frequencies = empty( $data['score_frequencies'] ) ? null : self::map_score_frequencies( $data['score_frequencies'] );

		$grade_frequencies = empty( $data['grade_frequencies'] ) ? null : self::map_grade_frequencies( $data['grade_frequencies'] );

		$field_counts = empty( $data['field_data'] ) ? null : self::map_field_data( $data['field_data'], $form, $entry_count );

		return [
			'averagePercentage' => $average_percent,
			'averageScore'      => $average_score,
			'entryCount'        => $entry_count,
			'fieldCounts'       => $field_counts,
			'gradeCounts'       => $grade_frequencies,
			'passRate'          => $pass_rate,
			'scoreCounts'       => $score_frequencies,
			'sum'               => $sum,
		];
	}

	/**
	 * Maps the score frequencies array into a format WPGraphQL can understand.
	 *
	 * @param array<mixed,mixed> $score_frequencies the score frequences array. E.g. `[ $score => $count ]`.
	 *
	 * @return array{score:mixed,count:mixed}[]
	 */
	private static function map_score_frequencies( array $score_frequencies ): array {
		return array_map(
			static fn ( $score, $count ) => [
				'score' => $score,
				'count' => $count,
			],
			array_keys( $score_frequencies ),
			$score_frequencies
		);
	}

	/**
	 * Maps the grade frequencies array into a format WPGraphQL can understand.
	 *
	 * @param array<mixed,mixed> $grade_frequencies the score frequences array. E.g. `[ $grade => $count ]`.
	 * @return array{grade:mixed,count:mixed}[]
	 */
	private static function map_grade_frequencies( array $grade_frequencies ): array {
		return array_map(
			static fn ( $grade, $count ) => [
				'grade' => $grade,
				'count' => $count,
			],
			array_keys( $grade_frequencies ),
			$grade_frequencies
		);
	}

	/**
	 * Maps the field data array to a format WPGraphQL can understand.
	 *
	 * @param array<string,mixed> $field_data  The field data array.
	 * @param array<string,mixed> $form        The form array.
	 * @param int                 $entry_count The number of submitted entries.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	private static function map_field_data( array $field_data, array $form, int $entry_count ): array {
		return array_map(
			static function ( $id, $data ) use ( $entry_count, $form ): array {
				$field = GFAPI::get_field( $form, $id );
				// Move the totals out of $data, since we  dont need them in the choice array.
				$totals = $data['totals'];
				unset( $data['totals'] );
				$choice_counts = array_map(
					static function ( $count, $value ) use ( $field ): array {
						return [
							'count' => $count,
							'value' => $value,
							'text'  => GFFormsModel::get_choice_text( $field, $value ),
						];
					},
					$data,
					array_keys( $data )
				);

				return [
					'choiceCounts'   => $choice_counts,
					'correctCount'   => $totals['correct'],
					'field'          => $field instanceof GF_Field ? new FormFieldModel( $field, $form ) : null,
					'fieldId'        => $id,
					'incorrectCount' => $entry_count - $totals['correct'],
				];
			},
			array_keys( $field_data ),
			$field_data,
		);
	}
}
