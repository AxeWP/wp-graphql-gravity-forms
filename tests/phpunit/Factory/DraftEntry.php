<?php
/**
 * Factory for Gravity Forms draft entries.
 *
 * @package Tests\WPGraphQL\GF\Factory
 */

namespace Tests\WPGraphQL\GF\Factory;

use GFAPI;
use GFFormsModel;
use WPGraphQL\GF\Utils\GFUtils;

/**
 * Class - Entry
 */
class DraftEntry extends \WP_UnitTest_Factory_For_Thing {
	/**
	 * Constructor
	 *
	 * @param object $factory .
	 */
	public function __construct( $factory = null ) {
		parent::__construct( $factory );

		$this->default_generation_definitions = [
			'source_url'   => '',
			'page_number'  => 1,
			'resume_token' => '',
		];
	}

	/**
	 * {@inheritDoc}
	 *
	 * WordPress 7.2+ expects a positive integer, but this factory returns a resume token.
	 *
	 * @param mixed  $object_id The value returned by create_object() or update_object().
	 * @param string $message   The message to use when the value is not valid.
	 *
	 * @throws \Exception When the value is empty or a WP_Error.
	 */
	protected function assert_valid_object_id( $object_id, string $message ): void {
		if ( empty( $object_id ) || is_wp_error( $object_id ) ) {
			throw new \Exception( $message ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped
		}
	}

	/**
	 * Creates a draft entry.
	 *
	 * With `input_values` (keyed by input name), Gravity Forms saves the draft from a "Save and Continue" submission. Otherwise, the draft is saved with the `entry` as its partial entry, and no submitted values.
	 *
	 * @param array $args entry arguments.
	 */
	public function create_object( $args ): string {
		// If input values are provided, submit the form as a "Save and Continue" draft.
		if ( isset( $args['input_values'] ) ) {
			$result = GFUtils::submit_form( $args['form_id'], [ 'gform_save' => true ] + $args['input_values'] );

			return $result['resume_token'];
		}

		$form = GFAPI::get_form( $args['form_id'] );

		$entry = array_replace(
			[
				'id'           => null,
				'post_id'      => null,
				'date_created' => null,
				'date_updated' => null,
				'form_id'      => $args['form_id'],
				'ip'           => null,
				'source_url'   => $args['source_url'] ?? null,
				'user_agent'   => null,
				'created_by'   => $args['created_by'] ?? null,
				'currency'     => 'USD',
			],
			$args['entry'] ?? []
		);

		$resume_token = 0;
		do {
			$resume_token = GFFormsModel::save_draft_submission(
				$form,
				$entry,
				null,
				$args['page_number'],
				[],
				GFFormsModel::get_form_unique_id( $args['form_id'] ),
				$args['source_url'],
				$args['resume_token'],
			);
		} while ( ! is_string( $resume_token ) );

		return $resume_token;
	}

	/**
	 * Creates multiple draft entry objects.
	 *
	 * @param int   $count number to create.
	 * @param array $args  draft entry arguments.
	 * @param array $generation_definitions .
	 */
	public function create_many( $count, $args = [], $generation_definitions = null ) {
		$resume_tokens = [];
		for ( $n = 0; $n < $count; $n++ ) {
			$resume_tokens[] = $this->create( $args );
		}

		return $resume_tokens;
	}

	/**
	 * Updates a draft entry object.
	 *
	 * @param string $resume_token .
	 * @param array  $properties properties to update.
	 */
	public function update_object( $resume_token, $properties ) {
		$properties['resume_token'] = $resume_token;
		$this->create( $properties );
	}

	/**
	 * Gets the draft entry from an object id.
	 *
	 * @param string $resume_token .
	 */
	public function get_object_by_id( $resume_token ): array {
		return GFFormsModel::get_draft_submission_values( $resume_token );
	}

	/**
	 * Delete entries.
	 *
	 * @param array|string $resume_tokens .
	 */
	public function delete( $resume_tokens ) {
		if ( ! is_array( $resume_tokens ) ) {
			$resume_tokens = [ $resume_tokens ];
		}
		foreach ( $resume_tokens as $token ) {
			$success = GFFormsModel::delete_draft_submission( $token );
		}
		return $success;
	}
}
