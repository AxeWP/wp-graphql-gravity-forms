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

	/**
	 * Tests the confirmation event and notification cc.
	 */
	public function testConfirmationEventAndNotificationCc(): void {
		$form_id = $this->create_form(
			[
				'confirmations' => [
					'c1' => [
						'id'        => 'c1',
						'name'      => 'Default',
						'isDefault' => true,
						'type'      => 'message',
						'message'   => 'Thanks',
					],
					'c2' => [
						'id'      => 'c2',
						'name'    => 'Spam',
						'event'   => 'spam',
						'type'    => 'message',
						'message' => 'Spam',
					],
				],
				'notifications' => [
					'n1' => [
						'id'      => 'n1',
						'name'    => 'Admin',
						'event'   => 'form_submission',
						'to'      => 'admin@example.com',
						'toType'  => 'email',
						'cc'      => 'cc@example.com',
						'subject' => 'New entry',
						'message' => '{all_fields}',
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'confirmations { id event } notifications { id cc }' );

		$events = array_column( $actual['confirmations'], 'event', 'id' );

		$this->assertSame( 'form_submission', $events['c1'] );
		$this->assertSame( 'spam', $events['c2'] );
		$this->assertSame( 'cc@example.com', $actual['notifications'][0]['cc'] );
	}

	/**
	 * Tests that the schedule uses the site's timezone.
	 */
	public function testScheduleTimezone(): void {
		update_option( 'timezone_string', 'America/New_York' );

		$form_id = $this->create_form(
			[
				'scheduleForm'        => true,
				'scheduleStart'       => '03/15/2024',
				'scheduleStartHour'   => 9,
				'scheduleStartMinute' => 5,
				'scheduleStartAmpm'   => 'pm',
			]
		);

		$actual = $this->query_form( $form_id, 'scheduling { startDetails { date dateGmt } endDetails { date dateGmt } }' );

		$this->assertSame( '2024-03-15 21:05:00', $actual['scheduling']['startDetails']['date'] );
		$this->assertSame( '2024-03-16 01:05:00', $actual['scheduling']['startDetails']['dateGmt'] );
		$this->assertNull( $actual['scheduling']['endDetails']['date'] );
		$this->assertNull( $actual['scheduling']['endDetails']['dateGmt'] );
	}
}
