<?php
/**
 * Checks for plugin dependencies.
 *
 * @package WPGraphQL\GF
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF;

/**
 * Class - Dependencies
 *
 * @internal
 */
final class Dependencies {
	/**
	 * Checks all dependencies, displaying notices for any issues.
	 */
	public static function check(): bool {
		$not_ready = self::dependencies_not_ready();

		foreach ( $not_ready as $plugin => $version ) {
			self::admin_notice(
				static fn (): string => sprintf(
					/* translators: 1: Plugin name, 2: Required version */
					__( '%1$s (v%2$s) must be active for WPGraphQL for Gravity Forms to work.', 'wp-graphql-gravity-forms' ),
					$plugin,
					$version
				)
			);
		}

		return empty( $not_ready );
	}

	/**
	 * Checks if all the required plugins are installed and activated.
	 *
	 * @return array<string,string> The plugin names and required versions of the unmet dependencies.
	 */
	private static function dependencies_not_ready(): array {
		/**
		 * List of plugin dependencies with their required versions and callbacks to check if they are met.
		 *
		 * @var array<string,array{version:string,callback:callable(string):bool}>
		 */
		$dependencies = [
			'WPGraphQL'     => [
				'version'  => '2.21.1',
				'callback' => static fn ( string $version ): bool => class_exists( 'WPGraphQL' ) && ( ! defined( 'WPGRAPHQL_VERSION' ) || version_compare( WPGRAPHQL_VERSION, $version, '>=' ) ),
			],
			'Gravity Forms' => [
				'version'  => '3.0.3',
				'callback' => static fn ( string $version ): bool => class_exists( 'GFCommon' ) && ( empty( \GFCommon::$version ) || version_compare( \GFCommon::$version, $version, '>=' ) ),
			],
		];

		$failing = [];

		foreach ( $dependencies as $plugin => $data ) {
			if ( ! $data['callback']( $data['version'] ) ) {
				$failing[ $plugin ] = $data['version'];
			}
		}

		return $failing;
	}

	/**
	 * Helper to display admin notice on both the admin and network admin screens.
	 *
	 * The message is resolved lazily, since translations can't be loaded before `init`.
	 *
	 * @param callable():string $message Callback returning the message to display in the admin notice.
	 */
	private static function admin_notice( callable $message ): void {
		foreach ( [ 'admin_notices', 'network_admin_notices' ] as $hook ) {
			add_action(
				$hook,
				static function () use ( $message ): void {
					if ( ! current_user_can( 'activate_plugins' ) ) {
						return;
					}

					wp_admin_notice(
						esc_html( $message() ),
						[ 'type' => 'error' ]
					);
				}
			);
		}
	}
}
