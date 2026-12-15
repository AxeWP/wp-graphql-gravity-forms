<?php
/**
 * Tests the support for WPGraphQL Smart Cache.
 *
 * @package Tests\WPGraphQL\GF\Integration\Extensions\WPGraphQLSmartCache
 */

namespace Tests\WPGraphQL\GF\Integration\Extensions\WPGraphQLSmartCache;

use GFAPI;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Extensions\WPGraphQLSmartCache\WPGraphQLSmartCache;

/**
 * Class - WPGraphQLSmartCacheTest
 */
#[CoversClass( WPGraphQLSmartCache::class )]
class WPGraphQLSmartCacheTest extends GFGraphQLTestCase {
	/**
	 * The purged keys.
	 *
	 * @var string[]
	 */
	public $purged = [];

	/**
	 * Mocks \WPGraphQL\SmartCache\Cache\Invalidation::purge_nodes().
	 *
	 * @param string $id_prefix The loader name.
	 * @param int    $id        The database ID.
	 */
	public function purge_nodes( $id_prefix, $id ): void {
		$this->purged[] = $this->toRelayId( $id_prefix, (string) $id );
	}

	/**
	 * Mocks \WPGraphQL\SmartCache\Cache\Invalidation::purge().
	 *
	 * @param string $key The key.
	 */
	public function purge( $key ): void {
		$this->purged[] = $key;
	}

	/**
	 * Runs a query and returns its query analyzer.
	 *
	 * @param string              $query     The query.
	 * @param array<string,mixed> $variables The variables.
	 */
	private function analyze( string $query, array $variables = [] ): \WPGraphQL\Utils\QueryAnalyzer {
		// Smart Cache enables the query analyzer on every site.
		add_filter( 'graphql_should_analyze_queries', '__return_true' );

		$request = new \WPGraphQL\Request(
			[
				'query'     => $query,
				'variables' => $variables,
			]
		);
		$request->execute();

		return $request->get_query_analyzer();
	}

	/**
	 * Tests that the form is tracked, and purged when it changes.
	 */
	public function testFormKeys(): void {
		do_action( 'graphql_cache_invalidation_init', $this );

		$form_id = (int) GFAPI::add_form(
			[
				'title'  => 'Cached form',
				'fields' => [],
			]
		);
		$keys    = [ $this->toRelayId( FormsLoader::$name, (string) $form_id ), 'list:gfform' ];

		$this->assertSame( $keys, array_values( array_unique( $this->purged ) ) );

		// Check that the same keys are added to the responses.
		$this->clearSchema();
		$analyzer = $this->analyze( 'query( $id: ID! ) { gfForm( id: $id, idType: DATABASE_ID ) { title } }', [ 'id' => $form_id ] );
		$this->assertContains( $keys[0], $analyzer->get_runtime_nodes() );

		$analyzer = $this->analyze( '{ gfForms { nodes { title } } }' );
		$this->assertContains( $keys[0], $analyzer->get_runtime_nodes() );
		$this->assertContains( $keys[1], $analyzer->get_list_types() );

		$actions = [
			static fn () => \GFFormsModel::update_form_active( $form_id, false ),
			static fn () => \GFFormsModel::update_form_active( $form_id, true ),
			static fn () => GFAPI::update_form( [ 'title' => 'Updated' ] + GFAPI::get_form( $form_id ) ),
			static fn () => do_action( 'gform_after_save_form', GFAPI::get_form( $form_id ), false, [] ),
			static fn () => \GFFormsModel::trash_form( $form_id ),
			static fn () => \GFFormsModel::restore_form( $form_id ),
			static fn () => GFAPI::delete_form( $form_id ),
		];

		foreach ( $actions as $index => $action ) {
			$this->purged = [];
			$action();
			$this->assertSame( $keys, array_values( array_unique( $this->purged ) ), "Action #{$index}" );
		}
	}
}
