<?php
/**
 * Form Model class
 *
 * @package \WPGraphQL\GF\Model
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Model;

use GFCommon;
use GraphQLRelay\Relay;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Utils\GFUtils;
use WPGraphQL\Model\Model;

/**
 * Class - Form
 *
 * @property array<string,mixed>  $confirmations                The confirmations for the form.
 * @property string               $columnLayout                 How fields fill empty space in a row.
 * @property ?string              $cssClass                     The CSS class for the form.
 * @property ?string              $customRequiredIndicator      The custom required indicator for the form.
 * @property int                  $databaseId                   The database ID of the form.
 * @property ?string              $dateCreatedGmt               The date created in GMT for the form.
 * @property ?string              $dateCreated                  The date created for the form.
 * @property ?string              $description                  The description for the form.
 * @property ?string              $descriptionPlacement         The description placement for the form.
 * @property array<string,mixed>  $entryLimits                  The form entry limits.
 * @property bool                 $hasConditionalLogicAnimation Whether the form has conditional logic animation.
 * @property bool                 $hasHoneypot                  Whether the form has a honeypot.
 * @property ?string              $firstPageCssClass            The first page CSS class for the form.
 * @property array<string,mixed>  $form                         The underlying form being modeled.
 * @property ?\GF_Field[]         $formFields                   The form fields for the form.
 * @property string               $id                           The global Relay ID of the form.
 * @property bool                 $isActive                     Whether the form is active.
 * @property bool                 $isTrash                      Whether the form is in the trash.
 * @property ?string              $labelPlacement               The label placement for the form.
 * @property array<string,mixed>  $login                        The login settings for the form.
 * @property ?string              $markupVersion                The markup version for the form.
 * @property ?array<string,mixed> $notifications                The notifications for the form.
 * @property ?int                 $nextFieldId                  The next field ID for the form.
 * @property ?array<string,mixed> $pagination                   The pagination settings for the form.
 * @property ?array<string,mixed> $personalData                 The personal data settings for the form.
 * @property array<string,mixed>  $postCreation                 The post creation settings for the form.
 * @property ?string              $requiredIndicator            The required indicator for the form.
 * @property array<string,mixed>  $spamDetection                The form spam detection settings.
 * @property ?array<string,mixed> $saveAndContinue              The save and continue settings for the form.
 * @property array<string,mixed>  $scheduling                   The scheduling settings for the form.
 * @property ?string              $subLabelPlacement            The sub label placement for the form.
 * @property ?array<string,mixed> $submitButton                 The submit button settings for the form.
 * @property ?string              $title                        The title for the form.
 * @property bool                 $hasValidationSummary         Whether the form has a validation summary.
 * @property string               $validationPlacement          Where field validation messages are displayed in relation to the field input.
 * @property ?string              $version                      The version for the form.
 *
 * @extends \WPGraphQL\Model\Model<array<string,mixed>>
 */
class Form extends Model {
	/**
	 * Form constructor.
	 *
	 * @param array<string,mixed> $form The incoming form to be modeled.
	 *
	 * @throws \Exception .
	 */
	public function __construct( $form ) {
		$this->data = $form;

		parent::__construct();
	}

	/**
	 * Whether the form is trashed or inactive, and hidden from the current user.
	 *
	 * Trashed forms can only be viewed by users who can trash and restore them, and inactive forms by users who can manage them or their entries. Their entries are hidden from the same users.
	 *
	 * @param array<string,mixed> $form The form.
	 */
	public static function is_hidden( array $form ): bool {
		if ( ! empty( $form['is_trash'] ) ) {
			return ! GFCommon::current_user_can_any( 'gravityforms_delete_forms' );
		}

		if ( empty( $form['is_active'] ) ) {
			return ! GFCommon::current_user_can_any( [ 'gravityforms_edit_forms', 'gravityforms_view_entries' ] );
		}

		return false;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function is_private(): bool {
		if ( self::is_hidden( $this->data ) ) {
			return true;
		}

		if ( ! isset( $this->data['requireLogin'] ) || ! $this->data['requireLogin'] || is_user_logged_in() ) {
			return false;
		}

		return true;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function init(): void {
		if ( empty( $this->fields ) ) {
			$this->fields = [
				'confirmations'                => function (): ?array {
					if ( empty( $this->data['confirmations'] ) ) {
						return null;
					}

					// Set necessary fields before returning.
					return array_map(
						static function ( $confirmation ) {
							// By default confirmations don't have the `isActive` array key.
							$confirmation['isActive']  = isset( $confirmation['isActive'] ) ? (bool) $confirmation['isActive'] : true;
							$confirmation['isDefault'] = ! empty( $confirmation['isDefault'] );

							// Set empty pageIds to null.
							$confirmation['pageId'] = ! empty( $confirmation['pageId'] ) ? $confirmation['pageId'] : null;
							return $confirmation;
						},
						$this->data['confirmations']
					);
				},
				'columnLayout'                 => fn (): string => ! empty( $this->data['columnLayout'] ) ? $this->data['columnLayout'] : 'fill',
				'cssClass'                     => fn (): ?string => ! empty( $this->data['cssClass'] ) ? $this->data['cssClass'] : null,
				'customRequiredIndicator'      => fn (): ?string => ! empty( $this->data['customRequiredIndicator'] ) ? $this->data['customRequiredIndicator'] : null,
				'databaseId'                   => fn (): int => (int) $this->data['id'],
				'dateCreatedGmt'               => fn (): ?string => $this->data['date_created'] ?? null,
				'dateCreated'                  => fn (): ?string => ! empty( $this->data['date_created'] ) ? get_date_from_gmt( $this->data['date_created'] ) : null,
				'description'                  => fn (): ?string => $this->data['description'] ?? null,
				'descriptionPlacement'         => fn (): ?string => $this->data['descriptionPlacement'] ?? null,
				'entryLimits'                  => function (): array {
					return [
						'hasLimit'            => ! empty( $this->data['limitEntries'] ),
						'limitationPeriod'    => ! empty( $this->data['limitEntriesPeriod'] ) ? $this->data['limitEntriesPeriod'] : null,
						'limitReachedMessage' => ! empty( $this->data['limitEntriesMessage'] ) ? $this->data['limitEntriesMessage'] : null,
						'maxEntries'          => isset( $this->data['limitEntriesCount'] ) ? (int) $this->data['limitEntriesCount'] : null,
					];
				},
				'hasConditionalLogicAnimation' => fn (): bool => $this->data['enableAnimation'] ?? false,
				'hasHoneypot'                  => fn (): bool => $this->data['enableHoneypot'] ?? false,
				'firstPageCssClass'            => fn (): ?string => $this->data['firstPageCssClass'] ?? null,
				'form'                         => fn (): array => $this->data,
				'formFields'                   => fn (): ?array => ! empty( $this->data['fields'] ) ? $this->data['fields'] : null,
				'id'                           => fn (): string => Relay::toGlobalId( FormsLoader::$name, $this->data['id'] ),
				'isActive'                     => fn (): bool => ! empty( $this->data['is_active'] ),
				'isTrash'                      => fn (): bool => ! empty( $this->data['is_trash'] ),
				'labelPlacement'               => fn (): ?string => $this->data['labelPlacement'] ?? null,
				'login'                        => function (): array {
					return [
						'isLoginRequired'      => ! empty( $this->data['requireLogin'] ),
						'loginRequiredMessage' => ! empty( $this->data['requireLoginMessage'] ) ? $this->data['requireLoginMessage'] : null,
					];
				},
				'markupVersion'                => fn (): ?string => isset( $this->data['markupVersion'] ) ? (string) $this->data['markupVersion'] : null,
				'notifications'                => [
					'callback'   => fn (): ?array => ! empty( $this->data['notifications'] ) ? $this->data['notifications'] : null,
					'capability' => current_user_can( 'gform_full_access' ) ? 'gform_full_access' : 'gravityforms_edit_forms',
				],
				'nextFieldId'                  => fn (): ?int => isset( $this->data['nextFieldId'] ) ? (int) $this->data['nextFieldId'] : null,
				'pagination'                   => function (): ?array {
					if ( ! isset( $this->data['pagination'] ) ) {
						return null;
					}

					$pagination = $this->data['pagination'];

					if ( isset( $pagination['display_progressbar_on_confirmation'] ) ) {
						$pagination['displayProgressbarOnConfirmation'] = $pagination['display_progressbar_on_confirmation'];
						unset( $pagination['display_progressbar_on_confirmation'] );
					}

					if ( isset( $pagination['progressbar_completion_text'] ) ) {
						$pagination['progressbarCompletionText'] = $pagination['progressbar_completion_text'];
						unset( $pagination['progressbar_completion_text'] );
					}

					// Relocate logically.
					$pagination['lastPageButton'] = ! empty( $this->data['lastPageButton'] ) ? $this->data['lastPageButton'] : null;

					return $pagination;
				},
				'personalData'                 => function (): ?array {
					$personal_data = ! empty( $this->data['personalData'] ) ? $this->data['personalData'] : null;

					if ( ! is_array( $personal_data ) ) {
						return $personal_data;
					}

					$personal_data = $this->data['personalData'];

					if ( isset( $personal_data['preventIP'] ) ) {
						$personal_data['shouldSaveIP'] = empty( $personal_data['preventIP'] );
						unset( $personal_data['preventIP'] );
					}

					if ( isset( $personal_data['retention']['policy'] ) ) {
						$personal_data['retentionPolicy'] = $personal_data['retention']['policy'];
					}

					if ( isset( $personal_data['retention']['retain_entries_days'] ) ) {
						$personal_data['daysToRetain'] = 'retain' !== $personal_data['retentionPolicy'] ? $personal_data['retention']['retain_entries_days'] : null;
					}

					unset( $personal_data['retention'] );

					if ( isset( $personal_data['exportingAndErasing'] ) ) {
						$personal_data['dataPolicies']['canExportAndErase'] = ! empty( $personal_data['exportingAndErasing']['enabled'] );

						// Entries can also be identified by the user that created them, which isn't a form field.
						$identification_field = $personal_data['exportingAndErasing']['identificationField'] ?? null;

						$personal_data['dataPolicies']['identificationField']           = $identification_field;
						$personal_data['dataPolicies']['identificationFieldDatabaseId'] = is_numeric( $identification_field ) ? (int) $identification_field : null;

						foreach ( $personal_data['exportingAndErasing']['columns'] ?? [] as $field => $settings ) {
							$personal_data['dataPolicies']['entryData'][] = [
								'key'          => $field,
								'shouldExport' => ! empty( $settings['export'] ),
								'shouldErase'  => ! empty( $settings['erase'] ),
							];
						}

						unset( $personal_data['exportingAndErasing'] );
					}

					return $personal_data;
				},
				'postCreation'                 => function (): array {
					return [
						'authorDatabaseId'             => isset( $this->data['postAuthor'] ) ? (int) $this->data['postAuthor'] : null,
						'authorId'                     => isset( $this->data['postAuthor'] ) ? Relay::toGlobalId( 'user', $this->data['postAuthor'] ) : null,
						'categoryDatabaseId'           => isset( $this->data['postCategory'] ) ? (int) $this->data['postCategory'] : null,
						'contentTemplate'              => ! empty( $this->data['postContentTemplate'] ) ? $this->data['postContentTemplate'] : null,
						'format'                       => $this->data['postFormat'] ?? '0',
						'hasContentTemplate'           => ! empty( $this->data['postContentTemplateEnabled'] ),
						'hasTitleTemplate'             => ! empty( $this->data['postTitleTemplateEnabled'] ),
						'status'                       => ! empty( $this->data['postStatus'] ) ? $this->data['postStatus'] : null,
						'titleTemplate'                => ! empty( $this->data['postTitleTemplate'] ) ? $this->data['postTitleTemplate'] : null,
						'shouldUseCurrentUserAsAuthor' => ! empty( $this->data['useCurrentUserAsAuthor'] ),
					];
				},
				'requiredIndicator'            => fn (): ?string => $this->data['requiredIndicator'] ?? null,
				'saveAndContinue'              => fn (): ?array => ! empty( $this->data['save'] ) ? $this->data['save'] : null,
				'spamDetection'                => fn (): array => [
					// Defaults match the Gravity Forms honeypot handler.
					'hasHoneypot'               => ! empty( $this->data['enableHoneypot'] ),
					'hasSpamConfirmation'       => ! empty( $this->data['enableSpamConfirmation'] ),
					'hasSubmitSpeedCheck'       => ! empty( $this->data['enableSubmitSpeedCheck'] ),
					'honeypotFieldId'           => GFUtils::get_honeypot_handler( $this->data )?->get_honeypot_field_id( $this->data ),
					'honeypotAction'            => ! empty( $this->data['honeypotAction'] ) ? $this->data['honeypotAction'] : 'spam',
					'submitSpeedCheckMode'      => ! empty( $this->data['submitSpeedCheckMode'] ) ? $this->data['submitSpeedCheckMode'] : 'normal',
					'submitSpeedCheckThreshold' => isset( $this->data['submitSpeedCheckThreshold'] ) && is_numeric( $this->data['submitSpeedCheckThreshold'] ) ? absint( $this->data['submitSpeedCheckThreshold'] ) : 2000,
					'urlDetectionAction'        => ! empty( $this->data['detectURLsAction'] ) ? $this->data['detectURLsAction'] : 'spam',
				],
				'scheduling'                   => function (): array {
					$start_date = $this->get_schedule_date( 'scheduleStart' );
					$end_date   = $this->get_schedule_date( 'scheduleEnd' );

					return [
						'closedMessage'  => ! empty( $this->data['scheduleMessage'] ) ? $this->data['scheduleMessage'] : null,
						'hasSchedule'    => ! empty( $this->data['scheduleForm'] ),
						'pendingMessage' => ! empty( $this->data['schedulePendingMessage'] ) ? $this->data['schedulePendingMessage'] : null,
						'endDetails'     => [
							'date'    => $end_date,
							'dateGmt' => null !== $end_date ? get_gmt_from_date( $end_date ) : null,
							'amPm'    => ! empty( $this->data['scheduleEndAmpm'] ) ? $this->data['scheduleEndAmpm'] : null,
							'hour'    => isset( $this->data['scheduleEndHour'] ) ? (int) $this->data['scheduleEndHour'] : null,
							'minute'  => isset( $this->data['scheduleEndMinute'] ) ? (int) $this->data['scheduleEndMinute'] : null,
						],
						'startDetails'   => [
							'date'    => $start_date,
							'dateGmt' => null !== $start_date ? get_gmt_from_date( $start_date ) : null,
							'amPm'    => ! empty( $this->data['scheduleStartAmpm'] ) ? $this->data['scheduleStartAmpm'] : null,
							'hour'    => isset( $this->data['scheduleStartHour'] ) ? (int) $this->data['scheduleStartHour'] : null,
							'minute'  => isset( $this->data['scheduleStartMinute'] ) ? (int) $this->data['scheduleStartMinute'] : null,
						],
					];
				},
				'subLabelPlacement'            => fn (): ?string => ! empty( $this->data['subLabelPlacement'] ) ? $this->data['subLabelPlacement'] : null,
				'submitButton'                 => function (): ?array {
					$button = isset( $this->data['button'] ) ? $this->data['button'] : null;
					// Coax types.
					$button['layoutGridColumnSpan'] = ! empty( $button['layoutGridColumnSpan'] ) ? (int) $button['layoutGridColumnSpan'] : null;
					$button['imageUrl']             = ! empty( $button['imageUrl'] ) ? $button['imageUrl'] : null;
					$button['text']                 = ! empty( $button['text'] ) ? $button['text'] : null;
					return $button;
				},
				'title'                        => fn (): ?string => ! empty( $this->data['title'] ) ? $this->data['title'] : null,
				'hasValidationSummary'         => fn (): bool => ! empty( $this->data['validationSummary'] ),
				'validationPlacement'          => fn (): string => ! empty( $this->data['validationPlacement'] ) ? $this->data['validationPlacement'] : 'below',
				'version'                      => fn (): ?string => ! empty( $this->data['version'] ) ? $this->data['version'] : null,
			];
		}
	}

	/**
	 * Gets the scheduled date and time, in the site's timezone.
	 *
	 * Mirrors {@see GFFormDisplay::validate_form_schedule()}.
	 *
	 * @param string $key The key of the setting, `scheduleStart` or `scheduleEnd`.
	 */
	private function get_schedule_date( string $key ): ?string {
		if ( empty( $this->data[ $key ] ) ) {
			return null;
		}

		// Follows GFFormDisplay::validate_form_schedule() logic for parsing scheduled dates.
		$timestamp = strtotime(
			sprintf(
				'%s %02d:%02d %s +0000',
				$this->data[ $key ],
				$this->data[ $key . 'Hour' ] ?? 0,
				$this->data[ $key . 'Minute' ] ?? 0,
				$this->data[ $key . 'Ampm' ] ?? ''
			)
		);

		return false !== $timestamp ? gmdate( 'Y-m-d H:i:s', $timestamp ) : null;
	}
}
