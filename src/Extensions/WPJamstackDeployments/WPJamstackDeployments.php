<?php
/**
 * Enables and initializes the Gravity Forms Action Monitor
 *
 * @package WPGraphQL\GF\Extensions\WPJamstackDeployments
 * @since 0.10.3
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\WPJamstackDeployments;

use WPGraphQL\GF\Vendor\AxeWP\Common\Contracts\Interfaces\Registrable;

/**
 * Class - WPJamstackDeployments
 *
 * @internal
 */
final class WPJamstackDeployments implements Registrable {
	/**
	 * The option named used in the settings API.
	 */
	private const OPTION_NAME = 'webhook_gf';

	/**
	 * The options array.
	 *
	 * @var array<string,mixed>
	 */
	private array $options = [];

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		if ( ! $this->is_wp_jamstack_deployments_enabled() ) {
			return;
		}

		// Register settings.
		add_action( 'admin_init', [ $this, 'register_settings' ], 11 );
		// Filters sanitization callback.
		add_filter( 'sanitize_option_' . $this->get_options_key(), [ $this, 'sanitize' ], 10 );

		// Trigger deployments.
		$this->trigger_deployments();
	}

	/**
	 * Returns whether WPJamstackDeployments is enabled.
	 */
	private function is_wp_jamstack_deployments_enabled(): bool {
		return class_exists( 'Crgeary\JAMstackDeployments\App' );
	}

	/**
	 * Returns the Options Key used by WPJamstackDeployments.
	 */
	private function get_options_key(): string {
		return defined( 'CRGEARY_JAMSTACK_DEPLOYMENTS_OPTIONS_KEY' ) ? CRGEARY_JAMSTACK_DEPLOYMENTS_OPTIONS_KEY : 'wp_jamstack_deployments';
	}

	/**
	 * Returns the array of options.
	 *
	 * @return array<string,mixed>
	 */
	private function get_options(): array {
		if ( empty( $this->options ) ) {
			$this->options = \jamstack_deployments_get_options();
		}

		return $this->options;
	}

	/**
	 * Registers settings to enable/disable deployments.
	 *
	 * @internal called by `admin_init`
	 */
	public function register_settings(): void {
		$key = $this->get_options_key();

		$option = $this->get_options();

		$option_name = self::OPTION_NAME;

		add_settings_field(
			$option_name,
			__( 'Gravity Forms', 'wp-graphql-gravity-forms' ),
			[ 'Crgeary\JAMstackDeployments\Field', 'checkboxes' ],
			$key,
			'general',
			[
				'name'        => "{$key}[{$option_name}]",
				'value'       => isset( $option[ $option_name ] ) ? $option[ $option_name ] : [],
				'choices'     => [
					'create_form'        => __( 'Form Creation', 'wp-graphql-gravity-forms' ),
					'update_form'        => __( 'Form Updates', 'wp-graphql-gravity-forms' ),
					'delete_form'        => __( 'Form Deletions', 'wp-graphql-gravity-forms' ),
					'create_entry'       => __( 'Entry Submission', 'wp-graphql-gravity-forms' ),
					'update_entry'       => __( 'Entry Updates', 'wp-graphql-gravity-forms' ),
					'create_draft_entry' => __( 'Draft Entry Creation', 'wp-graphql-gravity-forms' ),
				],
				'description' => __( 'Only selected Gravity Forms actions will trigger a deployment.', 'wp-graphql-gravity-forms' ),
				'legend'      => __( 'Gravity Forms', 'wp-graphql-gravity-forms' ),
			]
		);
	}

	/**
	 * Sanitize user input.
	 *
	 * @internal called by `sanitize_option_{$option}`
	 *
	 * @param array<string,mixed> $input .
	 *
	 * @return array<string,mixed>
	 */
	public function sanitize( array $input ): array {
		if ( ! isset( $input[ self::OPTION_NAME ] ) || ! is_array( $input[ self::OPTION_NAME ] ) ) {
			$input[ self::OPTION_NAME ] = [];
		}

		return $input;
	}

	/**
	 * Adds actions to trigger deployments based on the settings.
	 */
	private function trigger_deployments(): void {
		$options = $this->get_options();
		if ( empty( $options[ self::OPTION_NAME ] ) ) {
			return;
		}

		foreach ( $options[ self::OPTION_NAME ] as $gf_hook ) {
			switch ( $gf_hook ) {
				case 'create_form':
					add_action( 'gform_post_form_duplicated', 'jamstack_deployments_fire_webhook' );
					add_action( 'gform_after_save_form', [ $this, 'after_save_form' ], 10, 2 );
					break;
				case 'update_form':
					add_action( 'gform_after_save_form', [ $this, 'after_save_form' ], 10, 2 );
					add_action( 'gform_post_update_form_meta', 'jamstack_deployments_fire_webhook' );
					add_action( 'gform_post_form_activated', 'jamstack_deployments_fire_webhook' );
					add_action( 'gform_post_form_deactivated', 'jamstack_deployments_fire_webhook' );
					add_action( 'gform_post_form_restored', 'jamstack_deployments_fire_webhook' );
					add_action( 'gform_post_form_trashed', 'jamstack_deployments_fire_webhook' );
					break;
				case 'delete_form':
					add_action( 'gform_after_delete_form', 'jamstack_deployments_fire_webhook' );
					break;
				case 'create_entry':
					add_action( 'gform_after_submission', 'jamstack_deployments_fire_webhook' );
					break;
				case 'update_entry':
					add_action( 'gform_after_update_entry', 'jamstack_deployments_fire_webhook' );
					add_action( 'gform_post_update_entry', 'jamstack_deployments_fire_webhook' );
					break;
				case 'create_draft_entry':
					add_action( 'gform_incomplete_submission_post_save', 'jamstack_deployments_fire_webhook' );
					break;
			}
		}
	}

	/**
	 * Triggers the correct deployment when a form is saved.
	 *
	 * @internal called by `gform_after_save_form`
	 *
	 * @param array<string,mixed> $form The form array.
	 * @param bool                $is_new .
	 */
	public function after_save_form( array $form, bool $is_new ): void {
		$options = $this->get_options();

		if ( in_array( 'create_form', $options[ self::OPTION_NAME ], true ) && $is_new ) {
			\jamstack_deployments_fire_webhook();
		} elseif ( in_array( 'update_form', $options[ self::OPTION_NAME ], true ) && ! $is_new ) {
			\jamstack_deployments_fire_webhook();
		}
	}
}
