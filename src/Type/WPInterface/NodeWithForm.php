<?php
/**
 * Interface - Node with Gravity Forms form
 *
 * @package WPGraphQL\GF\Type\Interface
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface;

use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Type\WPObject\Form\Form;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;

/**
 * Class - NodeWithForm
 */
final class NodeWithForm extends InterfaceType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'NodeWithForm';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'A node that can have a Gravity Forms form assigned to it.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'formDatabaseId' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The database identifier of the form of the node.', 'wp-graphql-gravity-forms' ),
			],
			'formId'         => [
				'type'        => 'ID',
				'description' => static fn () => __( 'The globally unique identifier of the form of the node.', 'wp-graphql-gravity-forms' ),
			],
			'form'           => [
				'type'        => Form::get_type_name(),
				'description' => static fn () => __( 'The form object of the node.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					if ( empty( $source->formDatabaseId ) ) {
						return null;
					}
					return Factory::resolve_form( $source->formDatabaseId, $context );
				},
			],
		];
	}
}
