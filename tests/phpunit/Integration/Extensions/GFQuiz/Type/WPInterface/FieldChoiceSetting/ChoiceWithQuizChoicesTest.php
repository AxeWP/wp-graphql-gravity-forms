<?php
/**
 * Tests the quiz choice fields.
 *
 * @package Tests\WPGraphQL\GF\Integration\Extensions\GFQuiz\Type\WPInterface\FieldChoiceSetting
 */

namespace Tests\WPGraphQL\GF\Integration\Extensions\GFQuiz\Type\WPInterface\FieldChoiceSetting;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Extensions\GFQuiz\GFQuiz;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldChoiceSetting\ChoiceWithQuizChoices;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldSetting\FieldWithQuizShowAnswerExplanation;
use WPGraphQL\GF\Type\WPObject\FormField\FieldValue\FieldValues;

/**
 * Class - ChoiceWithQuizChoicesTest
 */
#[\PHPUnit\Framework\Attributes\RequiresMethod( 'GFQuiz', 'get_instance' )]
#[CoversClass( ChoiceWithQuizChoices::class )]
#[CoversClass( FieldValues::class )]
#[CoversClass( FieldWithQuizShowAnswerExplanation::class )]
#[CoversClass( GFQuiz::class )]
class ChoiceWithQuizChoicesTest extends GFGraphQLTestCase {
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
	 * Tests that quiz answers are only visible to users who can view them, or as far as instant feedback shows them.
	 */
	public function testQuizAnswerPermissions(): void {
		$query     = 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { formFields { nodes { ... on QuizField { answerExplanation choices { isCorrect weight } } } } } }';
		$variables = [ 'id' => $this->form_id ];
		$answers   = [
			[
				'isCorrect' => true,
				'weight'    => null,
			],
			[
				'isCorrect' => false,
				'weight'    => 1.4,
			],
			[
				'isCorrect' => false,
				'weight'    => 3.0,
			],
		];

		$form  = \GFAPI::get_form( $this->form_id );
		$field = $form['fields'][0];

		$field->gquizShowAnswerExplanation           = true;
		$form['gravityformsquiz']['instantFeedback'] = false;
		\GFAPI::update_form( $form );

		wp_set_current_user( 0 );
		$actual = $this->graphql( compact( 'query', 'variables' ) )['data']['gfForm']['formFields']['nodes'][0];

		$this->assertSame( [ null, null, null ], array_column( $actual['choices'], 'isCorrect' ) );
		$this->assertSame( [ null, null, null ], array_column( $actual['choices'], 'weight' ) );
		$this->assertNull( $actual['answerExplanation'] );

		foreach ( [ 'gravityforms_edit_forms', 'gravityforms_quiz_results', 'gravityforms_view_entries', 'gform_full_access' ] as $cap ) {
			$user = $this->factory()->user->create_and_get( [ 'role' => 'subscriber' ] );
			$user->add_cap( $cap );
			wp_set_current_user( $user->ID );
			$actual = $this->graphql( compact( 'query', 'variables' ) )['data']['gfForm']['formFields']['nodes'][0];

			$this->assertSame( $answers, $actual['choices'], $cap );
			$this->assertSame( $field->gquizAnswerExplanation, $actual['answerExplanation'], $cap );
		}

		// Instant feedback sends the correct answers and the explanation to the browser, but not the weights.
		$form['gravityformsquiz']['instantFeedback'] = true;
		\GFAPI::update_form( $form );

		wp_set_current_user( 0 );
		$actual = $this->graphql( compact( 'query', 'variables' ) )['data']['gfForm']['formFields']['nodes'][0];

		$this->assertSame( [ true, false, false ], array_column( $actual['choices'], 'isCorrect' ) );
		$this->assertSame( [ null, null, null ], array_column( $actual['choices'], 'weight' ) );
		$this->assertSame( $field->gquizAnswerExplanation, $actual['answerExplanation'] );

		// Unless the field shows it.
		$field->gquizShowAnswerExplanation = false;
		\GFAPI::update_form( $form );

		$actual = $this->graphql( compact( 'query', 'variables' ) )['data']['gfForm']['formFields']['nodes'][0];

		$this->assertNull( $actual['answerExplanation'] );

		// Instant feedback only applies to radio button fields.
		$field->inputType                  = 'checkbox';
		$field->gquizFieldType             = 'checkbox';
		$field->gquizShowAnswerExplanation = true;
		\GFAPI::update_form( $form );

		$actual = $this->graphql( compact( 'query', 'variables' ) )['data']['gfForm']['formFields']['nodes'][0];

		$this->assertSame( [ null, null, null ], array_column( $actual['choices'], 'isCorrect' ) );
		$this->assertNull( $actual['answerExplanation'] );
	}

	/**
	 * Tests the choice weights.
	 */
	public function testChoiceWeight(): void {
		wp_set_current_user( $this->admin->ID );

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
