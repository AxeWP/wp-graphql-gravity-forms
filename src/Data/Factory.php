<?php
/**
 * Factory Class
 *
 * This class serves as a factory for all GF resolvers.
 *
 * @package WPGraphQL\GF\Data
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data;

use GraphQL\Deferred;
use GraphQL\Error\UserError;
use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Connection\EntriesConnectionResolver;
use WPGraphQL\GF\Data\Connection\EntryNotesConnectionResolver;
use WPGraphQL\GF\Data\Connection\FormFieldsConnectionResolver;
use WPGraphQL\GF\Data\Connection\FormsConnectionResolver;
use WPGraphQL\GF\Data\Loader\DraftEntriesLoader;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Data\Loader\EntryNotesLoader;
use WPGraphQL\GF\Data\Loader\FormFieldsLoader;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Model;
use WPGraphQL\GF\Type\WPObject\Entry\DraftEntry;
use WPGraphQL\GF\Type\WPObject\Entry\EntryNote;
use WPGraphQL\GF\Type\WPObject\Entry\SubmittedEntry;
use WPGraphQL\GF\Type\WPObject\Form\Form;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - Factory
 */
final class Factory {
	/**
	 * Registers loaders to AppContext.
	 *
	 * @internal called by `graphql_data_loader_classes`
	 *
	 * @param array<string,class-string<\WPGraphQL\Data\Loader\AbstractDataLoader>> $loaders Data loaders.
	 *
	 * @return array<string,class-string<\WPGraphQL\Data\Loader\AbstractDataLoader>> Data loaders.
	 */
	public static function register_loader_classes( array $loaders ): array {
		$loaders[ DraftEntriesLoader::$name ] = DraftEntriesLoader::class;
		$loaders[ EntriesLoader::$name ]      = EntriesLoader::class;
		$loaders[ EntryNotesLoader::$name ]   = EntryNotesLoader::class;
		$loaders[ FormsLoader::$name ]        = FormsLoader::class;
		$loaders[ FormFieldsLoader::$name ]   = FormFieldsLoader::class;

		return $loaders;
	}

	/**
	 * Resolves the GraphQL type name for Gravity Forms nodes.
	 *
	 * @internal called by `graphql_resolve_node_type`
	 *
	 * @param mixed $type     Node type.
	 * @param mixed $node     Node object.
	 *
	 * @return mixed
	 */
	public static function resolve_node_type( $type, $node ) {
		switch ( true ) {
			case is_a( $node, Model\Form::class ):
				$type = Form::get_type_name();
				break;
			case is_a( $node, Model\SubmittedEntry::class ):
				$type = SubmittedEntry::get_type_name();
				break;
			case is_a( $node, Model\DraftEntry::class ):
				$type = DraftEntry::get_type_name();
				break;
			case is_a( $node, Model\EntryNote::class ):
				$type = EntryNote::get_type_name();
				break;
			case is_a( $node, Model\FormField::class ):
				$type = self::resolve_form_field_type_name( $node );
				break;
		}

		return $type;
	}

	/**
	 * Bump max query amount to account for forms with many fields.
	 *
	 * @internal called by `graphql_connection_max_query_amount`
	 *
	 * @param int                                  $max_query_amount Max query amount.
	 * @param mixed                                $source     source passed down from the resolve tree.
	 * @param array<string,mixed>                  $args       array of arguments input in the field as part of the GraphQL query.
	 * @param \WPGraphQL\AppContext                $context Object containing app context that gets passed down the resolve tree.
	 * @param \GraphQL\Type\Definition\ResolveInfo $info Info about fields passed down the resolve tree.
	 *
	 * @return int Max query amount, possibly bumped.
	 */
	public static function set_max_query_amount( int $max_query_amount, $source, array $args, AppContext $context, ResolveInfo $info ): int {
		if ( 'formFields' === $info->fieldName ) {
			return (int) max( $max_query_amount, 600 );
		}

		return $max_query_amount;
	}

	/**
	 * Resolves the form object for the form ID specified.
	 *
	 * @param int                   $id .
	 * @param \WPGraphQL\AppContext $context .
	 */
	public static function resolve_form( $id, AppContext $context ): ?Deferred {
		return $context->get_loader( FormsLoader::$name )->load_deferred( $id );
	}

	/**
	 * Wrapper for the FormsConnectionResolver::resolve method.
	 *
	 * @param mixed                                $source  The object the connection is coming from.
	 * @param array<string,mixed>                  $args    Array of args to be passed down to the resolve method.
	 * @param \WPGraphQL\AppContext                $context The AppContext object to be passed down.
	 * @param \GraphQL\Type\Definition\ResolveInfo $info The ResolveInfo object.
	 *
	 * @return \GraphQL\Deferred
	 */
	public static function resolve_forms_connection( $source, array $args, AppContext $context, ResolveInfo $info ) {
		$resolver = new FormsConnectionResolver( $source, $args, $context, $info );

		return $resolver->get_connection();
	}

	/**
	 * Wrapper for the FormFieldsConnectionResolver::resolve method.
	 *
	 * @param mixed                                                                  $source The form model.
	 * @param array<string,mixed>                                                    $args Array of args to be passed down to the resolve method.
	 * @param \WPGraphQL\AppContext                                                  $context The AppContext object to be passed down.
	 * @param \GraphQL\Type\Definition\ResolveInfo                                   $info The ResolveInfo object.
	 * @param \WPGraphQL\GF\Model\SubmittedEntry|\WPGraphQL\GF\Model\DraftEntry|null $entry The entry to resolve the field values from.
	 *
	 * @return \GraphQL\Deferred
	 */
	public static function resolve_form_fields_connection( $source, array $args, AppContext $context, ResolveInfo $info, $entry = null ) {
		$resolver = new FormFieldsConnectionResolver( $source, $args, $context, $info );
		$resolver->set_entry( $entry );

		return $resolver->get_connection();
	}

	/**
	 * Resolves the entry object for the entry ID specified.
	 *
	 * @param string                $id .
	 * @param \WPGraphQL\AppContext $context .
	 */
	public static function resolve_draft_entry( $id, AppContext $context ): ?Deferred {
		return $context->get_loader( DraftEntriesLoader::$name )->load_deferred( $id );
	}

	/**
	 * Resolves the entry object for the entry ID specified.
	 *
	 * @param int                   $id .
	 * @param \WPGraphQL\AppContext $context .
	 */
	public static function resolve_entry( $id, AppContext $context ): ?Deferred {
		return $context->get_loader( EntriesLoader::$name )->load_deferred( $id );
	}

	/**
	 * Wrapper for the EntriesConnectionResolver::resolve method.
	 *
	 * @param mixed                                $source  The object the connection is coming from.
	 * @param array<string,mixed>                  $args    Array of args to be passed down to the resolve method.
	 * @param \WPGraphQL\AppContext                $context The AppContext object to be passed down.
	 * @param \GraphQL\Type\Definition\ResolveInfo $info The ResolveInfo object.
	 *
	 * @return \GraphQL\Deferred
	 */
	public static function resolve_entries_connection( $source, array $args, AppContext $context, ResolveInfo $info ) {
		$resolver = new EntriesConnectionResolver( $source, $args, $context, $info );

		return $resolver->get_connection();
	}

	/**
	 * Resolves an entry note by its database ID.
	 *
	 * @param int                   $id      The note database ID.
	 * @param \WPGraphQL\AppContext $context The AppContext.
	 */
	public static function resolve_entry_note( $id, AppContext $context ): ?Deferred {
		return $context->get_loader( EntryNotesLoader::$name )->load_deferred( $id );
	}

	/**
	 * Wrapper for the EntryNotesConnectionResolver.
	 *
	 * @param mixed                                $source  The source.
	 * @param array<string,mixed>                  $args    The GraphQL args.
	 * @param \WPGraphQL\AppContext                $context The AppContext.
	 * @param \GraphQL\Type\Definition\ResolveInfo $info    The ResolveInfo.
	 *
	 * @return \GraphQL\Deferred
	 */
	public static function resolve_entry_notes_connection( $source, array $args, AppContext $context, ResolveInfo $info ) {
		$resolver = new EntryNotesConnectionResolver( $source, $args, $context, $info );

		return $resolver->get_connection();
	}

	/**
	 * Gets the GraphQL object type name of a form field.
	 *
	 * @param \WPGraphQL\GF\Model\FormField $field The form field model.
	 *
	 * @throws \GraphQL\Error\UserError If the field type isn't supported by the schema.
	 */
	public static function resolve_form_field_type_name( $field ): string {
		$possible_types    = Utils::get_registered_form_field_types();
		$possible_subtypes = Utils::get_possible_form_field_child_types( $field->type );

		$input_type = Utils::get_field_input_type( $field );

		if ( isset( $possible_subtypes[ $input_type ] ) ) {
			return $possible_subtypes[ $input_type ];
		}

		if ( isset( $possible_types[ $field->type ] ) ) {
			return $possible_types[ $field->type ];
		}

		throw new UserError(
			sprintf(
			/* translators: %s: GF field type */
				esc_html__( 'The "%s" Gravity Forms field type is not (yet) supported by the schema.', 'wp-graphql-gravity-forms' ),
				esc_html( $field->type )
			)
		);
	}
}
