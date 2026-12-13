<?php
/**
 * Tests the quiz results fields.
 *
 * @package Tests\WPGraphQL\GF\Integration
 */

namespace Tests\WPGraphQL\GF\Integration;

use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;

/**
 * Class - QuizResultsTest
 *
 * @requires function GFQuiz::get_instance
 */
#[\PHPUnit\Framework\Attributes\RequiresMethod( 'GFQuiz', 'get_instance' )]
class QuizResultsTest extends GFGraphQLTestCase {
	/**
	 * The quiz form ID.
	 *
	 * @var int
	 */
	private $form_id;

	/**
	 * The entry ID.
	 *
	 * @var int
	 */
	private $entry_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		$field = $this->factory->field->create(
			array_merge(
				$this->tester->getPropertyHelper( 'QuizField' )->values,
				[
					'id'                        => 1,
					'inputType'                 => 'radio',
					'gquizFieldType'            => 'radio',
					'gquizWeightedScoreEnabled' => true,
				]
			)
		);

		$this->form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => [ $field ] ],
				$this->tester->getFormDefaultArgs()
			)
		);

		$this->entry_id = $this->factory->entry->create(
			[
				'form_id'    => $this->form_id,
				'created_by' => $this->admin->ID,
				'1'          => $field['choices'][0]['value'],
			]
		);

		$this->clearSchema();
	}

	/**
	 * {@inheritDoc}
	 */
	public function tearDown(): void {
		$this->factory->entry->delete( $this->entry_id );
		$this->factory->form->delete( $this->form_id );

		parent::tearDown();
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

		$user = $this->factory()->user->create_and_get( [ 'role' => 'subscriber' ] );
		$user->add_cap( 'gravityforms_quiz_results' );
		wp_set_current_user( $user->ID );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 1, $actual['data']['gfForm']['entries']['quizResults']['entryCount'] );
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

		// Users who can only view the results don't get any entries from the connection.
		$user = $this->factory()->user->create_and_get( [ 'role' => 'subscriber' ] );
		$user->add_cap( 'gravityforms_quiz_results' );

		foreach ( [ $this->admin->ID, $user->ID ] as $user_id ) {
			wp_set_current_user( $user_id );
			$actual = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertArrayNotHasKey( 'errors', $actual );
			$this->assertSame( 1, $actual['data']['form']['entries']['quizResults']['entryCount'] );
			$this->assertEmpty( $actual['data']['emptyForm']['entries']['quizResults']['entryCount'] );
		}

		$this->factory->form->delete( $empty_form_id );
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

	/**
	 * Tests the quiz results of an entry, which Gravity Forms stores as strings.
	 */
	public function testEntryQuizResults(): void {
		wp_set_current_user( $this->admin->ID );

		$query     = 'query( $id: ID! ) { gfEntry( id: $id, idType: DATABASE_ID ) { ... on GfSubmittedEntry { quizResults { score percent grade isPassingScore } } } }';
		$variables = [ 'id' => $this->entry_id ];

		gform_update_meta( $this->entry_id, 'gquiz_score', '3' );
		gform_update_meta( $this->entry_id, 'gquiz_percent', '75' );
		gform_update_meta( $this->entry_id, 'gquiz_grade', 'B' );
		gform_update_meta( $this->entry_id, 'gquiz_is_pass', '0' );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertSame(
			[
				'score'          => 3,
				'percent'        => 75,
				'grade'          => 'B',
				'isPassingScore' => false,
			],
			$actual['data']['gfEntry']['quizResults']
		);
	}

	/**
	 * Tests the choice weights.
	 */
	public function testChoiceWeight(): void {
		$query     = 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { formFields { nodes { ... on GfFieldWithChoices { choices { ... on GfFieldChoiceWithQuizChoices { weight } } } } } } }';
		$variables = [ 'id' => $this->form_id ];

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertSame( [ null, 1.4, 3.0 ], array_column( $actual['data']['gfForm']['formFields']['nodes'][0]['choices'], 'weight' ) );

		$form = \GFAPI::get_form( $this->form_id );
		$form['fields'][0]->gquizWeightedScoreEnabled = false;
		\GFAPI::update_form( $form );

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertSame( [ 1.0, 0.0, 0.0 ], array_column( $actual['data']['gfForm']['formFields']['nodes'][0]['choices'], 'weight' ) );
	}

	/**
	 * Tests the weights of the choices connected to checkbox values.
	 */
	public function testConnectedChoiceWeight(): void {
		wp_set_current_user( $this->admin->ID );

		$form                         = \GFAPI::get_form( $this->form_id );
		$form['fields'][0]->inputType = 'checkbox';
		$form['fields'][0]->inputs    = [
			[
				'id'    => '1.1',
				'label' => 'First Choice',
			],
			[
				'id'    => '1.2',
				'label' => 'Second Choice',
			],
			[
				'id'    => '1.3',
				'label' => 'Third Choice',
			],
		];
		\GFAPI::update_form( $form );

		$query     = 'query( $id: ID! ) { gfEntry( id: $id, idType: DATABASE_ID ) { formFields { nodes { ... on QuizCheckboxField { checkboxValues { connectedChoice { ... on GfFieldChoiceWithQuizChoices { weight } } } } } } } }';
		$variables = [ 'id' => $this->entry_id ];
		$actual    = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertSame( [ null, 1.4, 3.0 ], array_column( array_column( $actual['data']['gfEntry']['formFields']['nodes'][0]['checkboxValues'], 'connectedChoice' ), 'weight' ) );
	}
}
