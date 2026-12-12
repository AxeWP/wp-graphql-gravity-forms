<?php
/**
 * Tests the form settings fields.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;

/**
 * Class - FormSettingsTest
 */
class FormSettingsTest extends GFGraphQLTestCase {
	/**
	 * The form IDs to delete.
	 *
	 * @var int[]
	 */
	private $form_ids = [];

	/**
	 * Run before each test.
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );

		$this->clearSchema();
	}

	/**
	 * Run after each test.
	 */
	public function tearDown(): void {
		foreach ( $this->form_ids as $form_id ) {
			\GFAPI::delete_form( $form_id );
		}

		parent::tearDown();
	}

	/**
	 * Creates a form.
	 *
	 * @param array<string,mixed> $args The form args.
	 */
	private function create_form( array $args ): int {
		$form_id = (int) \GFAPI::add_form(
			array_merge(
				[
					'title'  => 'Form settings ' . count( $this->form_ids ),
					'fields' => [
						[
							'id'    => 1,
							'type'  => 'text',
							'label' => 'Text',
						],
					],
				],
				$args
			)
		);

		$this->form_ids[] = $form_id;

		return $form_id;
	}

	/**
	 * Queries a form.
	 *
	 * @param int    $form_id The form ID.
	 * @param string $fields  The fields to query.
	 *
	 * @return array<string,mixed>
	 */
	private function query_form( int $form_id, string $fields ): array {
		$actual = $this->graphql(
			[
				'query'     => 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { ' . $fields . ' } }',
				'variables' => [ 'id' => $form_id ],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );

		return $actual['data']['gfForm'];
	}

	/**
	 * Tests the layout settings.
	 */
	public function testLayoutSettings(): void {
		$query = '
			columnLayout
			validationPlacement
			formFields {
				nodes {
					layoutGroupId
				}
			}
		';

		$form_id = $this->create_form(
			[
				'columnLayout'        => 'slide',
				'validationPlacement' => 'above',
			]
		);

		$form                             = \GFAPI::get_form( $form_id );
		$form['fields'][0]->layoutGroupId = 'abc123';
		\GFAPI::update_form( $form );

		$actual = $this->query_form( $form_id, $query );

		$this->assertSame( 'SLIDE', $actual['columnLayout'] );
		$this->assertSame( 'ABOVE', $actual['validationPlacement'] );
		$this->assertSame( 'abc123', $actual['formFields']['nodes'][0]['layoutGroupId'] );

		// Forms without saved values use the Gravity Forms defaults.
		$form = \GFAPI::get_form( $form_id );
		unset( $form['columnLayout'], $form['validationPlacement'] );
		\GFAPI::update_form( $form );

		$actual = $this->query_form( $form_id, 'columnLayout validationPlacement' );

		$this->assertSame( 'FILL', $actual['columnLayout'] );
		$this->assertSame( 'BELOW', $actual['validationPlacement'] );
	}
}
