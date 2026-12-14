<?php
/**
 * GraphQL Object Type - ConditionalLogic
 *
 * @see https://docs.gravityforms.com/conditional-logic/
 *
 * @package WPGraphQL\GF\Type\WPObject\ConditionalLogic
 * @since   0.0.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\ConditionalLogic;

use WPGraphQL\GF\Type\Enum\ConditionalLogicActionTypeEnum;
use WPGraphQL\GF\Type\Enum\ConditionalLogicLogicTypeEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - ConditionalLogic
 */
final class ConditionalLogic extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ConditionalLogic';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms conditional logic.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'actionType' => [
				'type'        => ConditionalLogicActionTypeEnum::get_type_name(),
				'description' => static fn () => __( 'The type of action the conditional logic will perform.', 'wp-graphql-gravity-forms' ),
			],
			'logicType'  => [
				'type'        => ConditionalLogicLogicTypeEnum::get_type_name(),
				'description' => static fn () => __( 'Determines how to the rules should be evaluated.', 'wp-graphql-gravity-forms' ),
			],
			'rules'      => [
				'type'        => [ 'list_of' => ConditionalLogicRule::get_type_name() ],
				'description' => static fn () => __( 'Conditional logic rules.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
