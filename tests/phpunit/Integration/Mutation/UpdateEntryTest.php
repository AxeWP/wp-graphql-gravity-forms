<?php
/**
 * Test submitGfEntry mutation .
 *
 * @package Tests\WPGraphQL\GF\Integration\Mutation
 */

namespace Tests\WPGraphQL\GF\Integration\Mutation;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\Helper\GFHelpers\GFHelpers;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\EntryObjectMutation;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Mutation\UpdateEntry;
use WPGraphQL\GF\Type\Enum\EntryStatusEnum;
use WPGraphQL\GF\Utils\GFUtils;

/**
 * Class - UpdateEntryTest
 */
#[CoversClass( EntryObjectMutation::class )]
#[CoversClass( GFUtils::class )]
#[CoversClass( UpdateEntry::class )]
class UpdateEntryTest extends GFGraphQLTestCase {
	private $fields = [];
	private $form_id;
	private $entry_id;
	private $text_field_helper;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );

		$this->text_field_helper = $this->tester->getPropertyHelper( 'TextField' );
		$this->fields[]          = $this->factory->field->create( $this->text_field_helper->values );
		$this->form_id           = $this->factory->form->create( array_merge( [ 'fields' => $this->fields ], $this->tester->getFormDefaultArgs() ) );
		$this->entry_id          = $this->factory->entry->create(
			[
				'form_id'              => $this->form_id,
				'created_by'           => $this->admin->ID,
				$this->fields[0]['id'] => 'This is a default Text entry.',
			]
		);
	}

	/**
	 * Tests `updateGfDraft
	 */
	public function testUpdateGfEntry(): void {
		$query = $this->update_mutation();

		$variables = [
			'id'          => $this->entry_id,
			'idType'      => 'DATABASE_ID',
			'entryMeta'   => [
				'createdById'    => $this->admin->ID,
				'dateCreatedGmt' => '2021-01-01 11:59:59',
				'ip'             => '192.168.0.2',
				'isRead'         => true,
				'isStarred'      => true,
				'sourceUrl'      => 'https://example.com/form',
				'status'         => 'TRASH',
				'userAgent'      => 'Mozilla/5.0 (Linux; Android 7.0; SM-G892A Build/NRD90M; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/60.0.3112.107 Mobile Safari/537.36',
			],
			'fieldValues' => [
				[
					'id'    => $this->fields[0]['id'],
					'value' => 'value2',
				],
			],
		];

		// Test as guest.
		wp_set_current_user( 0 );
		$response = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayHasKey( 'errors', $response, 'Delete without permissions should fail' );

		// Test database ID.
		wp_set_current_user( $this->admin->ID );
		$response = $this->graphql( compact( 'query', 'variables' ) );
		$this->assertArrayNotHasKey( 'errors', $response, 'Update  has errors.' );

		$this->assertEquals( $this->toRelayId( EntriesLoader::$name, $this->entry_id ), $response['data']['updateGfEntry']['entry']['id'], 'IDs  dont match' );
		$this->assertEquals( $this->entry_id, $response['data']['updateGfEntry']['entry']['databaseId'], 'DatabaseIds  dont match' );

		$this->assertEquals( $variables['entryMeta']['createdById'], $response['data']['updateGfEntry']['entry']['createdByDatabaseId'], 'Created by doesnt match' );
		$this->assertEquals( $variables['entryMeta']['dateCreatedGmt'], $response['data']['updateGfEntry']['entry']['dateCreatedGmt'], 'Date created doesnt match' );
		$this->assertEquals( $variables['entryMeta']['ip'], $response['data']['updateGfEntry']['entry']['ip'], 'Resume tokens dont match' );
		$this->assertEquals( $variables['entryMeta']['isRead'], $response['data']['updateGfEntry']['entry']['isRead'], 'isRead doesnt match' );
		$this->assertEquals( $variables['entryMeta']['isStarred'], $response['data']['updateGfEntry']['entry']['isStarred'], 'isRead doesnt match' );
		$this->assertEquals( $variables['entryMeta']['sourceUrl'], $response['data']['updateGfEntry']['entry']['sourceUrl'], 'Source Url doesnt match' );
		$this->assertEquals( GFHelpers::get_enum_for_value( EntryStatusEnum::get_type_name(), 'trash' ), $response['data']['updateGfEntry']['entry']['status'], 'status doesnt match' );
		$this->assertEquals( $variables['entryMeta']['userAgent'], $response['data']['updateGfEntry']['entry']['userAgent'], 'Source Url doesnt match' );

		$this->assertEquals( $variables['fieldValues'][0]['value'], $response['data']['updateGfEntry']['entry']['formFields']['nodes'][0]['value'], 'Field values dont match' );
	}

	/**
	 * Tests that users without the capability can only update their own entries.
	 */
	public function testUpdateEntryPermissions(): void {
		$subscriber = $this->factory()->user->create( [ 'role' => 'subscriber' ] );
		$query      = $this->update_mutation();
		$variables  = [
			'id'          => $this->entry_id,
			'fieldValues' => [
				[
					'id'    => $this->fields[0]['id'],
					'value' => 'updated',
				],
			],
		];

		// An entry submitted by a guest has no owner.
		\GFAPI::update_entry_property( $this->entry_id, 'created_by', null );

		foreach ( [ 0, $subscriber ] as $user_id ) {
			wp_set_current_user( $user_id );
			$actual = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertArrayHasKey( 'errors', $actual );
			$this->assertSame( 'This is a default Text entry.', \GFAPI::get_entry( $this->entry_id )[ $this->fields[0]['id'] ] );
		}

		// Owners can update their entry.
		\GFAPI::update_entry_property( $this->entry_id, 'created_by', $subscriber );
		$actual = $this->graphql( compact( 'query', 'variables' ) );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'updated', \GFAPI::get_entry( $this->entry_id )[ $this->fields[0]['id'] ] );
	}

	/**
	 * Tests updating only the entry meta.
	 */
	public function testUpdateEntryMetaOnly(): void {
		$actual = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => [
					'id'        => $this->entry_id,
					'entryMeta' => [ 'isStarred' => true ],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertTrue( $actual['data']['updateGfEntry']['entry']['isStarred'] );
		$this->assertSame( 'This is a default Text entry.', $actual['data']['updateGfEntry']['entry']['formFields']['nodes'][0]['value'] );
	}

	/**
	 * Tests that updating an entry fires `gform_after_update_entry`, like the Gravity Forms entry editor.
	 */
	public function testUpdateEntryFiresAfterUpdateEntry(): void {
		$calls    = [];
		$field_id = $this->fields[0]['id'];
		add_action(
			'gform_after_update_entry_' . $this->form_id,
			static function ( $form, $entry_id, $original_entry ) use ( &$calls, $field_id ) {
				$calls[] = [ (int) $form['id'], (int) $entry_id, $original_entry[ $field_id ], \GFAPI::get_entry( $entry_id )[ $field_id ] ];
			},
			10,
			3
		);

		$actual = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => [
					'id'          => $this->entry_id,
					'fieldValues' => [
						[
							'id'    => $this->fields[0]['id'],
							'value' => 'updated',
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( [ [ $this->form_id, $this->entry_id, 'This is a default Text entry.', 'updated' ] ], $calls );
	}

	/**
	 * Tests that updating a field recalculates the calculated fields, except post and pricing fields, like the Gravity Forms entry editor.
	 */
	public function testUpdateEntryRecalculatesCalculatedFields(): void {
		$form_id  = $this->factory->form->create(
			array_merge(
				$this->tester->getFormDefaultArgs(),
				[
					'fields' => [
						$this->factory->field->create(
							[
								'id'    => 1,
								'type'  => 'number',
								'label' => 'Updated',
							]
						),
						$this->factory->field->create(
							[
								'id'    => 2,
								'type'  => 'number',
								'label' => 'Unchanged',
							]
						),
						$this->factory->field->create(
							[
								'id'                 => 3,
								'type'               => 'number',
								'label'              => 'Times',
								'enableCalculation'  => true,
								'calculationFormula' => '{:1}*{:2}',
							]
						),
						$this->factory->field->create(
							[
								'id'                 => 4,
								'type'               => 'number',
								'label'              => 'Plus one',
								'enableCalculation'  => true,
								'calculationFormula' => '{:3}+1',
							]
						),
						$this->factory->field->create(
							[
								'id'                  => 5,
								'type'                => 'post_custom_field',
								'inputType'           => 'number',
								'label'               => 'Post meta',
								'postCustomFieldName' => 'times_two',
								'enableCalculation'   => true,
								'calculationFormula'  => '{:1}*2',
							]
						),
						$this->factory->field->create(
							[
								'id'                 => 6,
								'type'               => 'quantity',
								'inputType'          => 'number',
								'label'              => 'Quantity',
								'enableCalculation'  => true,
								'calculationFormula' => '{:1}*3',
							]
						),
					],
				]
			)
		);
		$entry_id = $this->factory->entry->create(
			[
				'form_id' => $form_id,
				1         => '2',
				2         => '5',
				3         => '10',
				4         => '11',
				5         => '4',
				6         => '6',
			]
		);

		$actual = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => [
					'id'          => $entry_id,
					'fieldValues' => [
						[
							'id'    => 1,
							'value' => '3',
						],
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );

		$entry = \GFAPI::get_entry( $entry_id );
		$this->assertEquals( [ 3, 5, 15, 16 ], [ $entry[1], $entry[2], $entry[3], $entry[4] ] );

		// Gravity Forms' entry editor doesn't recalculate post and pricing fields.
		$this->assertSame( [ '4', '6' ], [ $entry[5], $entry[6] ] );

		$this->factory->form->delete( $form_id );
	}

	/**
	 * Tests that the entry meta is sanitized, and invalid IP addresses are ignored.
	 */
	public function testUpdateEntrySanitizesMeta(): void {
		$ip = \GFAPI::get_entry( $this->entry_id )['ip'];

		$actual = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => [
					'id'        => $this->entry_id,
					'entryMeta' => [
						'ip'        => 'not-an-ip',
						'sourceUrl' => 'javascript:alert(1)',
						'userAgent' => '<script>alert(1)</script>Agent',
					],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );

		$entry = \GFAPI::get_entry( $this->entry_id );
		$this->assertSame( [ $ip, '', 'Agent' ], [ $entry['ip'], $entry['source_url'], $entry['user_agent'] ] );
	}

	/**
	 * Tests that only the updated fields are saved to the linked post.
	 */
	public function testUpdateEntryWithPost(): void {
		$form_id  = $this->factory->form->create(
			array_merge(
				$this->tester->getFormDefaultArgs(),
				[
					'fields'                     => [
						$this->factory->field->create( array_merge( $this->tester->getPropertyHelper( 'PostTitleField' )->values, [ 'id' => 1 ] ) ),
						$this->factory->field->create( array_merge( $this->tester->getPropertyHelper( 'PostContentField' )->values, [ 'id' => 2 ] ) ),
						$this->factory->field->create(
							array_merge(
								$this->text_field_helper->values,
								[
									'id'                  => 3,
									'type'                => 'post_custom_field',
									'inputType'           => 'text',
									'postCustomFieldName' => 'some_meta',
								]
							)
						),
						$this->factory->field->create( array_merge( $this->text_field_helper->values, [ 'id' => 4 ] ) ),
					],
					'useCurrentUserAsAuthor'     => true,
					'postStatus'                 => 'draft',
					'postAuthor'                 => $this->admin->ID,
					'postFormat'                 => 'aside',
					'postTitleTemplateEnabled'   => true,
					'postTitleTemplate'          => '{Title:1}',
					'postContentTemplateEnabled' => true,
					'postContentTemplate'        => '{Body:2}',
				]
			)
		);
		$post_id  = $this->factory()->post->create(
			[
				'post_title'   => 'Edited title',
				'post_content' => 'Edited content',
				'post_status'  => 'publish',
				'post_date'    => '2020-01-01 00:00:00',
			]
		);
		$entry_id = $this->factory->entry->create(
			[
				'form_id'    => $form_id,
				'created_by' => $this->admin->ID,
				'1'          => 'Submitted title',
				'2'          => 'Submitted content',
				'3'          => 'Submitted meta',
				'4'          => 'Submitted text',
			]
		);

		$update = function ( array $variables ) use ( $entry_id ): void {
			$actual = $this->graphql(
				[
					'query'     => $this->update_mutation(),
					'variables' => array_merge( [ 'id' => $entry_id ], $variables ),
				]
			);

			$this->assertArrayNotHasKey( 'errors', $actual );
			$this->assertEmpty( $actual['data']['updateGfEntry']['errors'] );
		};

		// Entries without a post don't get a new one.
		$update(
			[
				'fieldValues' => [
					[
						'id'    => 1,
						'value' => 'Submitted title',
					],
				],
			]
		);
		$this->assertEmpty( \GFAPI::get_entry( $entry_id )['post_id'] );

		\GFAPI::update_entry_property( $entry_id, 'post_id', $post_id );
		add_post_meta( $post_id, 'some_meta', 'Submitted meta' );
		// A template that no longer exists, e.g. after switching themes.
		add_post_meta( $post_id, '_wp_page_template', 'missing.php' );

		$transitions = [];
		$hook        = static function ( $new_status, $old_status, $post ) use ( &$transitions, $post_id ): void {
			if ( $post->ID === $post_id ) {
				$transitions[] = $old_status . '>' . $new_status;
			}
		};
		add_action( 'transition_post_status', $hook, 10, 3 );
		add_theme_support( 'post-formats', [ 'aside' ] );

		// Changes that don't affect the post.
		$update( [ 'entryMeta' => [ 'isRead' => true ] ] );
		$update(
			[
				'fieldValues' => [
					[
						'id'    => 4,
						'value' => 'Updated text',
					],
				],
			]
		);

		$this->assertSame( [], $transitions );
		$this->assertSame( 'Edited title', get_post( $post_id )->post_title );

		// Changes to some of the post fields.
		$update(
			[
				'fieldValues' => [
					[
						'id'    => 1,
						'value' => 'Updated title',
					],
					[
						'id'    => 3,
						'value' => 'Updated meta',
					],
				],
			]
		);

		remove_action( 'transition_post_status', $hook );
		remove_theme_support( 'post-formats' );

		$post = get_post( $post_id );
		$this->assertSame( 'Updated title', $post->post_title );
		$this->assertSame( 'edited-title', $post->post_name );
		$this->assertSame( 'Edited content', $post->post_content );
		$this->assertSame( 'publish', $post->post_status );
		$this->assertSame( '2020-01-01 00:00:00', $post->post_date );
		$this->assertFalse( get_post_format( $post_id ) );
		$this->assertSame( [ 'Updated meta' ], get_post_meta( $post_id, 'some_meta', false ) );
		$this->assertSame( [ 'publish>publish' ], array_values( array_unique( $transitions ) ) );
		$this->assertEquals( $post_id, \GFAPI::get_entry( $entry_id )['post_id'] );
	}

	/**
	 * Tests that status changes go through Gravity Forms.
	 */
	public function testUpdateEntryStatus(): void {
		$changes = [];
		$hook    = static function ( $entry_id, $new_status, $old_status ) use ( &$changes ) {
			$changes[] = $old_status . '>' . $new_status;
		};
		add_action( 'gform_update_status', $hook, 10, 3 );

		$actual = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => [
					'id'        => $this->entry_id,
					'entryMeta' => [ 'status' => 'SPAM' ],
				],
			]
		);

		remove_action( 'gform_update_status', $hook, 10 );

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'SPAM', $actual['data']['updateGfEntry']['entry']['status'] );
		$this->assertSame( [ 'active>spam' ], $changes );
	}

	/**
	 * Tests that `ALL` isn't saved as the entry status.
	 */
	public function testUpdateEntryStatusIgnoresAll(): void {
		$actual = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => [
					'id'        => $this->entry_id,
					'entryMeta' => [ 'status' => 'ALL' ],
				],
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual );
		$this->assertSame( 'active', \GFAPI::get_entry( $this->entry_id )['status'] );
	}

	/**
	 * Tests that trashing an entry requires the delete capability.
	 */
	public function testTrashEntryRequiresDeleteCapability(): void {
		$editor = $this->factory()->user->create_and_get( [ 'role' => 'editor' ] );
		$editor->add_cap( 'gravityforms_edit_entries' );
		$editor->add_cap( 'gravityforms_view_entries' );
		wp_set_current_user( $editor->ID );

		$variables = [
			'id'        => $this->entry_id,
			'entryMeta' => [ 'status' => 'TRASH' ],
		];

		$actual = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => $variables,
			]
		);

		$this->assertArrayHasKey( 'errors', $actual );
		$this->assertSame( 'active', \GFAPI::get_entry( $this->entry_id )['status'] );

		wp_get_current_user()->add_cap( 'gravityforms_delete_entries' );

		$actual = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => $variables,
			]
		);

		$this->assertArrayNotHasKey( 'errors', $actual, wp_json_encode( $actual['errors'] ?? [] ) );
		$this->assertSame( 'trash', \GFAPI::get_entry( $this->entry_id )['status'] );
	}

	/**
	 * Tests that an update with no data errors.
	 */
	public function testUpdateEntryWithoutData(): void {
		$actual = $this->graphql(
			[
				'query'     => $this->update_mutation(),
				'variables' => [ 'id' => $this->entry_id ],
			]
		);

		$this->assertArrayHasKey( 'errors', $actual );
		$this->assertStringContainsString( 'No data provided', $actual['errors'][0]['message'] );
	}

	public function update_mutation(): string {
		return '
			mutation updateGfEntry (
				$id: ID!,
				$entryMeta: UpdateEntryMetaInput
				$fieldValues: [FormFieldValuesInput]
			) {
				updateGfEntry (
					input: {
						id: $id
						entryMeta: $entryMeta
						fieldValues: $fieldValues
					}
				) {
					entry {
						createdByDatabaseId
						dateCreatedGmt
						databaseId
						id
						ip
						isRead
						isStarred
						sourceUrl
						status
						userAgent
						formFields {
							nodes {
								... on TextField {
									value
								}
							}
						}
					}
					errors {
						message
						id
					}
  			}
			}
		';
	}
}
