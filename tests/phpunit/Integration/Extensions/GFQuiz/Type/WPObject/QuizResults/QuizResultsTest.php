<?php
/**
 * Tests the quiz results fields.
 *
 * @package Tests\WPGraphQL\GF\Integration\Extensions\GFQuiz\Type\WPObject\QuizResults
 */

namespace Tests\WPGraphQL\GF\Integration\Extensions\GFQuiz\Type\WPObject\QuizResults;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Extensions\GFQuiz\GFQuiz;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults\QuizResults;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\QuizResults\QuizResultsFieldCount;

/**
 * Class - QuizResultsTest
 */
#[\PHPUnit\Framework\Attributes\RequiresMethod( 'GFQuiz', 'get_instance' )]
#[CoversClass( GFQuiz::class )]
#[CoversClass( QuizResults::class )]
#[CoversClass( QuizResultsFieldCount::class )]
class QuizResultsTest extends GFGraphQLTestCase {
	/**
	 * The quiz form ID.
	 *
	 * @var int
	 */
	private $form_id;

	/**
	 * The ID of the entry that chose the correct answer.
	 *
	 * @var int
	 */
	private $entry_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		[ $this->form_id, $this->entry_id ] = $this->create_quiz_form_with_entry();
	}

	/**
	 * Tests that the form's quiz results are only visible to users who can view them.
	 */
	public function testFormQuizResultsPermissions(): void {
		$query     = 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { entries { quizResults { entryCount } } } }';
		$variables = [ 'id' => $this->form_id ];

		wp_set_current_user( 0 );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNull( $actual['data']['gfForm']['entries']['quizResults'] );

		// Sites can grant access with the filter.
		add_filter( 'graphql_gf_can_view_form_entries', '__return_true' );
		$actual = $this->graphql( compact( 'query', 'variables' ) );
		remove_filter( 'graphql_gf_can_view_form_entries', '__return_true' );

		$this->assertSame( 1, $actual['data']['gfForm']['entries']['quizResults']['entryCount'] );

		foreach ( [ 'gravityforms_quiz_results', 'gravityforms_view_entries' ] as $cap ) {
			$user = $this->factory()->user->create_and_get( [ 'role' => 'subscriber' ] );
			$user->add_cap( $cap );
			wp_set_current_user( $user->ID );
			$actual = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertArrayNotHasKey( 'errors', $actual, $cap );
			$this->assertSame( 1, $actual['data']['gfForm']['entries']['quizResults']['entryCount'], $cap );
		}
	}

	/**
	 * Tests that each form resolves its own quiz results, including forms without entries.
	 */
	public function testQuizResultsForMultipleForms(): void {
		$empty_form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => \GFAPI::get_form( $this->form_id )['fields'] ],
				$this->tester->getFormDefaultArgs()
			)
		);

		$query     = '
			query( $id: ID!, $emptyId: ID! ) {
				form: gfForm( id: $id, idType: DATABASE_ID ) { entries { quizResults { entryCount } } }
				emptyForm: gfForm( id: $emptyId, idType: DATABASE_ID ) { entries { quizResults { entryCount } } }
			}
		';
		$variables = [
			'id'      => $this->form_id,
			'emptyId' => $empty_form_id,
		];

		wp_set_current_user( $this->admin->ID );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 1, $actual['data']['form']['entries']['quizResults']['entryCount'] );
		$this->assertEmpty( $actual['data']['emptyForm']['entries']['quizResults']['entryCount'] );
	}

	/**
	 * Tests the weighted totals and the field counts, with the connected form field.
	 */
	public function testFormQuizResultsFieldCounts(): void {
		wp_set_current_user( $this->admin->ID );

		// The second choice is worth 1.4 points.
		\GFAPI::update_entry_field( $this->entry_id, '1', 'gquiz4dd0fdac4' );

		$query     = 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { entries { quizResults { sum averageScore averagePercentage fieldCounts { formField { node { databaseId } } } } } } }';
		$variables = [ 'id' => $this->form_id ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );

		$quiz_results = $actual['data']['gfForm']['entries']['quizResults'];
		$this->assertSame( 1.4, $quiz_results['sum'] );
		$this->assertSame( 1.4, $quiz_results['averageScore'] );
		// 1.4 of the 3 points the best choice is worth.
		$this->assertSame( 47.0, $quiz_results['averagePercentage'] );
		$this->assertSame( 1, $quiz_results['fieldCounts'][0]['formField']['node']['databaseId'] );
	}
}
