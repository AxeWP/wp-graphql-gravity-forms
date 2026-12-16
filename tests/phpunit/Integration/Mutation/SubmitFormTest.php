<?php
/**
 * Test submitGfForm mutation .
 *
 * @package Tests\WPGraphQL\GF\Integration\Mutation
 */

namespace Tests\WPGraphQL\GF\Integration\Mutation;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\FooPostImage;
use Tests\WPGraphQL\GF\Helper\GFHelpers\GFHelpers;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Connection\FormFieldsConnection;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Mutation\SubmitForm;
use WPGraphQL\GF\Type\Enum\FormFieldTypeEnum;
use WPGraphQL\GF\Type\Enum\SubmissionConfirmationTypeEnum;
use WPGraphQL\GF\Type\WPInterface\Entry as EntryInterface;
use WPGraphQL\GF\Type\WPObject\FieldError;
use WPGraphQL\GF\Type\WPObject\Order\OrderItem;
use WPGraphQL\GF\Type\WPObject\Order\OrderItemOption;
use WPGraphQL\GF\Type\WPObject\Order\OrderSummary;
use WPGraphQL\GF\Type\WPObject\SubmissionConfirmation;
use WPGraphQL\GF\Utils\GFUtils;

/**
 * Class - SubmitFormTest
 */
#[CoversClass( EntryInterface::class )]
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( FieldError::class )]
#[CoversClass( FormFieldsConnection::class )]
#[CoversClass( GFUtils::class )]
#[CoversClass( OrderItem::class )]
#[CoversClass( OrderItemOption::class )]
#[CoversClass( OrderSummary::class )]
#[CoversClass( SubmissionConfirmation::class )]
#[CoversClass( SubmissionConfirmationTypeEnum::class )]
#[CoversClass( SubmitForm::class )]
class SubmitFormTest extends GFGraphQLTestCase {
	/**
	 * Tests submitting a form with its global ID.
	 */
	public function testSubmitFormWithGlobalId(): void {
		$helper  = $this->tester->getPropertyHelper( 'TextField' );
		$fields  = [ $this->factory->field->create( $helper->values ) ];
		$form_id = $this->factory->form->create( array_merge( [ 'fields' => $fields ], $this->tester->getFormDefaultArgs() ) );

		$query = $this->submit_mutation();

		$variables = [
			'input' => [
				'id'          => $this->toRelayId( FormsLoader::$name, (string) $form_id ),
				'fieldValues' => [
					[
						'id'    => $fields[0]->id,
						'value' => 'Test',
					],
				],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEquals( $form_id, $actual['data']['submitGfForm']['entry']['form']['databaseId'] );
	}

	/**
	 * Tests that an empty submission returns the form-level error.
	 */
	public function testSubmitFormWithEmptyFieldValues(): void {
		// Create Form.
		$helper  = $this->tester->getPropertyHelper( 'TextField' );
		$fields  = [ $this->factory->field->create( $helper->values ) ];
		$form_id = $this->factory->form->create( array_merge( [ 'fields' => $fields ], $this->tester->getFormDefaultArgs() ) );

		$query = $this->submit_mutation();

		// Test with errors.

		$variables = [
			'input' => [
				'id'          => $form_id,
				'saveAsDraft' => false,
				'entryMeta'   => null,
				'fieldValues' => [],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		// The form-level error makes \GFAPI::submit_form() return a WP_Error.
		$this->assertArrayHasKey( 'errors', $actual );
		$this->assertStringContainsString( 'At least one field must be filled out', $actual['errors'][0]['message'] );
		$this->assertEmpty( $actual['data']['submitGfForm'] );
	}

	public function testSubmitForm(): void {
		// Create Form.
		$helper  = $this->tester->getPropertyHelper( 'TextField' );
		$fields  = [ $this->factory->field->create( $helper->values ) ];
		$form_id = $this->factory->form->create( array_merge( [ 'fields' => $fields ], $this->tester->getFormDefaultArgs() ) );

		$query = $this->submit_mutation();

		$variables = [
			'input' => [
				'id'          => $form_id,
				'saveAsDraft' => false,
				'entryMeta'   => null,
				'fieldValues' => [
					[
						'id'    => $fields[0]->id,
						'value' => 'Test',
					],
				],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEmpty( $actual['data']['submitGfForm']['resumeUrl'] );

		// Confirmation.
		$this->assertEquals( 'MESSAGE', $actual['data']['submitGfForm']['confirmation']['type'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['confirmation']['message'] );

		// Entry.
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['databaseId'] );
		$this->assertEquals( $form_id, $actual['data']['submitGfForm']['entry']['form']['databaseId'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['dateCreated'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['dateCreatedGmt'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['dateUpdated'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['dateUpdatedGmt'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['ip'] );
		$this->assertFalse( $actual['data']['submitGfForm']['entry']['isDraft'] );
		$this->assertTrue( $actual['data']['submitGfForm']['entry']['isSubmitted'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['sourceUrl'] );
		$this->assertEmpty( $actual['data']['submitGfForm']['entry']['userAgent'] );
	}

	/**
	 * Tests that a validation error on an unsupported field is still returned, without its connected field.
	 */
	public function testSubmitFormWithUnsupportedFieldError(): void {
		$fields = [
			$this->factory->field->create( $this->tester->getPropertyHelper( 'TextField', [ 'id' => 1 ] )->values ),
			\GF_Fields::create(
				[
					'id'     => 2,
					'type'   => 'repeater',
					'label'  => 'Attendees',
					'fields' => [
						[
							'id'    => 3,
							'type'  => 'text',
							'label' => 'Name',
						],
					],
				]
			),
		];

		$form_id = $this->factory->form->create( array_merge( [ 'fields' => $fields ], $this->tester->getFormDefaultArgs() ) );

		$query     = '
			mutation ( $input: SubmitGfFormInput! ) {
				submitGfForm( input: $input ) {
					errors {
						id
						connectedFormField {
							databaseId
						}
					}
				}
			}
		';
		$variables = [
			'input' => [
				'id'          => $form_id,
				'fieldValues' => [
					[
						'id'    => 1,
						'value' => 'Test',
					],
				],
			],
		];

		// Gravity Forms < 3.2 doesn't validate an empty required Repeater field, so fail it with the filter instead.
		$hook   = 'gform_field_validation_' . $form_id . '_2';
		$filter = static fn (): array => [
			'is_valid' => false,
			'message'  => 'Invalid attendees.',
		];

		add_filter( $hook, $filter );
		$actual = $this->graphql( compact( 'query', 'variables' ) );
		remove_filter( $hook, $filter );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEquals(
			[
				[
					'id'                 => 2,
					'connectedFormField' => null,
				],
			],
			$actual['data']['submitGfForm']['errors']
		);
	}

	public function testSubmitWithUrlConfirmation(): void {
		// Create Form.
		$helper = $this->tester->getPropertyHelper( 'TextField' );
		$fields = [ $this->factory->field->create( $helper->values ) ];

		$form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => $fields ],
				$this->tester->getFormDefaultArgs(),
				[
					'confirmations' => [
						[
							'id'          => '1',
							'name'        => 'Default Confirmation',
							'type'        => 'REDIRECT',
							'url'         => 'https://example.com/test',
							'queryString' => 'foo=bar',
							'pageId'      => '',
							'eventId'     => '',
							'eventDelay'  => '',
							'message'     => '',
							'cssClass'    => '',
						],
					],
				]
			)
		);

		$query = $this->submit_mutation();

		$variables = [
			'input' => [
				'id'          => $form_id,
				'saveAsDraft' => false,
				'entryMeta'   => null,
				'fieldValues' => [
					[
						'id'    => $fields[0]->id,
						'value' => 'Test',
					],
				],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEmpty( $actual['data']['submitGfForm']['resumeUrl'] );

		$this->assertEquals( 'REDIRECT', $actual['data']['submitGfForm']['confirmation']['type'] );
		$this->assertStringContainsString( 'https://example.com/test', $actual['data']['submitGfForm']['confirmation']['url'] );
	}

	public function testSubmitWithPageConfirmation(): void {
		// Create page.
		$page_id = $this->factory()->post->create(
			[
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Testing Submit with Page Confirmation',
			]
		);

		// Create Form.
		$helper  = $this->tester->getPropertyHelper( 'TextField' );
		$fields  = [ $this->factory->field->create( $helper->values ) ];
		$form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => $fields ],
				$this->tester->getFormDefaultArgs(),
				[
					'confirmations' => [
						[
							'id'          => '1',
							'name'        => 'Default Confirmation',
							'type'        => 'page',
							'url'         => '',
							'queryString' => 'foo=bar',
							'pageId'      => $page_id,
							'eventId'     => '',
							'eventDelay'  => '',
							'message'     => '',
							'cssClass'    => '',
						],
					],
				]
			)
		);

		$query = $this->submit_mutation();

		$variables = [
			'input' => [
				'id'          => $form_id,
				'saveAsDraft' => false,
				'entryMeta'   => null,
				'fieldValues' => [
					[
						'id'    => $fields[0]->id,
						'value' => 'Test',
					],
				],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEmpty( $actual['data']['submitGfForm']['resumeUrl'] );

		$this->assertEquals( 'REDIRECT', $actual['data']['submitGfForm']['confirmation']['type'] );
		$this->assertEquals( $page_id, $actual['data']['submitGfForm']['confirmation']['pageId'] );
		$this->assertEquals( $page_id, $actual['data']['submitGfForm']['confirmation']['page']['node']['databaseId'] );
	}

	public function testSubmitWithLoggedInUser(): void {
		// Create Form.
		$helper  = $this->tester->getPropertyHelper( 'TextField' );
		$fields  = [ $this->factory->field->create( $helper->values ) ];
		$form_id = $this->factory->form->create( array_merge( [ 'fields' => $fields ], $this->tester->getFormDefaultArgs() ) );

		$query = $this->submit_mutation();

		$variables = [
			'input' => [
				'id'          => $form_id,
				'saveAsDraft' => false,
				'entryMeta'   => null,
				'fieldValues' => [
					[
						'id'    => $fields[0]->id,
						'value' => 'Test',
					],
				],
			],
		];

		wp_set_current_user( $this->admin->ID );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEmpty( $actual['data']['submitGfForm']['resumeUrl'] );

		$this->assertEquals( $this->admin->ID, $actual['data']['submitGfForm']['entry']['createdBy']['databaseId'] );
		$this->assertEquals( $this->admin->ID, $actual['data']['submitGfForm']['entry']['createdByDatabaseId'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['createdById'] );
	}

	/**
	 * Tests that logged-in users can submit login-gated forms, which Gravity Forms checks with a form nonce.
	 *
	 * @param bool $save_as_draft Whether to save the submission as a draft.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'loginGatedSubmissionProvider' )]
	public function testSubmitLoginGatedFormWhenLoggedIn( bool $save_as_draft ): void {
		$form_id = $this->create_form( [ 'requireLogin' => true ] );
		$user_id = $this->factory()->user->create( [ 'role' => 'subscriber' ] );

		wp_set_current_user( $user_id );
		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfFormInput! ) {
					submitGfForm( input: $input ) {
						errors { message }
						entry {
							createdByDatabaseId
							... on GfDraftEntry { resumeToken }
						}
					}
				}',
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'saveAsDraft' => $save_as_draft,
						'fieldValues' => [
							[
								'id'    => 1,
								'value' => 'Logged in',
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertSame( $user_id, $actual['data']['submitGfForm']['entry']['createdByDatabaseId'] );
		$this->assertSame( $save_as_draft, ! empty( $actual['data']['submitGfForm']['entry']['resumeToken'] ) );
	}

	/**
	 * Data provider for testSubmitLoginGatedFormWhenLoggedIn().
	 *
	 * @return array<string,array{0:bool}>
	 */
	public static function loginGatedSubmissionProvider(): array {
		return [
			'entry' => [ false ],
			'draft' => [ true ],
		];
	}

	public function testSubmitWithEntryMeta(): void {
		// Create Form.
		$helper  = $this->tester->getPropertyHelper( 'TextField' );
		$fields  = [ $this->factory->field->create( $helper->values ) ];
		$form_id = $this->factory->form->create( array_merge( [ 'fields' => $fields ], $this->tester->getFormDefaultArgs() ) );

		$query = $this->submit_mutation();

		$variables = [
			'input' => [
				'id'          => $form_id,
				'saveAsDraft' => false,
				'entryMeta'   => [
					'createdById'    => $this->admin->ID,
					'dateCreatedGmt' => '2020-01-01 00:00:00',
					'ip'             => '10.0.0.1',
					'sourceUrl'      => 'https://example.com',
					'userAgent'      => 'Test',
				],
				'fieldValues' => [
					[
						'id'    => $fields[0]->id,
						'value' => 'Test',
					],
				],
			],
		];

		// Guests can't submit the form as another user.
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $actual );
		$this->assertSame( 0, \GFAPI::count_entries( $form_id ) );

		// Users with the capability can.
		wp_set_current_user( $this->admin->ID );
		$variables['input']['entryMeta']['createdById'] = $this->factory()->user->create();

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEmpty( $actual['data']['submitGfForm']['resumeUrl'] );

		$this->assertEquals( $variables['input']['entryMeta']['createdById'], $actual['data']['submitGfForm']['entry']['createdByDatabaseId'] );

		$this->assertEquals( $variables['input']['entryMeta']['dateCreatedGmt'], $actual['data']['submitGfForm']['entry']['dateCreatedGmt'] );
		$this->assertEquals( $variables['input']['entryMeta']['ip'], $actual['data']['submitGfForm']['entry']['ip'] );
		$this->assertEquals( $variables['input']['entryMeta']['sourceUrl'], $actual['data']['submitGfForm']['entry']['sourceUrl'] );
		$this->assertEquals( $variables['input']['entryMeta']['userAgent'], $actual['data']['submitGfForm']['entry']['userAgent'] );
	}

	/**
	 * Tests that a single product submitted only through its quantity field gets its fixed name and price.
	 */
	public function testSubmitQuantityAddsSingleProductNameAndPrice(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'              => 1,
						'type'            => 'product',
						'inputType'       => 'singleproduct',
						'label'           => 'Widget',
						'basePrice'       => '$5.00',
						'disableQuantity' => true,
						'inputs'          => [
							[
								'id'    => '1.1',
								'label' => 'Name',
							],
							[
								'id'    => '1.2',
								'label' => 'Price',
							],
							[
								'id'    => '1.3',
								'label' => 'Quantity',
							],
						],
					],
					[
						'id'           => 2,
						'type'         => 'quantity',
						'inputType'    => 'number',
						'label'        => 'Quantity',
						'productField' => 1,
					],
				],
			]
		);

		$actual = $this->submit_form(
			$form_id,
			[
				[
					'id'    => 2,
					'value' => '3',
				],
			]
		);

		$this->assertEmpty( $actual['errors'] );

		$entry = \GFAPI::get_entry( $actual['entry']['databaseId'] );
		$this->assertSame( 'Widget', $entry['1.1'] );
		$this->assertSame( '$5.00', $entry['1.2'] );
	}

	/**
	 * Tests that the entry meta is sanitized, and invalid IP addresses are ignored.
	 */
	public function testSubmitSanitizesEntryMeta(): void {
		$field   = $this->factory->field->create( $this->tester->getPropertyHelper( 'TextField' )->values );
		$form_id = $this->factory->form->create( array_merge( $this->tester->getFormDefaultArgs(), [ 'fields' => [ $field ] ] ) );

		$actual = $this->graphql(
			[
				'query'     => $this->submit_mutation(),
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'entryMeta'   => [
							'ip'        => 'not-an-ip',
							'sourceUrl' => 'javascript:alert(1)',
							'userAgent' => '<script>alert(1)</script>Agent',
						],
						'fieldValues' => [
							[
								'id'    => $field->id,
								'value' => 'Test',
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );

		$entry = \GFAPI::get_entry( $actual['data']['submitGfForm']['entry']['databaseId'] );
		$this->assertSame( [ \GFFormsModel::get_ip(), '', 'Agent' ], [ $entry['ip'], $entry['source_url'], $entry['user_agent'] ] );
	}

	/**
	 * Tests that a draft saved with entry meta keeps its values, and saves them the way Gravity Forms does.
	 */
	public function testSubmitDraftWithEntryMeta(): void {
		$form_id = $this->create_form();

		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfFormInput! ) { submitGfForm( input: $input ) { entry { ... on GfDraftEntry { resumeToken } } errors { message } } }',
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'saveAsDraft' => true,
						'entryMeta'   => [ 'userAgent' => 'Agent' ],
						'fieldValues' => [
							[
								'id'    => 1,
								'value' => 'Draft value',
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );

		$submission = GFUtils::get_draft_submission( $actual['data']['submitGfForm']['entry']['resumeToken'] );
		$this->assertSame( 'Agent', $submission['partial_entry']['user_agent'] );
		$this->assertSame( 'Draft value', $submission['submitted_values'][1] );
		$this->assertSame( [], $submission['field_values'] );
	}

	/**
	 * Tests that the IP address isn't saved if the form prevents it.
	 */
	public function testSubmitWithPreventedIp(): void {
		$field   = $this->factory->field->create( $this->tester->getPropertyHelper( 'TextField' )->values );
		$form_id = $this->factory->form->create(
			array_merge(
				$this->tester->getFormDefaultArgs(),
				[
					'fields'       => [ $field ],
					'personalData' => [ 'preventIP' => true ],
				]
			)
		);

		$actual = $this->graphql(
			[
				'query'     => $this->submit_mutation(),
				'variables' => [
					'input' => [
						'id'          => $form_id,
						'entryMeta'   => [ 'ip' => '10.0.0.1' ],
						'fieldValues' => [
							[
								'id'    => $field->id,
								'value' => 'Test',
							],
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );

		$entry_id = $actual['data']['submitGfForm']['entry']['databaseId'];
		$this->assertEmpty( \GFAPI::get_entry( $entry_id )['ip'] );
	}

	public function testSubmitWithPostCreation(): void {
		// Copy the test image file to /tmp for the test.
		copy( dirname( __DIR__, 2 ) . '/Fixtures/files/img1.png', '/tmp/img1.png' );
		$stat  = stat( dirname( '/tmp/img1.png' ) );
		$perms = $stat['mode'] & 0000666;
		@chmod( '/tmp/img1.png', $perms );

		add_filter( 'gform_gf_field_create', [ $this, 'mock_post_image_field' ], 10, 2 );

		$category = $this->factory->category->create_and_get();
		$tag      = $this->factory->tag->create_and_get();

		// Create Form.
		$fields = [
			// Post Title.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PostTitleField' )->values,
					[
						'id' => 1,
					]
				)
			),
			// Post Excerpt.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PostExcerptField' )->values,
					[
						'id' => 2,
					]
				)
			),
			// Post Content.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PostContentField' )->values,
					[
						'id' => 3,
					]
				)
			),
			// Post Category.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PostCategoryField' )->values,
					[
						'id'        => 4,
						'inputType' => 'select',
						'choices'   => [
							[
								'text'       => $category->name,
								'value'      => $category->term_id,
								'isSelected' => false,
							],
							[
								'text'       => 'Uncategorized',
								'value'      => '1',
								'isSelected' => true,
							],
						],
					]
				)
			),
			// Post Tag.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PostTagsField' )->values,
					[
						'id'        => 5,
						'inputType' => 'text',
					]
				)
			),
			// Post Image.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PostImageField' )->values,
					[
						'id' => 6,
					]
				)
			),
		];
		$form_id = $this->factory->form->create(
			array_merge(
				$this->tester->getFormDefaultArgs(),
				[
					'fields'                 => $fields,
					'useCurrentUserAsAuthor' => true,
					'postStatus'             => 'draft',
					'postAuthor'             => $this->admin->ID,
					'postFormat'             => 0,
				],
			)
		);

		$query = $this->submit_mutation();

		$variables = [
			'input' => [
				'id'          => $form_id,
				'saveAsDraft' => false,
				'fieldValues' => [
					// Post Title.
					[
						'id'    => $fields[0]->id,
						'value' => 'Test title',
					],
					// Post Excerpt.
					[
						'id'    => $fields[1]->id,
						'value' => 'Test excerpt',
					],
					// Post content.
					[
						'id'    => $fields[2]->id,
						'value' => 'Test content',
					],
					// Post Category.
					[
						'id'    => $fields[3]->id,
						'value' => (string) $fields[3]->choices[0]['value'],
					],
					// Post Tags.
					[
						'id'    => $fields[4]->id,
						'value' => $tag->name,
					],
					// Post Image.
					[
						'id'          => $fields[5]->id,
						'imageValues' => [
							'altText'     => 'someAlt',
							'caption'     => 'someCaption',
							'description' => 'someDesc',
							'title'       => 'someTitle',
							'image'       => [
								'name'     => 'img1.png',
								'type'     => 'image/png',
								'size'     => filesize( '/tmp/img1.png' ),
								'tmp_name' => '/tmp/img1.png',
							],
						],
					],
				],
			],
		];

		wp_set_current_user( $this->admin->ID );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['postDatabaseId'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['post']['databaseId'] );

		$this->assertEquals( 'Test title', $actual['data']['submitGfForm']['entry']['post']['title'] );
		$this->assertStringContainsString( 'Test excerpt', $actual['data']['submitGfForm']['entry']['post']['excerpt'] );
		$this->assertStringContainsString( 'Test content', $actual['data']['submitGfForm']['entry']['post']['content'] );
		$this->assertEquals( $this->admin->ID, $actual['data']['submitGfForm']['entry']['post']['author']['node']['databaseId'] );
		$this->assertEquals( $category->term_id, $actual['data']['submitGfForm']['entry']['post']['categories']['nodes'][0]['databaseId'] );
		$this->assertEquals( $tag->term_id, $actual['data']['submitGfForm']['entry']['post']['tags']['nodes'][0]['databaseId'] );
		// @todo Featured image.
		$this->assertEmpty( $actual['data']['submitGfForm']['entry']['post']['postFormats']['nodes'] );
		$this->assertEquals( 'draft', $actual['data']['submitGfForm']['entry']['post']['status'] );

		// Clean up the copied file.
		if ( file_exists( '/tmp/img1.png' ) ) {
			unlink( '/tmp/img1.png' );
		}
	}

	public function testSubmitWithOrderItems(): void {

		// Create Form.
		$fields = [
			// Single Product With Quantity.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper(
						'ProductField',
						[
							'id'              => 1,
							'inputType'       => 'singleproduct',
							'disableQuantity' => false,
						]
					)->values,
					[
						'inputs' => [
							[
								'id'    => 1.1,
								'label' => 'Name',
								'name'  => null,
							],
							[
								'id'    => 1.2,
								'label' => 'Price',
								'name'  => null,
							],
							[
								'id'    => 1.3,
								'label' => 'Quantity',
								'name'  => null,
							],
						],
					]
				)
			),
			// Single Product No Quantity.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper(
						'ProductField',
						[
							'id'                    => 2,
							'inputType'             => 'singleproduct',
							'autocompleteAttribute' => 'autocomplete',
							'disableQuantity'       => true,
						]
					)->values,
					[

						'inputs' => [
							[
								'id'    => 2.1,
								'label' => 'Name',
								'name'  => null,
							],
							[
								'id'    => 2.2,
								'label' => 'Price',
								'name'  => null,
							],
							[
								'id'    => 2.3,
								'label' => 'Quantity',
								'name'  => null,
							],
						],
					]
				)
			),
			// Quantity.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper(
						'QuantityField',
						[
							'id'                 => 3,
							'inputType'          => 'number',
							'enableAutocomplete' => true,
							'productField'       => 2,
							'rangeMin'           => 1,
							'rangeMax'           => 99,
						]
					)->values,
				)
			),
			// Option.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper(
						'OptionField',
						[
							'id'                => 4,
							'inputType'         => 'radio',
							'productField'      => 2,
							'enablePrice'       => true,
							'enableOtherChoice' => false,
							'noDuplicates'      => false,
						]
					)->values,
				)
			),
			// Shipping.
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'ShippingField' )->values,
					[
						'id'        => 5,
						'inputType' => 'singleshipping',
						'basePrice' => '$5.00',
					]
				)
			),
			// // Total.
			// $this->factory->field->create(
			// array_merge(
			// $this->tester->getPropertyHelper( 'TotalField' )->values,
			// [
			// 'id' => 7,
			// ]
			// )
			// ),
		];
		$form_id = $this->factory->form->create(
			array_merge(
				$this->tester->getFormDefaultArgs(),
				[
					'fields' => $fields,

				],
			)
		);

		$query = $this->submit_mutation();

		$variables = [
			'input' => [
				'id'          => $form_id,
				'saveAsDraft' => false,
				'fieldValues' => [
					// Single Product With Quantity.
					[
						'id'    => $fields[0]->id,
						'value' => '2',
					],
					// Single Product No Quantity.
					[
						'id'            => $fields[1]->id,
						'productValues' => [
							'price' => floatval( preg_replace( '/[^\d\.]/', '', $fields[1]['basePrice'] ) ),
						],
					],
					// Quantity.
					[
						'id'    => $fields[2]->id,
						'value' => '2',
					],
					// Option.
					[
						'id'    => $fields[3]->id,
						'value' => $fields[3]->choices[0]['value'],
					],
					// Shipping.
					[
						'id'    => $fields[4]->id,
						'value' => $fields[4]->basePrice,
					],
				],
			],
		];

		wp_set_current_user( $this->admin->ID );

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['orderSummary'] );
		$this->assertEquals( 'USD', $actual['data']['submitGfForm']['entry']['orderSummary']['currency'] );

		// Test first Order Item.
		$this->assertEquals( $fields[0]->id, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][0]['connectedFormField']['databaseId'] );
		$this->assertEquals( 'USD', $actual['data']['submitGfForm']['entry']['orderSummary']['items'][0]['currency'] );
		$this->assertStringContainsString( $actual['data']['submitGfForm']['entry']['orderSummary']['items'][0]['price'], $fields[0]->basePrice );
		$this->assertEquals( 2, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][0]['quantity'] );
		$expected_subtotal_one = floatval( preg_replace( '/[^\d\.]/', '', $fields[0]->basePrice ) ) * 2;
		$this->assertEquals( $expected_subtotal_one, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][0]['subtotal'] );

		// Test second Order Item.
		$this->assertEquals( $fields[1]->id, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['connectedFormField']['databaseId'] );
		$this->assertEquals( 'USD', $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['currency'] );
		$this->assertStringContainsString( $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['price'], $fields[1]->basePrice );
		$this->assertEquals( 2, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['quantity'] );
		// Test options.
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['options'] );
		$this->assertEquals( $fields[3]->id, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['options'][0]['connectedFormField']['databaseId'] );
		$this->assertEquals( $fields[3]->label, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['options'][0]['fieldLabel'] );
		$this->assertEquals( $fields[3]->choices[0]['value'], $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['options'][0]['name'] );
		$this->assertEquals( $fields[3]->label . ': ' . $fields[3]->choices[0]['value'], $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['options'][0]['optionLabel'] );
		$this->assertEquals( \GFCommon::to_number( $fields[3]->choices[0]['price'] ), $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['options'][0]['price'] );

		$expected_subtotal_two =
		// The product price.
		( floatval( preg_replace( '/[^\d\.]/', '', $fields[1]->basePrice ) ) * 2 ) +
		// The option price.
		( \GFCommon::to_number( $fields[3]->choices[0]['price'] ) * 2 );

		$this->assertEquals( $expected_subtotal_two, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][1]['subtotal'] );

		// Test shipping field.
		$this->assertEquals( $fields[4]->id, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][2]['connectedFormField']['databaseId'] );
		$this->assertEquals( 'USD', $actual['data']['submitGfForm']['entry']['orderSummary']['items'][2]['currency'] );
		$this->assertStringContainsString( $actual['data']['submitGfForm']['entry']['orderSummary']['items'][2]['price'], $fields[4]->basePrice );
		$this->assertTrue( $actual['data']['submitGfForm']['entry']['orderSummary']['items'][2]['isShipping'] );
		$this->assertEquals( 1, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][2]['quantity'] );
		$expected_subtotal_shipping = floatval( preg_replace( '/[^\d\.]/', '', $fields[4]->basePrice ) );
		$this->assertEquals( $expected_subtotal_shipping, $actual['data']['submitGfForm']['entry']['orderSummary']['items'][2]['subtotal'] );

		// Test totals.
		$this->assertEquals( $expected_subtotal_one + $expected_subtotal_two, $actual['data']['submitGfForm']['entry']['orderSummary']['subtotal'] );
		$this->assertEquals( $expected_subtotal_one + $expected_subtotal_two + $expected_subtotal_shipping, $actual['data']['submitGfForm']['entry']['orderSummary']['total'] );
	}

	public function mock_post_image_field( $field, $properties ) {
		if ( 'post_image' !== $field->type || $field instanceof FooPostImage ) {
			return $field;
		}

		return new FooPostImage( $properties );
	}

	/**
	 * Data provider for honeypot submissions.
	 *
	 * @return array<string,array{0:string,1:string,2:?string,3:bool}>
	 */
	public static function honeypotProvider(): array {
		return [
			'empty honeypot'         => [ 'spam', '', 'active', false ],
			'filled honeypot, spam'  => [ 'spam', 'I am a bot', 'spam', true ],
			'filled honeypot, abort' => [ 'abort', 'I am a bot', null, true ],
		];
	}

	/**
	 * Tests submitting a value for the honeypot field (#438).
	 *
	 * @param string  $action          The form's honeypot action.
	 * @param string  $honeypot_value  The value submitted for the honeypot.
	 * @param ?string $expected_status The expected entry status, or null when no entry should be created.
	 * @param bool    $expected_spam   Whether the submission is expected to be marked as spam.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'honeypotProvider' )]
	public function testSubmitWithHoneypot( string $action, string $honeypot_value, ?string $expected_status, bool $expected_spam ): void {
		$form        = $this->create_honeypot_form( $action );
		$form_id     = $form['id'];
		$field_id    = $form['fields'][0]->id;
		$honeypot_id = (int) \GFFormsModel::get_next_field_id( $form['fields'] );

		$query     = $this->honeypot_mutation();
		$variables = [ 'input' => $this->honeypot_input( $form, $honeypot_value ) ];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['confirmation'] );
		$this->assertSame( $expected_spam, $actual['data']['submitGfForm']['isSpam'] );

		if ( null === $expected_status ) {
			$this->assertEmpty( $actual['data']['submitGfForm']['entry'] );
			$this->assertSame( 0, \GFAPI::count_entries( $form_id ) );
		} else {
			$entry_id = $actual['data']['submitGfForm']['entry']['databaseId'];
			$entry    = \GFAPI::get_entry( $entry_id );

			$this->assertSame( $expected_status, $entry['status'] );
			$this->assertSame( 'Test', $entry[ $field_id ] );
			$this->assertArrayNotHasKey( (string) $honeypot_id, $entry );
		}
	}

	/**
	 * Tests that `isSpam` is null when the values aren't valid, since Gravity Forms doesn't check them for spam.
	 */
	public function testSubmitInvalidValuesIsSpamNull(): void {
		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'         => 1,
						'type'       => 'text',
						'label'      => 'Text',
						'isRequired' => true,
					],
					[
						'id'    => 2,
						'type'  => 'text',
						'label' => 'Optional',
					],
				],
			]
		);

		$query     = $this->honeypot_mutation();
		$variables = [
			'input' => [
				'id'          => $form_id,
				'fieldValues' => [
					[
						'id'    => 2,
						'value' => 'Test',
					],
				],
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEquals( 1, $actual['data']['submitGfForm']['errors'][0]['id'] );
		$this->assertNull( $actual['data']['submitGfForm']['isSpam'] );
	}

	/**
	 * Tests that a submission aborted by the honeypot doesn't affect later submissions in the same request.
	 */
	public function testSubmitAfterHoneypotAbort(): void {
		$form = $this->create_honeypot_form( 'abort' );

		$query = '
			mutation SubmitForms( $bot:SubmitGfFormInput!, $human:SubmitGfFormInput! ) {
				bot: submitGfForm(input:$bot) {
					entry {
						... on GfSubmittedEntry {
							databaseId
						}
					}
				}
				human: submitGfForm(input:$human) {
					entry {
						... on GfSubmittedEntry {
							databaseId
						}
					}
				}
			}
		';

		$variables = [
			'bot'   => $this->honeypot_input( $form, 'I am a bot' ),
			'human' => $this->honeypot_input( $form, '' ),
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['bot']['entry'] );
		$this->assertNotEmpty( $actual['data']['human']['entry'] );
		$this->assertSame( 1, \GFAPI::count_entries( $form['id'] ) );
	}

	/**
	 * Tests that a filled honeypot prevents a draft from being saved.
	 */
	public function testSubmitDraftWithHoneypot(): void {
		$form = $this->create_honeypot_form( 'abort' );

		$query     = $this->honeypot_mutation();
		$variables = [ 'input' => $this->honeypot_input( $form, 'I am a bot' ) + [ 'saveAsDraft' => true ] ];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['confirmation'] );
		$this->assertEmpty( $actual['data']['submitGfForm']['entry'] );
		$this->assertEmpty( $actual['data']['submitGfForm']['resumeUrl'] );
	}

	/**
	 * Tests submitting a honeypot value when its input name is filtered.
	 */
	public function testSubmitWithFilteredHoneypotInputName(): void {
		$form = $this->create_honeypot_form( 'spam' );

		$filter = static fn (): string => 'custom_honeypot';
		add_filter( 'gform_honeypot_input_name', $filter );

		$query     = $this->honeypot_mutation();
		$variables = [ 'input' => $this->honeypot_input( $form, 'I am a bot' ) ];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		remove_filter( 'gform_honeypot_input_name', $filter );

		$this->assertArrayNotHasKey( 'errors', $actual );

		$entry_id = $actual['data']['submitGfForm']['entry']['databaseId'];

		$this->assertSame( 'spam', \GFAPI::get_entry( $entry_id )['status'] );
	}

	/**
	 * Creates a form with a text field and the honeypot enabled.
	 *
	 * @param string $action The form's honeypot action.
	 *
	 * @return array<string,mixed> The form object.
	 */
	private function create_honeypot_form( string $action ): array {
		$helper  = $this->tester->getPropertyHelper( 'TextField' );
		$form_id = $this->factory->form->create(
			array_merge(
				$this->tester->getFormDefaultArgs(),
				[
					'fields'         => [ $this->factory->field->create( $helper->values ) ],
					'enableHoneypot' => true,
					'honeypotAction' => $action,
				]
			)
		);

		return \GFAPI::get_form( $form_id );
	}

	/**
	 * Gets the mutation input for a form created with `create_honeypot_form()`.
	 *
	 * @param array<string,mixed> $form           The form object.
	 * @param string              $honeypot_value The value submitted for the honeypot.
	 *
	 * @return array<string,mixed>
	 */
	private function honeypot_input( array $form, string $honeypot_value ): array {
		return [
			'id'          => $form['id'],
			'fieldValues' => [
				[
					'id'    => $form['fields'][0]->id,
					'value' => 'Test',
				],
				[
					'id'    => (int) \GFFormsModel::get_next_field_id( $form['fields'] ),
					'value' => $honeypot_value,
				],
			],
		];
	}

	/**
	 * Gets the mutation used by the honeypot tests.
	 */
	private function honeypot_mutation(): string {
		return '
			mutation SubmitForm( $input:SubmitGfFormInput! ) {
				submitGfForm(input:$input) {
					confirmation {
						type
					}
					entry {
						... on GfSubmittedEntry {
							databaseId
						}
						... on GfDraftEntry {
							resumeToken
						}
					}
					errors {
						id
						message
					}
					isSpam
					resumeUrl
				}
			}
		';
	}

	/**
	 * Creates the mutation.
	 */
	public function submit_mutation(): string {
		return 'mutation SubmitForm( $input:SubmitGfFormInput! ) {
			submitGfForm(input:$input) {
				confirmation{
					message
					page {
						node {
							databaseId
						}
					}
					pageId
					queryString
					type
					url
				}
				entry {
					createdBy {
						databaseId
					}
					createdByDatabaseId
					createdById
					dateCreated
					dateCreatedGmt
					dateUpdated
					dateUpdatedGmt
					form {
						databaseId
					}
					formId
					id
					ip
					isDraft
					isSubmitted
					# orderSummary
					sourceUrl
					userAgent
					... on GfSubmittedEntry {
						databaseId
						postDatabaseId
						post {
							databaseId
							title
							excerpt
							content
							author {
								node {
									databaseId
								}
							}
							categories {
								nodes {
									databaseId
								}
							}
							tags {
								nodes {
									databaseId
								}
							}
							featuredImage {
								node {
									databaseId
								}
							}
							postFormats {
								nodes {
									databaseId
								}
							}
							status
						}
						orderSummary{
							currency
							items{
								connectedFormField {
									type
									databaseId
								}
								currency
								description
								isDiscount
								isLineItem
								isRecurring
								isTrial
								isSetupFee
								isShipping
								isTrial
								name
								options{
									connectedFormField {
										databaseId
									}
									fieldLabel
									name
									optionLabel
									price
								}
								price
								quantity
								section
								subtotal
							}
							subtotal
							total
						}
					}
				}
				errors {
					id
					message
					connectedFormField {
						databaseId
						type
					}
				}
				resumeUrl
			}
		}';
	}

	private function generate_multipage_fields(): array {
		// This will increment as we use them.
		$id          = 1;
		$page_number = 1;

		return [
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'NumberField' )->values,
					[
						'id'         => $id++,
						'pageNumber' => $page_number,
						'isRequired' => true,
					]
				)
			),
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PageField' )->values,
					[
						'id'               => $id++,
						'pageNumber'       => ++$page_number,
						'isRequired'       => false,
						'conditionalLogic' => [
							'actionType' => 'show',
							'logicType'  => 'all',
							'rules'      => [
								[
									'fieldId'  => 1,
									'operator' => 'is',
									'value'    => 2,
								],
							],
						],
					]
				)
			),
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'NumberField' )->values,
					[
						'id'         => $id++,
						'pageNumber' => $page_number,
						'isRequired' => true,
					]
				)
			),
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'PageField' )->values,
					[
						'id'         => $id++,
						'pageNumber' => ++$page_number,
					]
				)
			),
			$this->factory->field->create(
				array_merge(
					$this->tester->getPropertyHelper( 'NumberField' )->values,
					[
						'id'           => $id++,
						'pageNumber'   => $page_number,
						'isRequired'   => true,
						'defaultValue' => 'default value',
					]
				)
			),
		];
	}

	private function multipage_submit_mutation(): string {
		return '
			mutation SubmitMultipageForm( $input:SubmitGfFormInput! ) {
				submitGfForm( input: $input ) {
					confirmation {
						type
					}
					errors {
						id
						message
						connectedFormField {
							databaseId
							type
						}
					}
					entry {
						... on GfSubmittedEntry {
							databaseId
						}
						... on GfDraftEntry {
							resumeToken
						}
					}
					targetPageNumber
					targetPageFormFields {
						nodes {
							id
							databaseId
							type
						}
					}
				}
			}
		';
	}

	public function testSubmitMultipageForm(): void {
		$fields  = $this->generate_multipage_fields();
		$form_id = $this->factory->form->create(
			array_merge(
				[ 'fields' => $fields ],
				$this->tester->getFormDefaultArgs(),
			)
		);

		$query = $this->multipage_submit_mutation();

		$variables = [
			'input' => [
				'id'          => $form_id,
				'saveAsDraft' => false,
			],
		];

		// Submit the first page with invalid value.
		$variables['input']['sourcePage']  = 1;
		$variables['input']['targetPage']  = 2;
		$variables['input']['fieldValues'] = [];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEquals( 1, $actual['data']['submitGfForm']['targetPageNumber'], 'The target page number should be the invalid page' );

		// On a value that isnt 2, the 3rd page should be the target page.
		$variables['input']['fieldValues'] = [
			[
				'id'    => 1,
				'value' => '0',
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$expected_fields = array_slice( $fields, 4, 2, false );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEquals( 3, $actual['data']['submitGfForm']['targetPageNumber'], 'The target page number should be the last page' );
		$this->assertCount( 1, $actual['data']['submitGfForm']['targetPageFormFields']['nodes'] );
		$this->assertEquals( $expected_fields[0]['id'], $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['databaseId'] );
		$this->assertEquals( GFHelpers::get_enum_for_value( FormFieldTypeEnum::get_type_name(), $expected_fields[0]['type'] ), $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['type'] );

		// On a 2, the 2nd page should be the target page.
		$variables['input']['fieldValues'] = [
			[
				'id'    => 1,
				'value' => '2',
			],
		];

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$expected_fields = array_slice( $fields, 2, 2, false );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEquals( 2, $actual['data']['submitGfForm']['targetPageNumber'], 'The target page number should be the 2nd page' );
		$this->assertCount( 2, $actual['data']['submitGfForm']['targetPageFormFields']['nodes'] );
		$this->assertEquals( $expected_fields[0]['id'], $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['databaseId'] );
		$this->assertEquals( GFHelpers::get_enum_for_value( FormFieldTypeEnum::get_type_name(), $expected_fields[0]['type'] ), $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['type'] );
		$this->assertEquals( $expected_fields[1]['id'], $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][1]['databaseId'] );
		$this->assertEquals( GFHelpers::get_enum_for_value( FormFieldTypeEnum::get_type_name(), $expected_fields[1]['type'] ), $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][1]['type'] );

		// Trying to proceed to the 3rd page, should return to the 2nd page.
		$variables['input']['sourcePage'] = 2;
		$variables['input']['targetPage'] = 3;

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEquals( 2, $actual['data']['submitGfForm']['targetPageNumber'], 'The target page number should be the 2nd page' );
		$this->assertCount( 2, $actual['data']['submitGfForm']['targetPageFormFields']['nodes'] );
		$this->assertEquals( $expected_fields[0]['id'], $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['databaseId'] );
		$this->assertEquals( GFHelpers::get_enum_for_value( FormFieldTypeEnum::get_type_name(), $expected_fields[0]['type'] ), $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['type'] );
		$this->assertEquals( $expected_fields[1]['id'], $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][1]['databaseId'] );
		$this->assertEquals( GFHelpers::get_enum_for_value( FormFieldTypeEnum::get_type_name(), $expected_fields[1]['type'] ), $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][1]['type'] );

		// With the correct value, the 3rd page should be the target page.
		$variables['input']['fieldValues'] = array_merge(
			$variables['input']['fieldValues'],
			[
				[
					'id'    => 3,
					'value' => '2',
				],
			]
		);

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$expected_fields = array_slice( $fields, 4, 2, false );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEquals( 3, $actual['data']['submitGfForm']['targetPageNumber'], 'The target page number should be the 3nd page' );
		$this->assertCount( 1, $actual['data']['submitGfForm']['targetPageFormFields']['nodes'] );
		$this->assertEquals( $expected_fields[0]['id'], $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['databaseId'] );
		$this->assertEquals( GFHelpers::get_enum_for_value( FormFieldTypeEnum::get_type_name(), $expected_fields[0]['type'] ), $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['type'] );

		// Test a target after our last page.
		$variables['input']['targetPage'] = 4;

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEquals( 3, $actual['data']['submitGfForm']['targetPageNumber'], 'The target page number should be the 3nd page' );
		$this->assertCount( 1, $actual['data']['submitGfForm']['targetPageFormFields']['nodes'] );
		$this->assertEquals( $expected_fields[0]['id'], $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['databaseId'] );
		$this->assertEquals( GFHelpers::get_enum_for_value( FormFieldTypeEnum::get_type_name(), $expected_fields[0]['type'] ), $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['type'] );

		// Test with the required values.
		$variables['input']['fieldValues'] = array_merge(
			$variables['input']['fieldValues'],
			[
				[
					'id'    => 5,
					'value' => '1',
				],
			]
		);

		$actual = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertNotEmpty( $actual['data']['submitGfForm']['entry']['databaseId'] );
		$this->assertNull( $actual['data']['submitGfForm']['targetPageNumber'] );
		$this->assertEmpty( $actual['data']['submitGfForm']['targetPageFormFields'] );

		// Test as Draft.
		$variables['input']['saveAsDraft'] = true;
		$variables['input']['fieldValues'] = [];
		$variables['input']['sourcePage']  = 1;
		$variables['input']['targetPage']  = 3;

		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertResponseIsValid( $actual );
		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertEmpty( $actual['data']['submitGfForm']['errors'] );
		$this->assertEquals( 3, $actual['data']['submitGfForm']['targetPageNumber'], 'The target page number should be the 3nd page' );
		$this->assertCount( 1, $actual['data']['submitGfForm']['targetPageFormFields']['nodes'] );
		$this->assertEquals( $expected_fields[0]['id'], $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['databaseId'] );
		$this->assertEquals( GFHelpers::get_enum_for_value( FormFieldTypeEnum::get_type_name(), $expected_fields[0]['type'] ), $actual['data']['submitGfForm']['targetPageFormFields']['nodes'][0]['type'] );
	}
}
