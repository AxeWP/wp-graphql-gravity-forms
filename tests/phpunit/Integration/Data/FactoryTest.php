<?php
/**
 * Test the `node` query for Gravity Forms types.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data
 */

namespace Tests\WPGraphQL\GF\Integration\Data;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\FormFieldsLoader;
use WPGraphQL\GF\Data\Loader\FormsLoader;

/**
 * Class - FactoryTest
 */
#[CoversClass( DraftEntriesLoader::class )]
#[CoversClass( EntriesLoader::class )]
#[CoversClass( Factory::class )]
#[CoversClass( FormsLoader::class )]
class FactoryTest extends GFGraphQLTestCase {
	private $form_id;

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );

		$field         = $this->factory->field->create( $this->tester->getPropertyHelper( 'TextField' )->values );
		$this->form_id = $this->factory->form->create( array_merge( [ 'fields' => [ $field ] ], $this->tester->getFormDefaultArgs() ) );
	}

	/**
	 * Tests resolving forms, entries and form fields with `node( id: )`.
	 */
	public function testNodeQuery(): void {
		$entry_id    = $this->factory->entry->create( [ 'form_id' => $this->form_id ] );
		$draft_token = $this->factory->draft_entry->create(
			[
				'form_id'    => $this->form_id,
				'created_by' => $this->admin->ID,
			]
		);

		$query = '
			query Node( $id: ID! ) {
				node( id: $id ) {
					__typename
					id
				}
			}
		';

		$cases = [
			'GfForm'           => $this->toRelayId( FormsLoader::$name, (string) $this->form_id ),
			'GfSubmittedEntry' => $this->toRelayId( EntriesLoader::$name, (string) $entry_id ),
			'GfDraftEntry'     => $this->toRelayId( DraftEntriesLoader::$name, $draft_token ),
			'TextField'        => $this->toRelayId( FormFieldsLoader::$name, $this->form_id . ':1' ),
		];

		foreach ( $cases as $type_name => $id ) {
			$variables = [ 'id' => $id ];
			$actual    = $this->graphql( compact( 'query', 'variables' ) );

			$this->assertArrayNotHasKey( 'errors', $actual, $type_name );
			$this->assertSame( $type_name, $actual['data']['node']['__typename'] );
			$this->assertSame( $id, $actual['data']['node']['id'] );
		}
	}

	/**
	 * Tests that `formFields` returns up to 600 fields, above WPGraphQL's default maximum of 100.
	 */
	public function testFormFieldsMaxQueryAmount(): void {
		$fields = [];

		for ( $id = 1; $id <= 150; $id++ ) {
			$fields[] = [
				'id'    => $id,
				'type'  => 'text',
				'label' => 'Text ' . $id,
			];
		}

		$form_id = $this->create_form( [ 'fields' => $fields ] );

		$data = $this->query_form( $form_id, 'formFields( first: 150 ) { nodes { databaseId } }' );

		$this->assertCount( 150, $data['formFields']['nodes'] );
	}
}
