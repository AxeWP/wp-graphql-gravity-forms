<?php
/**
 * Tests the plugin updates from GitHub.
 *
 * @package Tests\WPGraphQL\GF\Integration
 */

namespace Tests\WPGraphQL\GF\Integration;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\TestCase;
use WPGraphQL\GF\UpdateChecker;
use YahnisElsts\PluginUpdateChecker\v6p0\Vcs\PluginUpdateChecker;

/**
 * Class - UpdateCheckerTest
 */
#[CoversClass( UpdateChecker::class )]
class UpdateCheckerTest extends TestCase {
	/**
	 * Tests that the update checker uses the filtered GitHub repository.
	 */
	public function testChecksFilteredRepository(): void {
		add_filter( 'graphql_gf_update_repo_url', static fn (): string => 'https://github.com/example/wp-graphql-gravity-forms' );

		( new UpdateChecker() )->check_updates();

		$checkers = [];

		foreach ( $GLOBALS['wp_filter']['plugins_api']->callbacks as $callbacks ) {
			foreach ( $callbacks as $callback ) {
				if ( is_array( $callback['function'] ) && $callback['function'][0] instanceof PluginUpdateChecker ) {
					$checkers[] = $callback['function'][0];
				}
			}
		}

		$this->assertCount( 1, $checkers );
		$this->assertSame( 'wp-graphql-gravity-forms', $checkers[0]->slug );
		$this->assertSame( 'https://github.com/example/wp-graphql-gravity-forms/', $checkers[0]->getVcsApi()->getRepositoryUrl() );
	}

	/**
	 * Tests that updates download the release's zip asset, not the source archive.
	 */
	public function testUpdatesUseTheReleaseAsset(): void {
		$asset_url = 'https://github.com/example/wp-graphql-gravity-forms/releases/download/v99.0.0/wp-graphql-gravity-forms.zip';

		add_filter( 'graphql_gf_update_repo_url', static fn (): string => 'https://github.com/example/wp-graphql-gravity-forms' );
		add_filter(
			'pre_http_request',
			static function ( $response, array $args, string $url ) use ( $asset_url ) {
				if ( ! str_starts_with( $url, 'https://api.github.com/repos/example/wp-graphql-gravity-forms/releases/latest' ) ) {
					return [
						'headers'  => [],
						'body'     => '',
						'response' => [ 'code' => 404 ],
						'cookies'  => [],
					];
				}

				return [
					'headers'  => [],
					'body'     => (string) wp_json_encode(
						[
							'tag_name'    => 'v99.0.0',
							'zipball_url' => 'https://api.github.com/repos/example/wp-graphql-gravity-forms/zipball/v99.0.0',
							'created_at'  => '2026-01-01T00:00:00Z',
							'assets'      => [
								[
									'name'                 => 'wp-graphql-gravity-forms.zip',
									'browser_download_url' => $asset_url,
									'download_count'       => 0,
								],
							],
						]
					),
					'response' => [ 'code' => 200 ],
					'cookies'  => [],
				];
			},
			10,
			3
		);

		( new UpdateChecker() )->check_updates();

		$checker = null;

		foreach ( $GLOBALS['wp_filter']['plugins_api']->callbacks as $callbacks ) {
			foreach ( $callbacks as $callback ) {
				if ( is_array( $callback['function'] ) && $callback['function'][0] instanceof PluginUpdateChecker ) {
					$checker = $callback['function'][0];
				}
			}
		}

		$this->assertSame( $asset_url, $checker->requestInfo()->download_url );
	}

	/**
	 * Tests that auto-updates are only turned off for breaking releases of this plugin.
	 *
	 * @param bool|null $update      Whether WordPress would auto-update the plugin.
	 * @param string    $slug        The plugin slug.
	 * @param string    $new_version The version of the update.
	 * @param bool|null $expected    The filtered value.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'autoUpdateProvider' )]
	public function testAutoUpdatesAreDisabledForBreakingReleases( ?bool $update, string $slug, string $new_version, ?bool $expected ): void {
		$item = (object) [
			'slug'        => $slug,
			'new_version' => $new_version,
		];

		$this->assertSame( $expected, apply_filters( 'auto_update_plugin', $update, $item ) );
	}

	/**
	 * Data provider for testAutoUpdatesAreDisabledForBreakingReleases().
	 *
	 * @return array<string,array{0:?bool,1:string,2:string,3:?bool}>
	 */
	public static function autoUpdateProvider(): array {
		[ $major, $minor ] = array_map( 'intval', explode( '.', WPGRAPHQL_GF_VERSION ) );

		$patch = sprintf( '%d.%d.99', $major, $minor );

		return [
			'patch'                   => [ true, 'wp-graphql-gravity-forms', $patch, true ],
			'patch, auto-updates off' => [ false, 'wp-graphql-gravity-forms', $patch, false ],
			'patch, unset'            => [ null, 'wp-graphql-gravity-forms', $patch, null ],
			'no update offered'       => [ true, 'wp-graphql-gravity-forms', '', true ],
			'minor'                   => [ true, 'wp-graphql-gravity-forms', sprintf( '%d.%d.0', $major, $minor + 1 ), false ],
			'major'                   => [ true, 'wp-graphql-gravity-forms', sprintf( '%d.0.0', $major + 1 ), false ],
			'another plugin, major'   => [ true, 'akismet', sprintf( '%d.0.0', $major + 1 ), true ],
			'another plugin, unset'   => [ null, 'akismet', $patch, null ],
		];
	}

	/**
	 * Tests that the plugin list warns about updates that change the major or minor version.
	 *
	 * @param string $new_version The version of the update.
	 * @param bool   $expected    Whether to warn.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'updateMessageProvider' )]
	public function testUpdateMessageWarnsAboutBreakingReleases( string $new_version, bool $expected ): void {
		$actual = get_echo(
			'do_action',
			[
				'in_plugin_update_message-wp-graphql-gravity-forms/wp-graphql-gravity-forms.php',
				[],
				(object) [ 'new_version' => $new_version ],
			]
		);

		if ( $expected ) {
			$this->assertStringContainsString( 'Version ' . $new_version . ' may contain breaking changes', $actual );
		} else {
			$this->assertSame( '', $actual );
		}
	}

	/**
	 * Data provider for testUpdateMessageWarnsAboutBreakingReleases().
	 *
	 * @return array<string,array{0:string,1:bool}>
	 */
	public static function updateMessageProvider(): array {
		[ $major, $minor ] = array_map( 'intval', explode( '.', WPGRAPHQL_GF_VERSION ) );

		return [
			'patch'   => [ sprintf( '%d.%d.99', $major, $minor ), false ],
			'minor'   => [ sprintf( '%d.%d.0', $major, $minor + 1 ), true ],
			'major'   => [ sprintf( '%d.0.0', $major + 1 ), true ],
			'unknown' => [ '', false ],
		];
	}
}
