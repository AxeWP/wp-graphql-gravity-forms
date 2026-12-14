<?php
/**
 * Enables and initializes the Gravity Forms Action Monitor
 *
 * @package WPGraphQL\GF\Extensions\WPGatsby
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\WPGatsby;

use WPGraphQL\GF\Vendor\AxeWP\Common\Contracts\Interfaces\Registrable;

/**
 * Class - WPGatsby
 *
 * @internal
 */
final class WPGatsby implements Registrable {
	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		if ( ! $this->is_wp_gatsby_enabled() ) {
			return;
		}

		// Register action monitors.
		add_filter( 'gatsby_action_monitors', [ $this, 'register_monitors' ], 10, 2 );
		add_action( 'admin_init', [ Settings::class, 'register_settings' ], 11 );
	}

	/**
	 * Returns whether WPGatsby is enabled.
	 */
	private function is_wp_gatsby_enabled(): bool {
		return class_exists( 'WPGatsby' ) && class_exists( 'WPGraphQL_Settings_API' );
	}

	/**
	 * Registers the custom Action Monitor.
	 *
	 * @internal called by `gatsby_action_monitors`
	 *
	 * @param array<string,\WPGatsby\ActionMonitor\Monitors\Monitor> $monitors .
	 * @param \WPGatsby\ActionMonitor\ActionMonitor                  $action_monitor .
	 *
	 * @return array<string,\WPGatsby\ActionMonitor\Monitors\Monitor>
	 */
	public function register_monitors( array $monitors, \WPGatsby\ActionMonitor\ActionMonitor $action_monitor ): array {
		$monitors['GravityFormsMonitor'] = new GravityFormsMonitor( $action_monitor );

		return $monitors;
	}
}
