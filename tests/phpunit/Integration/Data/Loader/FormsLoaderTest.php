<?php
/**
 * Tests the FormsLoader class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\Loader
 */

namespace Tests\WPGraphQL\GF\Integration\Data\Loader;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\Loader\FormsLoader;

/**
 * Class - FormsLoaderTest
 */
#[CoversClass( FormsLoader::class )]
class FormsLoaderTest extends GFGraphQLTestCase {
	/**
	 * Tests that the loader returns the form filtered by `gform_pre_render`, which gets the same arguments as in Gravity Forms.
	 */
	public function testPreRenderFilterChangesLoadedForm(): void {
		$form_id = $this->create_form( [] );
		$args    = [];
		$filter  = static function ( $form, $ajax, $field_values, $context ) use ( &$args ) {
			$args          = [ $ajax, $field_values, $context ];
			$form['title'] = 'Filtered';

			return $form;
		};

		add_filter( 'gform_pre_render', $filter, 10, 4 );
		$actual = $this->query_form( $form_id, 'title' );
		remove_filter( 'gform_pre_render', $filter );

		$this->assertSame( 'Filtered', $actual['title'] );
		$this->assertSame( [ false, [], 'form_display' ], $args );
	}
}
