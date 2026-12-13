<?php
/**
 * Entry Model class
 *
 * @package \WPGraphQL\GF\Model
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Model;

use GFAPI;
use GraphQLRelay\Relay;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\Model\Model;

/**
 * Class - Entry
 *
 * @property ?int                     $createdByDatabaseId The database ID of the user who created the entry.
 * @property ?string                  $createdById         The Global ID of the user who created the entry.
 * @property ?string                  $dateCreated         The date the entry was created.
 * @property ?string                  $dateCreatedGmt      The date the entry was created in GMT.
 * @property ?string                  $dateUpdated         The date the entry was updated.
 * @property ?string                  $dateUpdatedGmt      The date the entry was updated in GMT.
 * @property array<int|string,mixed>  $entry               The underlying Entry to be modeled.
 * @property ?array<int|string,mixed> $entryValues         The values of the entry.
 * @property ?string                  $formId              The Global ID of the form the entry belongs to.
 * @property ?int                     $formDatabaseId      The database ID of the form the entry belongs to.
 * @property string                   $id                  The Global ID of the entry.
 * @property ?string                  $ip                  The IP address of the user who created the entry.
 * @property bool                     $isDraft             Whether the entry is a draft.
 * @property bool                     $isSubmitted         Whether the entry has been submitted.
 * @property ?string                  $sourceUrl           The source URL of the entry.
 * @property ?string                  $userAgent           The user agent of the user who created the entry.
 *
 * --- Fields specific to the model ---
 * @property ?string                  $currency            The currency code of the entry.
 * @property ?int                     $databaseId          The database ID of the entry.
 * @property bool                     $isFulfilled         Whether the entry has been fulfilled.
 * @property bool                     $isStarred           Whether the entry has been starred.
 * @property bool                     $isRead              Whether the entry has been read.
 * @property ?float                   $paymentAmount       The payment amount of the entry.
 * @property ?string                  $paymentDate         The payment date of the entry, in the site timezone.
 * @property ?string                  $paymentDateGmt      The payment date of the entry, in GMT.
 * @property ?string                  $paymentMethod       The payment method of the entry.
 * @property ?string                  $paymentStatus       The payment status of the entry.
 * @property ?int                     $postDatabaseId      The database ID of the post the entry is associated with.
 * @property ?string                  $status              The status of the entry.
 * @property ?string                  $transactionId       The transaction ID of the entry.
 * @property ?int                     $transactionType     The transaction type of the entry.
 *
 * @extends \WPGraphQL\Model\Model<array<int|string,mixed>>
 */
class SubmittedEntry extends Model {
	use ResolvedFieldsTrait;

	/**
	 * Entry constructor.
	 *
	 * @param array<int|string,mixed> $entry The incoming entry to be modeled.
	 *
	 * @throws \Exception .
	 */
	public function __construct( $entry ) {
		$this->data = $entry;

		parent::__construct();
	}

	/**
	 * {@inheritDoc}
	 */
	protected function is_private(): bool {
		$can_view = false;

		if (
			current_user_can( 'gravityforms_view_entries' ) ||
			current_user_can( 'gform_full_access' ) ||
			// Owners can view their entry if they can see the form.
			(
				is_user_logged_in()
				&& get_current_user_id() === absint( $this->data['created_by'] )
				&& ! Form::is_hidden( GFAPI::get_form( (int) $this->data['form_id'] ) ?: [] )
			) ) {
			$can_view = true;
		}

		/**
		 * Filter to control whether the user should be allowed to view entries.
		 *
		 * @since 0.10.0
		 * @deprecated 0.13.5 Use `graphql_gf_can_view_form_entries` instead. Will be removed in the next breaking release.
		 *
		 * @param bool                    $can_view_entries Whether the current user should be allowed to view form entries.
		 * @param int                     $form_id          The specific form ID being queried.
		 * @param int                     $entry_id         The specific entry ID being queried.
		 * @param array<int|string,mixed> $entry            The entry array.
		 */
		$can_view = apply_filters_deprecated( 'graphql_gf_can_view_entries', [ $can_view, $this->data['form_id'], (int) $this->data['id'], $this->data ], '0.13.5', 'graphql_gf_can_view_form_entries' );

		/**
		 * Filters whether the current user can view the entries of a form.
		 *
		 * Applied to each entry, and once per form to entry connections and `quizResults`, with a null `$entry`.
		 *
		 * @since 0.13.5
		 *
		 * @param bool                     $can_view Whether the current user can view the entries.
		 * @param int                      $form_id  The form ID.
		 * @param ?array<int|string,mixed> $entry    The entry, or null when checking the form's entries as a whole.
		 */
		$can_view = apply_filters( 'graphql_gf_can_view_form_entries', $can_view, (int) $this->data['form_id'], $this->data );

		return ! $can_view;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function init(): void {
		if ( empty( $this->fields ) ) {
			// Payment data needs a Gravity Forms capability, even if `graphql_gf_can_view_form_entries` makes the entry public.
			$payment_capability = current_user_can( 'gform_full_access' ) ? 'gform_full_access' : 'gravityforms_view_entries';

			$this->fields = [
				// Interface fields.
				'createdByDatabaseId' => fn (): ?int => ! empty( $this->data['created_by'] ) ? (int) $this->data['created_by'] : null,
				'createdById'         => fn (): ?string => ! empty( $this->data['created_by'] ) ? Relay::toGlobalId( 'user', $this->data['created_by'] ) : null,
				'dateCreated'         => fn (): ?string => ! empty( $this->data['date_created'] ) ? get_date_from_gmt( $this->data['date_created'] ) : null,
				'dateCreatedGmt'      => fn (): ?string => ! empty( $this->data['date_created'] ) ? $this->data['date_created'] : null,
				'dateUpdated'         => fn (): ?string => ! empty( $this->data['date_updated'] ) ? get_date_from_gmt( $this->data['date_updated'] ) : null,
				'dateUpdatedGmt'      => fn (): ?string => ! empty( $this->data['date_updated'] ) ? $this->data['date_updated'] : null,
				'entry'               => fn (): array => $this->data,
				'entryValues'         => fn (): ?array => array_filter( $this->data, static fn ( $key ) => is_numeric( $key ), ARRAY_FILTER_USE_KEY ) ?: null,
				'formDatabaseId'      => fn (): ?int => ! empty( $this->data['form_id'] ) ? (int) $this->data['form_id'] : null,
				'formId'              => fn () => ! empty( $this->data['form_id'] ) ? Relay::toGlobalId( FormsLoader::$name, $this->data['form_id'] ) : null,
				'id'                  => fn (): string => Relay::toGlobalId( EntriesLoader::$name, (string) $this->data['id'] ),
				'ip'                  => fn (): ?string => ! empty( $this->data['ip'] ) ? $this->data['ip'] : null,
				'isDraft'             => fn (): bool => ! empty( $this->data['resume_token'] ),
				'isSubmitted'         => fn (): bool => ! empty( $this->data['id'] ),
				'sourceUrl'           => fn (): ?string => ! empty( $this->data['source_url'] ) ? $this->data['source_url'] : null,
				'userAgent'           => fn (): ?string => ! empty( $this->data['user_agent'] ) ? $this->data['user_agent'] : null,

				// Fields specific to the model.
				'databaseId'          => fn (): ?int => ! empty( $this->data['id'] ) ? (int) $this->data['id'] : null,
				'isFulfilled'         => fn (): bool => ! empty( $this->data['is_fulfilled'] ),
				'isStarred'           => fn (): bool => ! empty( $this->data['is_starred'] ),
				'isRead'              => fn (): bool => ! empty( $this->data['is_read'] ),
				'currency'            => fn (): ?string => ! empty( $this->data['currency'] ) ? $this->data['currency'] : null,
				'paymentAmount'       => [
					'callback'   => fn (): ?float => isset( $this->data['payment_amount'] ) ? (float) $this->data['payment_amount'] : null,
					'capability' => $payment_capability,
				],
				'paymentDate'         => [
					'callback'   => fn (): ?string => ! empty( $this->data['payment_date'] ) ? get_date_from_gmt( $this->data['payment_date'] ) : null,
					'capability' => $payment_capability,
				],
				'paymentDateGmt'      => [
					'callback'   => fn (): ?string => ! empty( $this->data['payment_date'] ) ? $this->data['payment_date'] : null,
					'capability' => $payment_capability,
				],
				'paymentMethod'       => [
					'callback'   => fn (): ?string => ! empty( $this->data['payment_method'] ) ? $this->data['payment_method'] : null,
					'capability' => $payment_capability,
				],
				'paymentStatus'       => [
					'callback'   => fn (): ?string => ! empty( $this->data['payment_status'] ) ? $this->data['payment_status'] : null,
					'capability' => $payment_capability,
				],
				'postDatabaseId'      => fn (): ?int => ! empty( $this->data['post_id'] ) ? (int) $this->data['post_id'] : null,
				'status'              => fn (): ?string => ! empty( $this->data['status'] ) ? $this->data['status'] : null,
				'transactionId'       => [
					'callback'   => fn (): ?string => ! empty( $this->data['transaction_id'] ) ? $this->data['transaction_id'] : null,
					'capability' => $payment_capability,
				],
				'transactionType'     => [
					'callback'   => fn (): ?int => ! empty( $this->data['transaction_type'] ) ? (int) $this->data['transaction_type'] : null,
					'capability' => $payment_capability,
				],
			];
		}
	}
}
