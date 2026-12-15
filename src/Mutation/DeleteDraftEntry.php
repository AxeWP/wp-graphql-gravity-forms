<?php
/**
 * Mutation - deleteGfDraftEntry
 *
 * Registers mutation to delete a Gravity Forms draft entry.
 *
 * @package WPGraphQL\GF\Mutation
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Mutation;

use GFCommon;
use GFFormsModel;
use GraphQL\Error\UserError;
use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Model\DraftEntry as ModelDraftEntry;
use WPGraphQL\GF\Type\Enum\DraftEntryIdTypeEnum;
use WPGraphQL\GF\Type\WPObject\Entry\DraftEntry;
use WPGraphQL\GF\Utils\GFUtils;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\MutationType;

/**
 * Class - DeleteDraftEntry
 */
final class DeleteDraftEntry extends MutationType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'deleteGfDraftEntry';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Deletes a Gravity Forms draft entry.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_input_fields(): array {
		return [
			'id'     => [
				'type'        => [ 'non_null' => 'ID' ],
				'description' => static fn () => __( 'Either the global ID of the draft entry, or its resume token.', 'wp-graphql-gravity-forms' ),
			],
			'idType' => [
				'type'        => DraftEntryIdTypeEnum::get_type_name(),
				'description' => static fn () => __( 'The ID type for the draft entry. Defaults to `ID` .', 'wp-graphql-gravity-forms' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_output_fields(): array {
		return [
			'deletedId'  => [
				'type'        => 'ID',
				'description' => static fn () => __( 'The global ID of the draft entry that was deleted.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $payload ) {
					$deleted = (object) $payload['deletedEntry'];
					return ! empty( $deleted->id ) ? $deleted->id : null;
				},
			],
			'draftEntry' => [
				'type'        => DraftEntry::get_type_name(),
				'description' => static fn () => __( 'The draft entry object before it was deleted.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $payload ) => $payload['deletedEntry'] ?? null,
			],
		];
	}

	/**
	 * {@inheritDoc}
	 *
	 * @throws \GraphQL\Error\UserError If the user can't delete entries, or the draft entry can't be deleted.
	 */
	protected function mutate_and_get_payload( array $input, AppContext $context, ResolveInfo $info ): array {
		if ( ! GFCommon::current_user_can_any( 'gravityforms_delete_entries' ) ) {
			throw new UserError( esc_html__( 'Sorry, you are not allowed to delete entries.', 'wp-graphql-gravity-forms' ) );
		}

		$id_type      = isset( $input['idType'] ) ? $input['idType'] : 'global_id';
		$resume_token = Utils::get_resume_token_from_id( $input['id'], $id_type );

		$entry_before_delete = GFUtils::get_draft_entry( $resume_token );

		$result = GFFormsModel::delete_draft_submission( $resume_token );

		if ( ! $result ) {
			throw new UserError( esc_html__( 'An error occurred while trying to delete the draft entry.', 'wp-graphql-gravity-forms' ) );
		}

		/** This action is documented in src/Mutation/SubmitDraftEntry.php */
		do_action( 'graphql_gf_after_delete_draft_entry', $resume_token );

		return [
			'deletedEntry' => new ModelDraftEntry( $entry_before_delete, $resume_token ),
		];
	}
}
