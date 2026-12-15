<?php
/**
 * Enables support for WPGraphQL Smart Cache.
 *
 * @package WPGraphQL\GF\Extensions\WPGraphQLSmartCache
 * @since 0.13.5
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\WPGraphQLSmartCache;

use GFAPI;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Type\WPObject\Entry\DraftEntry;
use WPGraphQL\GF\Type\WPObject\Entry\EntryNote;
use WPGraphQL\GF\Type\WPObject\Entry\SubmittedEntry;
use WPGraphQL\GF\Type\WPObject\Form\Form;
use WPGraphQL\GF\Vendor\AxeWP\Common\Contracts\Interfaces\Registrable;

/**
 * Class - WPGraphQLSmartCache
 *
 * @internal
 */
final class WPGraphQLSmartCache implements Registrable {
	/**
	 * The Gravity Forms actions that change a form.
	 *
	 * @var string[]
	 */
	private const FORM_ACTIONS = [
		'gform_post_form_activated',
		'gform_post_form_deactivated',
		'gform_post_form_restored',
		'gform_post_form_trashed',
		'gform_after_delete_form',
	];

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'graphql_cache_invalidation_init', [ $this, 'register_purge_hooks' ] );
	}

	/**
	 * Purges the cached queries of forms, entries and entry notes when they change.
	 *
	 * @internal called by `graphql_cache_invalidation_init`
	 *
	 * @param \WPGraphQL\SmartCache\Cache\Invalidation $invalidation The Smart Cache invalidation instance.
	 */
	public function register_purge_hooks( $invalidation ): void {
		$this->register_form_hooks( $invalidation );
		$this->register_entry_hooks( $invalidation );
		$this->register_entry_note_hooks( $invalidation );
	}

	/**
	 * Purges the cached queries of a form when it changes.
	 *
	 * @param \WPGraphQL\SmartCache\Cache\Invalidation $invalidation The Smart Cache invalidation instance.
	 */
	private function register_form_hooks( $invalidation ): void {
		$purge_form = static function ( $form_id ) use ( $invalidation ): void {
			$form_id = absint( $form_id );
			if ( ! $form_id ) {
				return;
			}

			$event = 'gravityforms_form_updated';

			$invalidation->purge_nodes( FormsLoader::$name, $form_id, $event );
			$invalidation->purge( 'list:' . strtolower( Form::get_type_name() ), $event );
		};

		foreach ( self::FORM_ACTIONS as $action ) {
			add_action( $action, $purge_form );
		}

		// Runs whenever the form, its confirmations or its notifications are created, updated, duplicated or imported.
		add_action( 'gform_post_update_form_meta', static fn ( $form_meta, $form_id ) => $purge_form( $form_id ), 10, 2 );

		// The form editor saves the title after the form meta, so purge again once it's done.
		add_action( 'gform_after_save_form', static fn ( $form ) => $purge_form( $form['id'] ?? 0 ) );
	}

	/**
	 * Purges the cached queries of an entry or draft entry when it changes.
	 *
	 * @param \WPGraphQL\SmartCache\Cache\Invalidation $invalidation The Smart Cache invalidation instance.
	 */
	private function register_entry_hooks( $invalidation ): void {
		$purge_entry = static function ( $entry_id ) use ( $invalidation ): void {
			$event = 'gravityforms_entry_updated';

			$invalidation->purge_nodes( EntriesLoader::$name, absint( $entry_id ), $event );
			$invalidation->purge( 'list:' . strtolower( SubmittedEntry::get_type_name() ), $event );
		};

		add_action( 'gform_post_update_entry_property', $purge_entry );
		add_action( 'gform_delete_entry', $purge_entry );
		add_action( 'gform_after_update_entry', static fn ( $form, $entry_id ) => $purge_entry( $entry_id ), 10, 2 );

		// These pass the entry instead of its ID.
		foreach ( [ 'gform_after_submission', 'gform_post_add_entry', 'gform_post_update_entry' ] as $action ) {
			add_action( $action, static fn ( $entry ) => $purge_entry( $entry['id'] ?? 0 ) );
		}

		$purge_draft_entry = static function ( $resume_token ) use ( $invalidation ): void {
			$event = 'gravityforms_draft_entry_updated';

			$invalidation->purge_nodes( DraftEntriesLoader::$name, $resume_token, $event );
			$invalidation->purge( 'list:' . strtolower( DraftEntry::get_type_name() ), $event );
		};

		add_action( 'gform_incomplete_submission_post_save', static fn ( $submission, $resume_token ) => $purge_draft_entry( $resume_token ), 10, 2 );
		add_action( 'graphql_gf_after_delete_draft_entry', $purge_draft_entry );
	}

	/**
	 * Purges the cached queries of an entry note when it changes.
	 *
	 * @param \WPGraphQL\SmartCache\Cache\Invalidation $invalidation The Smart Cache invalidation instance.
	 */
	private function register_entry_note_hooks( $invalidation ): void {
		$purge_note = static function ( $note_id ) use ( $invalidation ): void {
			$event = 'gravityforms_entry_note_updated';

			$invalidation->purge_nodes( EntryNotesLoader::$name, absint( $note_id ), $event );
			$invalidation->purge( 'list:' . strtolower( EntryNote::get_type_name() ), $event );
		};

		// New notes aren't tracked by the queries of their entry.
		add_action(
			'gform_post_note_added',
			static function ( $note_id, $entry_id ) use ( $invalidation, $purge_note ): void {
				$purge_note( $note_id );
				$invalidation->purge_nodes( EntriesLoader::$name, absint( $entry_id ), 'gravityforms_entry_note_updated' );
			},
			10,
			2
		);
		add_action( 'graphql_gf_after_update_entry_note', $purge_note );
		add_action( 'gform_pre_note_deleted', $purge_note );

		// Deleting an entry removes its notes without firing `gform_pre_note_deleted`.
		add_action(
			'gform_delete_entry',
			static function ( $entry_id ) use ( $purge_note ): void {
				$notes = GFAPI::get_notes( [ 'entry_id' => absint( $entry_id ) ] );

				foreach ( is_array( $notes ) ? $notes : [] as $note ) {
					$purge_note( $note->id );
				}
			}
		);
	}
}
