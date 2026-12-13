<?php
/**
 * Connection - RootQueryForms
 * Registers all connections TO Gravity Forms Form.
 *
 * @package WPGraphQL\GF\Connection
 * @since 0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Connection;

use GraphQL\Type\Definition\ResolveInfo;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Type\Enum\FormStatusEnum;
use WPGraphQL\GF\Type\Input\FormsConnectionOrderbyInput;
use WPGraphQL\GF\Type\WPObject\Form\Form;
use WPGraphQL\GF\Utils\Compat;

/**
 * Class - FormsConnection
 */
class FormsConnection extends AbstractConnection {
	/**
	 * GraphQL field name in node tree.
	 *
	 * @var string
	 */
	public static $from_field_name = 'gfForms';

	/**
	 * {@inheritDoc}
	 */
	public static function register(): void {
		// RootQuery to Form.
		register_graphql_connection(
			Compat::resolve_graphql_config(
				[
					'fromType'       => 'RootQuery',
					'toType'         => Form::get_type_name(),
					'fromFieldName'  => 'gfForms',
					'connectionArgs' => self::get_connection_args(),
					'resolve'        => static function ( $root, array $args, AppContext $context, ResolveInfo $info ) {
						return Factory::resolve_forms_connection( $root, $args, $context, $info );
					},
				]
			)
		);
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_connection_args(): array {
		return [
			'formIds' => [
				'type'        => [ 'list_of' => 'ID' ],
				'description' => static fn () => __( 'Array of form database IDs to return. Exclude this argument to query all forms.', 'wp-graphql-gravity-forms' ),
			],
			// @todo make filtering more intuitive.
			'status'  => [
				'type'        => FormStatusEnum::get_type_name(),
				'description' => static fn () => __( 'Status of the forms to get.', 'wp-graphql-gravity-forms' ),
			],
			'orderby' => [
				'type'        => FormsConnectionOrderbyInput::get_type_name(),
				'description' => static fn () => __( 'How to sort the entries.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
