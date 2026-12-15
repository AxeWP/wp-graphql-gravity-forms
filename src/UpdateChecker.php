<?php
/**
 * Checks updates via Github Releases.
 *
 * @package WPGraphQL\GF
 * @since   0.11.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF;

use WPGraphQL\GF\Vendor\AxeWP\Common\Contracts\Interfaces\Registrable;
use YahnisElsts\PluginUpdateChecker\v6\PucFactory;

/**
 * Class - Update Checker
 *
 * @internal
 */
final class UpdateChecker implements Registrable {
	/**
	 * Registers hooks to WordPress.
	 */
	public function register_hooks(): void {
		add_filter( 'auto_update_plugin', [ $this, 'disable_autoupdates' ], 10, 2 );
		add_action( 'admin_init', [ $this, 'check_updates' ] );
		add_action( 'in_plugin_update_message-wp-graphql-gravity-forms/wp-graphql-gravity-forms.php', [ $this, 'in_plugin_update_message' ], 10, 2 );
	}

	/**
	 * Checks github for latest release.
	 *
	 * @internal called by `admin_init`
	 */
	public function check_updates(): void {
		/**
		 * Filters the repo url used in the update checker.
		 *
		 * Useful for checking updates against a fork.
		 *
		 * @see https://github.com/YahnisElsts/plugin-update-checker#github-integration
		 *
		 * @param string           $repo_link The url to the repo.
		 */
		$repo_link = apply_filters( 'graphql_gf_update_repo_url', 'https://github.com/AxeWP/wp-graphql-gravity-forms/' );

		$update_checker = PucFactory::buildUpdateChecker(
			trailingslashit( $repo_link ),
			WPGRAPHQL_GF_PLUGIN_FILE,
			'wp-graphql-gravity-forms',
		);

		// @phpstan-ignore-next-line
		$update_checker->getVcsApi()->enableReleaseAssets( '/wp-graphql-gravity-forms\.zip/' );
	}

	/**
	 * Disable autoupdates if breaking release.
	 *
	 * @internal called by `auto_update_plugin`
	 *
	 * @param bool|null $update .
	 * @param object    $item .
	 *
	 * @return bool|null
	 */
	public function disable_autoupdates( $update, $item ) {
		if ( isset( $item->slug ) && 'wp-graphql-gravity-forms' === $item->slug && ! empty( $item->new_version ) && self::is_breaking_release( (string) $item->new_version ) ) {
			return false;
		}

		return $update;
	}

	/**
	 * Display notice on plugin screen.
	 *
	 * @internal called by `in_plugin_update_message-wp-graphql-gravity-forms/wp-graphql-gravity-forms.php`
	 *
	 * @param array<string,mixed> $plugin_data The plugin data.
	 * @param object              $response The response object from the update check.
	 */
	public function in_plugin_update_message( array $plugin_data, $response ): void {
		if ( empty( $response->new_version ) ) {
			return;
		}
		$new_version = $response->new_version;

		if ( ! self::is_breaking_release( $new_version ) ) {
			return;
		}

		// translators: %s: version number.
		$message = sprintf( __( '<strong>Warning!</strong> Version %s may contain breaking changes. Please review the <a href="https://github.com/axewp/wp-graphql-gravity-forms/releases" target="_blank">release notes</a> before upgrading.', 'wp-graphql-gravity-forms' ), $new_version );

		echo '</p></div><div class="notice inline notice-error notice-alt"><p>' . wp_kses_post( $message );
	}

	/**
	 * Whether the version is a breaking release, i.e. its major or minor version differs from the installed one.
	 *
	 * @param string $new_version The version of the update.
	 */
	private static function is_breaking_release( string $new_version ): bool {
		$current_version_parts = explode( '.', WPGRAPHQL_GF_VERSION );
		$new_version_parts     = explode( '.', $new_version );

		return ! version_compare( $current_version_parts[0] . '.' . $current_version_parts[1], $new_version_parts[0] . '.' . $new_version_parts[1], '=' );
	}
}
