<?php
/**
 * Stubs for the third-party plugins that the plugin integrates with, but which aren't available to PHPStan.
 *
 * Gravity Forms itself is scanned from `tests/_output/plugins/gravityforms`, installed by `bin/install-gravityforms.sh`.
 *
 * @package WPGraphQL\GF
 *
 * phpcs:ignoreFile
 */

namespace {
	/**
	 * Gravity Forms Quiz Add-On.
	 */
	class GFQuiz extends GFAddOn {
		/**
		 * @return self
		 */
		public static function get_instance() {}

		/**
		 * @param array<string,mixed> $form
		 *
		 * @return float|int
		 */
		public function get_max_score( $form ) {}

		/**
		 * @param array<string,mixed> $form
		 * @param array<int,array<string,mixed>> $search_criteria
		 *
		 * @return array<string,mixed>
		 */
		public function get_results_data( $form, $fields, $search_criteria = [], $state_array = [], $max_execution_time = 15 ) {}

		/**
		 * @return array<string,mixed>
		 */
		public function get_results_page_config() {}

		/**
		 * @param mixed     $value
		 * @param \GF_Field $field
		 *
		 * @return mixed
		 */
		public function maybe_format_field_values( $value, $field ) {}
	}

	/**
	 * @return \GFQuiz
	 */
	function gf_quiz() {}

	/**
	 * Gravity Forms Signature Add-On.
	 */
	class GFSignature extends GFAddOn {
		/**
		 * @return string
		 */
		public static function get_signatures_folder() {}

		/**
		 * @param string    $input_name
		 * @param string    $name_prefix
		 * @param int|int[] $index
		 *
		 * @return string
		 */
		public function save_signature( $input_name, $name_prefix = '', $index = 0 ) {}

		/**
		 * @param mixed $filename
		 *
		 * @return void
		 */
		public function delete_signature_file( $filename ) {}
	}

	/**
	 * @return \GFSignature
	 */
	function gf_signature() {}

	/**
	 * Gravity Forms Signature Add-On field.
	 */
	class GF_Field_Signature extends GF_Field {
		/**
		 * @param array<string,mixed> $form
		 *
		 * @return array<string,mixed>
		 */
		public function get_signaturepad_init_options( $form ) {}
	}

	/**
	 * WPGatsby's copy of the weDevs Settings API.
	 */
	class WPGraphQL_Settings_API {
		/**
		 * @param array<string,mixed> $section
		 *
		 * @return $this
		 */
		public function add_section( $section ) {}

		/**
		 * @param string              $section
		 * @param array<string,mixed> $field
		 *
		 * @return $this
		 */
		public function add_field( $section, $field ) {}

		/**
		 * @return void
		 */
		public function admin_init() {}
	}

	/**
	 * WP Jamstack Deployments.
	 */
	define( 'CRGEARY_JAMSTACK_DEPLOYMENTS_OPTIONS_KEY', 'wp-jamstack-deployments' );

	/**
	 * @return array<string,mixed>
	 */
	function jamstack_deployments_get_options() {}

	/**
	 * @return void
	 */
	function jamstack_deployments_fire_webhook() {}

	/**
	 * @param int      $id
	 * @param \WP_Post $post
	 * @param bool     $update
	 *
	 * @return void
	 */
	function jamstack_deployments_fire_webhook_save_post( $id, $post, $update ) {}

	/**
	 * @param string   $new_status
	 * @param string   $old_status
	 * @param \WP_Post $post
	 *
	 * @return void
	 */
	function jamstack_deployments_fire_webhook_transition_post_status( $new_status, $old_status, $post ) {}

	/**
	 * @return void
	 */
	function jamstack_deployments_fire_webhook_created_term( $id, $tax_id, $tax_slug ) {}

	/**
	 * @return void
	 */
	function jamstack_deployments_fire_webhook_delete_term( $id, $tax_id, $tax_slug, $term, $object_ids ) {}

	/**
	 * @return void
	 */
	function jamstack_deployments_fire_webhook_edit_term( $id, $tax_id, $tax_slug ) {}

	/**
	 * @return void
	 */
	function jamstack_deployments_fire_webhook_acf_save_post( $id ) {}
}

namespace Crgeary\JAMstackDeployments {
	class Field {
		/**
		 * @param array<string,mixed> $args
		 *
		 * @return void
		 */
		public static function checkboxes( $args ) {}
	}
}

namespace WPGatsby\ActionMonitor {
	class ActionMonitor {}
}

namespace WPGatsby\ActionMonitor\Monitors {
	use WPGatsby\ActionMonitor\ActionMonitor;

	abstract class Monitor {
		/**
		 * @var \WPGatsby\ActionMonitor\ActionMonitor
		 */
		protected $action_monitor;

		/**
		 * @param \WPGatsby\ActionMonitor\ActionMonitor $action_monitor
		 */
		public function __construct( ActionMonitor $action_monitor ) {}

		/**
		 * @param array<string,mixed> $args
		 *
		 * @return void
		 */
		public function log_action( array $args ) {}

		/**
		 * @return mixed
		 */
		abstract public function init();
	}
}

namespace WPGraphQL\SmartCache\Cache {
	class Invalidation {
		/**
		 * @param string              $key
		 * @param string              $event
		 * @param array<string,mixed> $context
		 *
		 * @return void
		 */
		public function purge( $key, $event = 'undefined event', $context = [] ) {}

		/**
		 * @param string              $id_prefix
		 * @param mixed|string|int    $id
		 * @param string              $event
		 * @param array<string,mixed> $context
		 *
		 * @return void
		 */
		public function purge_nodes( $id_prefix, $id, $event = 'unknown event', $context = [] ) {}
	}
}
