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
					'id'             => 1,
					'inputType'      => 'radio',
					'gquizFieldType' => 'radio',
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

		$this->factory->form->delete( $empty_form_id );
	}
}
