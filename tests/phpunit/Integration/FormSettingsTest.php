<?php
/**
 * Tests the form settings fields.
 *
 * @package Tests\WPGraphQL\GF
 */

namespace Tests\WPGraphQL\GF\Integration;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Model\Form as FormModel;
use WPGraphQL\GF\Registry\FieldInputRegistry;
use WPGraphQL\GF\Type\WPInterface\FieldInputSetting\InputWithName;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithFileExtensions;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithFileSize;
use WPGraphQL\GF\Type\WPInterface\FieldWithPersonalData;
use WPGraphQL\GF\Type\WPInterface\FormField;
use WPGraphQL\GF\Type\WPObject\Form\Form;
use WPGraphQL\GF\Type\WPObject\Form\FormConfirmation;
use WPGraphQL\GF\Type\WPObject\Form\FormNotification;
use WPGraphQL\GF\Type\WPObject\Form\FormSaveAndContinue;

/**
 * Class - FormSettingsTest
 */
#[CoversClass( FieldInputRegistry::class )]
#[CoversClass( FieldWithFileExtensions::class )]
#[CoversClass( FieldWithFileSize::class )]
#[CoversClass( FieldWithPersonalData::class )]
#[CoversClass( Form::class )]
#[CoversClass( FormConfirmation::class )]
#[CoversClass( FormField::class )]
#[CoversClass( FormModel::class )]
#[CoversClass( FormNotification::class )]
#[CoversClass( FormSaveAndContinue::class )]
#[CoversClass( FormsLoader::class )]
#[CoversClass( InputWithName::class )]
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

	/**
	 * Tests settings that are empty.
	 */
	public function testEmptySettings(): void {
		$this->factory()->post->create(
			[
				'post_type'  => 'page',
				'post_title' => 'Latest page',
			]
		);

		$form_id = $this->create_form(
			[
				'save'          => [
					'enabled' => true,
					'button'  => [ 'text' => '' ],
				],
				'confirmations' => [
					'abc' => [
						'id'      => 'abc',
						'name'    => 'Default',
						'type'    => 'message',
						'message' => 'Thanks',
						'pageId'  => '',
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'saveAndContinue { buttonText } confirmations { page { node { title } } }' );

		$this->assertNull( $actual['saveAndContinue']['buttonText'] );
		$this->assertNull( $actual['confirmations'][0]['page'] );
	}

	/**
	 * Tests the field used to identify the user of an entry.
	 */
	public function testPersonalDataIdentificationField(): void {
		$query = 'personalData { dataPolicies { identificationFieldDatabaseId } } formFields { nodes { ... on TextField { personalData { isIdentificationField } } } }';

		$get_args = static fn ( string $field ): array => [
			'personalData' => [
				'exportingAndErasing' => [
					'enabled'             => true,
					'identificationField' => $field,
				],
			],
		];

		$actual = $this->query_form( $this->create_form( $get_args( '1' ) ), $query );
		$this->assertSame( 1, $actual['personalData']['dataPolicies']['identificationFieldDatabaseId'] );
		$this->assertTrue( $actual['formFields']['nodes'][0]['personalData']['isIdentificationField'] );

		// The user that created the entry isn't a form field.
		$actual = $this->query_form( $this->create_form( $get_args( 'created_by' ) ), $query );
		$this->assertNull( $actual['personalData']['dataPolicies']['identificationFieldDatabaseId'] );
		$this->assertFalse( $actual['formFields']['nodes'][0]['personalData']['isIdentificationField'] );
	}

	/**
	 * Tests field settings that Gravity Forms stores in different formats.
	 */
	public function testFieldSettings(): void {
		$upload_size = static fn (): int => (int) ( 2.5 * MB_IN_BYTES );
		add_filter( 'upload_size_limit', $upload_size );

		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'                => 1,
						'type'              => 'fileupload',
						'label'             => 'File',
						'allowedExtensions' => '.jpg, png,',
					],
					[
						'id'     => 2,
						'type'   => 'name',
						'label'  => 'Name',
						'inputs' => array_map(
							static fn ( string $label, int $index ): array => [
								'id'                => '2.' . $index,
								'label'             => $label,
								'enableChoiceValue' => 2 === $index,
							],
							[ 'Prefix', 'First', 'Middle', 'Last', 'Suffix' ],
							[ 2, 3, 4, 6, 8 ]
						),
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'formFields { nodes { ... on FileUploadField { maxFileSize allowedExtensions } ... on NameField { inputs { ... on NameInputProperty { hasChoiceValue } } } } }' );

		remove_filter( 'upload_size_limit', $upload_size );

		$nodes = $actual['formFields']['nodes'];
		$this->assertSame( 2, $nodes[0]['maxFileSize'] );
		$this->assertSame( [ 'jpg', 'png' ], $nodes[0]['allowedExtensions'] );
		$this->assertSame( [ true, false, false, false, false ], array_column( $nodes[1]['inputs'], 'hasChoiceValue' ) );
	}

	/**
	 * Tests the inputs of Multiple Choice fields that use checkboxes.
	 */
	public function testMultipleChoiceInputs(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'        => 1,
						'type'      => 'multi_choice',
						'inputType' => 'checkbox',
						'label'     => 'Choices',
						'choices'   => [
							[
								'text'  => 'One',
								'value' => 'one',
							],
						],
						'inputs'    => [
							[
								'id'    => '1.1',
								'label' => 'One',
							],
						],
					],
				],
			]
		);

		$actual = $this->query_form( $form_id, 'formFields { nodes { ... on MultiChoiceField { inputs { __typename id label } } } }' );

		$this->assertSame(
			[
				'__typename' => 'CheckboxInputProperty',
				'id'         => 1.1,
				'label'      => 'One',
			],
			$actual['formFields']['nodes'][0]['inputs'][0]
		);
	}

	/**
	 * Tests that `gform_pre_render` gets the same arguments as in Gravity Forms.
	 */
	public function testPreRenderArguments(): void {
		$form_id = $this->create_form( [] );
		$args    = [];
		$filter  = static function ( $form, $ajax, $field_values, $context ) use ( &$args ) {
			$args = [ $ajax, $field_values, $context ];

			return $form;
		};

		add_filter( 'gform_pre_render', $filter, 10, 4 );
		$this->query_form( $form_id, 'title' );
		remove_filter( 'gform_pre_render', $filter );

		$this->assertSame( [ false, [], 'form_display' ], $args );
	}
}
