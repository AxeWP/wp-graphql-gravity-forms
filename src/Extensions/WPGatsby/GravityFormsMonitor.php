<?php
/**
 * Creates WPGatsby Action Monitor for Gravity Forms
 *
 * @package WPGraphQL\GF\Extensions\WPGatsby
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\WPGatsby;

use GraphQLRelay\Relay;
use WPGatsby\ActionMonitor\ActionMonitor;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Type\WPObject\Entry\DraftEntry;
use WPGraphQL\GF\Type\WPObject\Entry\SubmittedEntry;
use WPGraphQL\GF\Type\WPObject\Form\Form;

/**
 * Class - ActionMonitors
 *
 * @internal
 */
final class GravityFormsMonitor extends \WPGatsby\ActionMonitor\Monitors\Monitor {
	/**
	 * An array of enabled actions to monitor.
	 *
	 * @var string[]
	 */
	private array $enabled_actions;

	/**
	 * The class constructor.
	 *
	 * @param \WPGatsby\ActionMonitor\ActionMonitor $action_monitor .
	 */
	public function __construct( ActionMonitor $action_monitor ) {
		$this->enabled_actions = Settings::get_enabled_actions();

		parent::__construct( $action_monitor );
	}

	/**
	 * {@inheritDoc}
	 *
	 * @todo Trigger on delete entry, once filter is added.
	 */
	public function init(): void {
		// Create form.
		add_action( 'gform_post_form_duplicated', [ $this, 'after_duplicate_form' ], 10, 2 );
		// Create or update form.
		add_action( 'gform_after_save_form', [ $this, 'after_save_form' ], 10, 2 );
		// Update form.
		add_action( 'gform_post_update_form_meta', [ $this, 'post_update_form_meta' ], 10, 2 );
		add_action( 'gform_post_form_activated', [ $this, 'after_update_form' ] );
		add_action( 'gform_post_form_deactivated', [ $this, 'after_update_form' ] );
		add_action( 'gform_post_form_restored', [ $this, 'after_update_form' ] );
		add_action( 'gform_post_form_trashed', [ $this, 'after_update_form' ] );
		// Delete form.
		add_action( 'gform_after_delete_form', [ $this, 'after_delete_form' ] );
		// Create submission.
		add_action( 'gform_after_submission', [ $this, 'after_create_entry' ] );
		// Update Submission.
		add_action( 'gform_after_update_entry', [ $this, 'after_update_entry' ], 10, 2 );
		add_action( 'gform_post_update_entry', [ $this, 'post_update_entry' ], 10 );
		// Save draft entry.
		add_action( 'gform_incomplete_submission_post_save', [ $this, 'after_save_draft_entry' ], 10, 2 );
	}

	/**
	 * Logs a Gatsby action.
	 *
	 * @param string              $action_name the name of the action defined in the settings.
	 * @param array<string,mixed> $args the action config.
	 */
	public function log( string $action_name, array $args ): void {
		if ( ! in_array( $action_name, $this->enabled_actions, true ) ) {
			return;
		}

		$this->log_action( $args );
	}

	/**
	 * Triggers a Gatsby `log_action()` after a form is created.
	 *
	 * @param int $form_id .
	 */
	public function after_create_form( int $form_id ): void {
		$args = [
			'action_type'         => 'CREATE',
			'title'               => sprintf( 'Form #%d', $form_id ),
			'node_id'             => $form_id,
			'relay_id'            => Relay::toGlobalId( FormsLoader::$name, (string) $form_id ),
			'graphql_single_name' => Form::get_type_name(),
			'graphql_plural_name' => Form::get_type_name() . 's',
			// Forms don't have post status. This is for Gatsby.
			'status'              => 'publish',
		];
		$this->log( 'create_form', $args );
	}

	/**
	 * Wraps `after_update_form()` for specific gf actions.
	 *
	 * @internal called by `gform_post_form_duplicated`
	 *
	 * @param int $old_id .
	 * @param int $new_id .
	 */
	public function after_duplicate_form( int $old_id, int $new_id ): void {
		$this->after_create_form( $new_id );
	}

	/**
	 * Triggers a Gatsby `log_action()` after a form is updated.
	 *
	 * @internal called by `gform_post_form_activated`, `gform_post_form_deactivated`, `gform_post_form_restored` and `gform_post_form_trashed`
	 *
	 * @param int $form_id .
	 */
	public function after_update_form( int $form_id ): void {
		$args = [
			'action_type'         => 'UPDATE',
			'title'               => sprintf( 'Form #%d', $form_id ),
			'node_id'             => $form_id,
			'relay_id'            => Relay::toGlobalId( FormsLoader::$name, (string) $form_id ),
			'graphql_single_name' => Form::get_type_name(),
			'graphql_plural_name' => Form::get_type_name() . 's',
			// Forms don't have post status. This is for Gatsby.
			'status'              => 'publish',
		];
		$this->log( 'update_form', $args );
	}

	/**
	 * Wraps `after_update_form()` for specific gf actions.
	 *
	 * @internal called by `gform_post_update_form_meta`
	 *
	 * @param mixed $form_meta .
	 * @param int   $form_id The form ID.
	 */
	public function post_update_form_meta( $form_meta, int $form_id ): void {
		$this->after_update_form( $form_id );
	}

	/**
	 * Triggers either `after_create_form()` or `after_update_form()`
	 *
	 * @internal called by `gform_after_save_form`
	 *
	 * @param array<string,mixed> $form   The form array.
	 * @param bool                $is_new Whether the form was created or updated.
	 */
	public function after_save_form( array $form, bool $is_new ): void {
		if ( $is_new ) {
			$this->after_create_form( (int) $form['id'] );
		} else {
			$this->after_update_form( (int) $form['id'] );
		}
	}

	/**
	 * Triggers a Gatsby `log_action()` after a form is deleted.
	 *
	 * @internal called by `gform_after_delete_form`
	 *
	 * @param int $form_id .
	 */
	public function after_delete_form( int $form_id ): void {
		$args = [
			'action_type'         => 'DELETE',
			'title'               => sprintf( 'Form #%d', $form_id ),
			'node_id'             => $form_id,
			'relay_id'            => Relay::toGlobalId( FormsLoader::$name, (string) $form_id ),
			'graphql_single_name' => Form::get_type_name(),
			'graphql_plural_name' => Form::get_type_name() . 's',
			// Forms don't have post status. This is for Gatsby.
			'status'              => 'trash',
		];
		$this->log( 'delete_form', $args );
	}

	/**
	 * Triggers a Gatsby `log_action()` after an entry is created.
	 *
	 * @internal called by `gform_after_submission`
	 *
	 * @param array<int|string,mixed> $entry The entry array.
	 */
	public function after_create_entry( array $entry ): void {
		$args = [
			'action_type'         => 'CREATE',
			'title'               => sprintf( 'Entry #%s', $entry['id'] ),
			'node_id'             => (int) $entry['id'],
			'relay_id'            => Relay::toGlobalId( EntriesLoader::$name, (string) $entry['id'] ),
			'graphql_single_name' => SubmittedEntry::get_type_name(),
			'graphql_plural_name' => SubmittedEntry::get_type_name() . 's',
			// Forms don't have post status. This is for Gatsby.
			'status'              => 'publish',
		];
		$this->log( 'create_entry', $args );
	}

	/**
	 * Triggers a Gatsby `log_action()` after an entry is updated.
	 *
	 * @internal called by `gform_after_update_entry`
	 *
	 * @param array<string,mixed> $form The form array.
	 * @param int                 $entry_id The entry ID.
	 */
	public function after_update_entry( array $form, int $entry_id ): void {
		$args = [
			'action_type'         => 'UPDATE',
			'title'               => sprintf( 'Entry #%d', $entry_id ),
			'node_id'             => $entry_id,
			'relay_id'            => Relay::toGlobalId( EntriesLoader::$name, (string) $entry_id ),
			'graphql_single_name' => SubmittedEntry::get_type_name(),
			'graphql_plural_name' => SubmittedEntry::get_type_name() . 's',
			// Forms don't have post status. This is for Gatsby.
			'status'              => 'publish',
		];
		$this->log( 'update_entry', $args );
	}

	/**
	 * Wraps `after_update_entry()` for specific gf actions.
	 *
	 * @internal called by `gform_post_update_entry`
	 *
	 * @param array<int|string,mixed> $entry The entry array.
	 */
	public function post_update_entry( array $entry ): void {
		$this->after_update_entry( [], (int) $entry['id'] );
	}

	/**
	 * Triggers a Gatsby `log_action()` after a draft entry is updated.
	 *
	 * Currently unused, as Draft Entries arent yet part of the schema.
	 *
	 * @internal called by `gform_incomplete_submission_post_save`
	 *
	 * @param array<int|string,mixed> $submission .
	 * @param string                  $resume_token .
	 */
	public function after_save_draft_entry( array $submission, string $resume_token ): void {
		$args = [
			'action_type'         => 'Create',
			'title'               => sprintf( 'Draft Entry #%s', $resume_token ),
			'node_id'             => $resume_token,
			'relay_id'            => Relay::toGlobalId( DraftEntriesLoader::$name, $resume_token ),
			'graphql_single_name' => DraftEntry::get_type_name(),
			'graphql_plural_name' => DraftEntry::get_type_name() . 's',
			// Forms don't have post status. This is for Gatsby.
			'status'              => 'publish',
		];
		$this->log( 'create_draft_entry', $args );
	}
}
