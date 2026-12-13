<?php
/**
 * DraftEntry Model class
 *
 * @package \WPGraphQL\GF\Model
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Model;

use GFAPI;
use GraphQLRelay\Relay;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\Model\Model;

/**
 * Class - DraftEntry
 *
 * @property ?int                     $createdByDatabaseId The database ID of the user who created the draft entry.
 * @property ?string                  $createdById         The Global ID of the user who created the draft entry.
 * @property string                   $dateCreated         The date the draft entry was created.
 * @property string                   $dateCreatedGmt      The date the draft entry was created in GMT.
 * @property ?string                  $dateUpdated         The date the draft entry was updated.
 * @property ?string                  $dateUpdatedGmt      The date the draft entry was updated in GMT.
 * @property array<int|string,mixed>  $entry               The underlying DraftEntry to be modeled.
 * @property ?array<int|string,mixed> $entryValues         The values of the draft entry.
 * @property ?string                  $formId              The Global ID of the form the draft entry belongs to.
 * @property ?int                     $formDatabaseId      The database ID of the form the draft entry belongs to.
 * @property string                   $id                  The Global ID of the draft entry.
 * @property ?string                  $ip                  The IP address of the user who created the draft entry.
 * @property bool                     $isDraft             Whether the entry is a draft.
 * @property bool                     $isSubmitted         Whether the entry has been submitted.
 * @property ?string                  $sourceUrl           The source URL of the draft entry.
 * @property ?string                  $userAgent           The user agent of the user who created the draft entry.
 *
 * --- Fields specific to the model ---
 * @property ?string                  $currency            The currency code of the draft entry.
 * @property string                   $resumeToken         The resume token of the draft entry.
 *
 * @extends \WPGraphQL\Model\Model<array<int|string,mixed>>
 */
class DraftEntry extends Model {
	use ResolvedFieldsTrait;

	/**
	 * Stores the decoded draft entry Submission.
	 *
	 * @var array<int|string,mixed> $submission
	 */
	protected $submission;

	/**
	 * Stores the draft entry resume token/
	 *
	 * @var string $resume_token
	 */
	protected $resume_token;

	/**
	 * DraftEntry constructor.
	 *
	 * @param array<int|string,mixed> $entry The incoming DraftEntry to be modeled.
	 * @param string                  $resume_token the resume token to use.
	 *
	 * @throws \Exception .
	 */
	public function __construct( $entry, string $resume_token ) {
		$this->data         = $entry;
		$this->submission   = json_decode( $this->data['submission'], true );
		$this->resume_token = $resume_token;

		parent::__construct();
	}

	/**
	 * {@inheritDoc}
	 */
	protected function is_private(): bool {
		$can_view = ! Form::is_hidden( GFAPI::get_form( (int) $this->data['form_id'] ) ?: [] );

		/**
		 * Filter to control whether the user should be allowed to view draft entries.
		 *
		 * @since 0.10.0
		 *
		 * @param bool $can_view_entries Whether the current user should be allowed to view form entries.
		 * @param int  $form_ids The specific form ID being queried.
		 * @param string $resume_token The specific resume token being queried.
		 * @param array $draft_entry the current draft entry.
		 */
		$can_view = apply_filters( 'graphql_gf_can_view_draft_entries', $can_view, $this->data['form_id'], $this->resume_token, $this->data );

		return ! $can_view;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function init(): void {
		if ( empty( $this->fields ) ) {
			// Gravity Forms stores 'NULL' if the draft was created by a guest.
			$created_by = absint( $this->submission['partial_entry']['created_by'] ?? 0 ) ?: null;

			// Null unless it was provided to the mutation. Older drafts can have an integer here.
			$date_created = $this->submission['partial_entry']['date_created'] ?? null;
			$date_created = ! empty( $date_created ) && is_string( $date_created ) ? $date_created : $this->data['date_created'];

			$this->fields = [
				// Interface fields.
				'createdByDatabaseId' => static fn (): ?int => $created_by,
				'createdById'         => static fn (): ?string => null !== $created_by ? Relay::toGlobalId( 'user', (string) $created_by ) : null,
				'dateCreated'         => static fn (): string => get_date_from_gmt( $date_created ),
				'dateCreatedGmt'      => static fn (): string => $date_created,
				'dateUpdated'         => fn (): ?string => ! empty( $this->submission['partial_entry']['date_updated'] ) ? get_date_from_gmt( $this->submission['partial_entry']['date_updated'] ) : null,
				'dateUpdatedGmt'      => fn (): ?string => ! empty( $this->submission['partial_entry']['date_updated'] ) ? $this->submission['partial_entry']['date_updated'] : null,
				'entry'               => fn (): array => $this->submission['partial_entry'],
				'entryValues'         => fn (): ?array => array_filter( $this->submission['partial_entry'], static fn ( $key ) => is_numeric( $key ), ARRAY_FILTER_USE_KEY ) ?: null,
				'formId'              => fn () => ! empty( $this->data['form_id'] ) ? Relay::toGlobalId( FormsLoader::$name, $this->data['form_id'] ) : null,
				'formDatabaseId'      => fn (): ?int => ! empty( $this->data['form_id'] ) ? (int) $this->data['form_id'] : null,
				'id'                  => fn (): string => Relay::toGlobalId( DraftEntriesLoader::$name, $this->resume_token ),
				'ip'                  => fn (): ?string => ! empty( $this->submission['partial_entry']['ip'] ) ? $this->submission['partial_entry']['ip'] : null,
				'isDraft'             => fn (): bool => ! empty( $this->resume_token ),
				'isSubmitted'         => fn (): bool => ! empty( $this->submission['partial_entry']['id'] ),
				'sourceUrl'           => fn (): ?string => ! empty( $this->submission['partial_entry']['source_url'] ) ? $this->submission['partial_entry']['source_url'] : null,
				'userAgent'           => fn (): ?string => ! empty( $this->submission['partial_entry']['user_agent'] ) ? $this->submission['partial_entry']['user_agent'] : null,

				// Fields specific to the model.
				'currency'            => fn (): ?string => ! empty( $this->submission['partial_entry']['currency'] ) ? (string) $this->submission['partial_entry']['currency'] : null,
				'resumeToken'         => fn (): string => $this->resume_token,
			];
		}
	}
}
