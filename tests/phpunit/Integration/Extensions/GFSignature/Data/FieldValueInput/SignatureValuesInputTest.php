<?php
/**
 * Tests the SignatureValuesInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Extensions\GFSignature\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Extensions\GFSignature\Data\FieldValueInput;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Extensions\GFSignature\Data\FieldValueInput\SignatureValuesInput;

/**
 * Class - SignatureValuesInputTest
 */
#[\PHPUnit\Framework\Attributes\RequiresMethod( 'GFSignature', 'get_instance' )]
#[CoversClass( SignatureValuesInput::class )]
class SignatureValuesInputTest extends GFGraphQLTestCase {
	/**
	 * A 1x1 png signature.
	 */
	private const SIGNATURE = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

	/**
	 * A required text field.
	 */
	private const TEXT_FIELD = [
		'id'         => 2,
		'type'       => 'text',
		'label'      => 'Text',
		'isRequired' => true,
	];

	/**
	 * Tests that a signature that isn't a base-64 encoded png is rejected, and no image is saved.
	 *
	 * @param string $signature The submitted signature.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'invalidSignatureProvider' )]
	public function testInvalidSignatureIsRejected( string $signature ): void {
		wp_set_current_user( $this->admin->ID );

		$images = glob( \GFSignature::get_signatures_folder() . '*.png' );

		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'    => 1,
						'type'  => 'signature',
						'label' => 'Signature',
					],
				],
			]
		);

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfFormInput! ) { submitGfForm( input: $input ) { errors { message } } }',
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'fieldValues' => [
							[
								'id'    => 1,
								'value' => $signature,
							],
						],
					],
				],
			]
		);

		$this->assertSame( 'An invalid signature image was provided. Image must be a base-64 encoded png.', $actual['errors'][0]['message'] );
		$this->assertSame( $images, glob( \GFSignature::get_signatures_folder() . '*.png' ) );
	}

	/**
	 * Tests that validating a form checks the signature without keeping its image.
	 */
	public function testValidateFormDoesNotSaveSignature(): void {
		$images  = $this->get_signature_images();
		$form_id = $this->create_signature_form();

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: ValidateGfFormInput! ) { validateGfForm( input: $input ) { isValid errors { message } } }',
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'fieldValues' => [
							[
								'id'    => 1,
								'value' => self::SIGNATURE,
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertTrue( $actual['data']['validateGfForm']['isValid'] );
		$this->assertNull( $actual['data']['validateGfForm']['errors'] );
		$this->assertSame( $images, $this->get_signature_images() );
	}

	/**
	 * Tests that a submission keeps the signature image of its entry.
	 */
	public function testSubmissionKeepsSignature(): void {
		$form_id = $this->create_signature_form();

		$actual = $this->submit_signature( $form_id );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertSignatureOfEntryExists( $form_id );
	}

	/**
	 * Tests that the signature image is kept when Gravity Forms fails after it saved the entry, even if the entry was trashed.
	 */
	public function testSubmissionFailingAfterSaveKeepsSignature(): void {
		$form_id = $this->create_signature_form();

		add_action(
			'gform_after_submission_' . $form_id,
			static function ( $entry ) {
				\GFAPI::update_entry_property( $entry['id'], 'status', 'trash' );

				throw new \Exception( 'Failed after the entry was saved.' );
			}
		);

		$actual = $this->submit_signature( $form_id );

		$this->assertStringEndsWith( 'Failed after the entry was saved.', $actual['errors'][0]['message'] );
		$this->assertSignatureOfEntryExists( $form_id );
	}

	/**
	 * Tests that the signature image is kept when Gravity Forms fails after it saved the draft.
	 */
	public function testDraftFailingAfterSaveKeepsSignature(): void {
		global $wpdb;

		$form_id = $this->create_signature_form();

		add_action(
			'gform_incomplete_submission_post_save',
			static function () {
				throw new \Exception( 'Failed after the draft was saved.' );
			}
		);

		$actual = $this->submit_signature( $form_id, [ 'saveAsDraft' => true ] );

		$this->assertStringEndsWith( 'Failed after the draft was saved.', $actual['errors'][0]['message'] );

		$submission = json_decode( $wpdb->get_var( $wpdb->prepare( 'SELECT submission FROM %i WHERE form_id = %d', \GFFormsModel::get_draft_submissions_table_name(), $form_id ) ), true ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$filename   = $submission['submitted_values'][1];

		$this->assertFileExists( \GFSignature::get_signatures_folder() . $filename );

		unlink( \GFSignature::get_signatures_folder() . $filename );
	}

	/**
	 * Tests that the signature image is deleted when Gravity Forms rejects the submission before saving it.
	 */
	public function testRejectedSubmissionDeletesSignature(): void {
		$images  = $this->get_signature_images();
		$form_id = $this->create_signature_form();

		// Limit the form to no entries.
		$form                      = \GFAPI::get_form( $form_id );
		$form['limitEntries']      = true;
		$form['limitEntriesCount'] = 0;
		\GFAPI::update_form( $form );

		$actual = $this->submit_signature( $form_id );

		$this->assertStringContainsString( 'This form is no longer accepting new submissions.', $actual['errors'][0]['message'] );
		$this->assertSame( $images, $this->get_signature_images() );
	}

	/**
	 * Tests that a submission that fails validation doesn't keep the signature image.
	 */
	public function testFailedSubmissionDeletesSignature(): void {
		$images  = $this->get_signature_images();
		$form_id = $this->create_signature_form( self::TEXT_FIELD );

		$actual = $this->submit_signature( $form_id );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNull( $actual['data']['submitGfForm']['entry'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertSame( $images, $this->get_signature_images() );
	}

	/**
	 * Tests that submitting a page of a multi-page form doesn't keep the signature image.
	 */
	public function testPageSubmissionDeletesSignature(): void {
		$images  = $this->get_signature_images();
		$form_id = $this->create_signature_form(
			[
				'id'         => 3,
				'type'       => 'page',
				'pageNumber' => 2,
			],
			[ 'pageNumber' => 2 ] + self::TEXT_FIELD,
		);

		$actual = $this->submit_signature(
			$form_id,
			[
				'sourcePage' => 1,
				'targetPage' => 2,
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertSame( 2, $actual['data']['submitGfForm']['targetPageNumber'] );
		$this->assertNull( $actual['data']['submitGfForm']['entry'] );
		$this->assertSame( $images, $this->get_signature_images() );
	}

	/**
	 * Tests that the signature image isn't kept when a later field value is rejected.
	 */
	public function testRejectedFieldValueDeletesSignature(): void {
		$images  = $this->get_signature_images();
		$form_id = $this->create_signature_form( self::TEXT_FIELD );

		$actual = $this->submit_signature(
			$form_id,
			[],
			[
				'id'          => 2,
				'emailValues' => [ 'value' => 'test@example.com' ],
			]
		);

		$this->assertSame( 'Mutation not processed. Field 2 requires the use of `value`.', $actual['errors'][0]['message'] );
		$this->assertSame( $images, $this->get_signature_images() );
	}

	/**
	 * Tests that a draft keeps the signature image, even when the values wouldn't pass validation.
	 */
	public function testDraftKeepsSignature(): void {
		$images  = $this->get_signature_images();
		$form_id = $this->create_signature_form( self::TEXT_FIELD );

		$actual = $this->submit_signature( $form_id, [ 'saveAsDraft' => true ] );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['resumeToken'] );

		$new_images = array_diff( $this->get_signature_images(), $images );
		$this->assertCount( 1, $new_images );

		array_map( 'unlink', $new_images );
	}

	/**
	 * Tests that a draft update that fails validation doesn't keep the new signature image.
	 */
	public function testFailedDraftUpdateDeletesSignature(): void {
		$images  = $this->get_signature_images();
		$form_id = $this->create_signature_form(
			[
				'id'    => 2,
				'type'  => 'email',
				'label' => 'Email',
			]
		);

		$resume_token = $this->submit_signature( $form_id, [ 'saveAsDraft' => true ] )['data']['submitGfForm']['entry']['resumeToken'];
		$draft_images = $this->get_signature_images();

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: UpdateGfDraftEntryInput! ) { updateGfDraftEntry( input: $input ) { errors { id } } }',
				'variables' => [
					'input' => [
						'id'             => $resume_token,
						'idType'         => 'RESUME_TOKEN',
						'shouldValidate' => true,
						'fieldValues'    => [
							[
								'id'    => 1,
								'value' => self::SIGNATURE,
							],
							[
								'id'          => 2,
								'emailValues' => [ 'value' => 'not-an-email' ],
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEquals( 2, $actual['data']['updateGfDraftEntry']['errors'][0]['id'] );
		$this->assertSame( $draft_images, $this->get_signature_images() );

		array_map( 'unlink', array_diff( $draft_images, $images ) );
	}

	/**
	 * Tests that an entry update that fails validation doesn't keep the new signature image.
	 */
	public function testFailedUpdateDeletesSignature(): void {
		$images  = $this->get_signature_images();
		$form_id = $this->create_signature_form(
			[
				'id'    => 2,
				'type'  => 'email',
				'label' => 'Email',
			]
		);

		$entry_id     = $this->submit_signature( $form_id )['data']['submitGfForm']['entry']['id'];
		$entry_images = $this->get_signature_images();

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: UpdateGfEntryInput! ) { updateGfEntry( input: $input ) { errors { id } } }',
				'variables' => [
					'input' => [
						'id'          => $entry_id,
						'fieldValues' => [
							[
								'id'    => 1,
								'value' => self::SIGNATURE,
							],
							[
								'id'          => 2,
								'emailValues' => [ 'value' => 'not-an-email' ],
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEquals( 2, $actual['data']['updateGfEntry']['errors'][0]['id'] );
		$this->assertSame( $entry_images, $this->get_signature_images() );

		array_map( 'unlink', array_diff( $entry_images, $images ) );
	}

	/**
	 * Creates a form with a required signature field.
	 *
	 * @param array<string,mixed> ...$fields Any other fields to add.
	 */
	private function create_signature_form( array ...$fields ): int {
		wp_set_current_user( $this->admin->ID );

		$signature = [
			'id'         => 1,
			'type'       => 'signature',
			'label'      => 'Signature',
			'isRequired' => true,
		];

		return $this->create_form( [ 'fields' => [ $signature, ...$fields ] ] );
	}

	/**
	 * Runs `submitGfForm` with a signature.
	 *
	 * @param int                 $form_id      The form ID.
	 * @param array<string,mixed> $input        Any other mutation input.
	 * @param array<string,mixed> ...$values    Any other field values.
	 *
	 * @return array<string,mixed>
	 */
	private function submit_signature( int $form_id, array $input = [], array ...$values ): array {
		$signature = [
			'id'    => 1,
			'value' => self::SIGNATURE,
		];

		return $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfFormInput! ) { submitGfForm( input: $input ) { entry { id ... on GfDraftEntry { resumeToken } } errors { message } targetPageNumber } }',
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'fieldValues' => [ $signature, ...$values ],
					] + $input,
				],
			]
		);
	}

	/**
	 * Gets the signature images in GF Signature's folder.
	 *
	 * @return string[]
	 */
	private function get_signature_images(): array {
		return glob( \GFSignature::get_signatures_folder() . '*.png' ) ?: [];
	}

	/**
	 * Asserts that the signature image of the form's entry exists, and deletes it.
	 *
	 * @param int $form_id The form ID.
	 */
	private function assertSignatureOfEntryExists( int $form_id ): void {
		$entries = \GFAPI::get_entries( $form_id );

		$this->assertCount( 1, $entries );
		$this->assertStringEndsWith( '.png', $entries[0][1] );
		$this->assertFileExists( \GFSignature::get_signatures_folder() . $entries[0][1] );

		unlink( \GFSignature::get_signatures_folder() . $entries[0][1] );
	}

	/**
	 * Data provider for testInvalidSignatureIsRejected().
	 *
	 * @return array<string,array{0:string}>
	 */
	public static function invalidSignatureProvider(): array {
		return [
			'not a png'                   => [ 'data:image/jpeg;base64,aGVsbG8=' ],
			'not base-64'                 => [ 'data:image/png;utf8,hello' ],
			'no image data'               => [ 'data:image/png;base64,!!!!' ],
			'png data URI of other bytes' => [ 'data:image/png;base64,' . base64_encode( 'hello' ) ],
		];
	}
}
