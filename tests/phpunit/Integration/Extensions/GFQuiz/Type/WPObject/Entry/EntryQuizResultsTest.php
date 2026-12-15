<?php
/**
 * Tests the entry quiz results field.
 *
 * @package Tests\WPGraphQL\GF\Integration\Extensions\GFQuiz\Type\WPObject\Entry
 */

namespace Tests\WPGraphQL\GF\Integration\Extensions\GFQuiz\Type\WPObject\Entry;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject\Entry\EntryQuizResults;

/**
 * Class - EntryQuizResultsTest
 */
#[\PHPUnit\Framework\Attributes\RequiresMethod( 'GFQuiz', 'get_instance' )]
#[CoversClass( EntryQuizResults::class )]
class EntryQuizResultsTest extends GFGraphQLTestCase {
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

		$this->entry_id = $this->create_quiz_form_with_entry()[1];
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
}
