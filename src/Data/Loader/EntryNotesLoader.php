<?php
/**
 * DataLoader - EntryNotesLoader
 *
 * Loads Gravity Forms entry notes.
 *
 * @package WPGraphQL\GF\Data\Loader
 * @since @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\Loader;

use GFAPI;
use WPGraphQL\Data\Loader\AbstractDataLoader;
use WPGraphQL\GF\Model\EntryNote;

/**
 * Class - EntryNotesLoader
 *
 * @internal
 */
final class EntryNotesLoader extends AbstractDataLoader {
	/**
	 * Loader name.
	 *
	 * @var string
	 */
	public static string $name = 'gf_entry_note';

	/**
	 * {@inheritDoc}
	 *
	 * @param array<string,mixed> $entry_note The entry note data.
	 * @param mixed               $key        The key.
	 */
	protected function get_model( $entry_note, $key ): EntryNote {
		return new EntryNote( $entry_note );
	}

	/**
	 * {@inheritDoc}
	 *
	 * @param int[] $keys Array of IDs to load.
	 *
	 * @return array<int|string,?array<string,mixed>>
	 */
	protected function loadKeys( array $keys ) {
		if ( empty( $keys ) ) {
			return $keys;
		}

		$loaded_notes = [];
		foreach ( $keys as $key ) {
			if ( empty( $key ) ) {
				continue;
			}

			$note                 = GFAPI::get_note( (int) $key );
			$loaded_notes[ $key ] = ! is_wp_error( $note ) && ! empty( $note ) ? (array) $note : null;
		}

		return $loaded_notes;
	}
}
