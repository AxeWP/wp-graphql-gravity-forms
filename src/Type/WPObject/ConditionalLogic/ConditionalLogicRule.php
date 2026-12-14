<?php
/**
 * GraphQL Object Type - Conditional Logic rule property
 *
 * @see https://docs.gravityforms.com/conditional-logic/#rule-properties
 *
 * @package WPGraphQL\GF\Type\WPObject\ConditionalLogic
 * @since   0.0.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\ConditionalLogic;

use WPGraphQL\GF\Type\Enum\FormRuleOperatorEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - ConditionalLogicRule
 */
final class ConditionalLogicRule extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'ConditionalLogicRule';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms conditional logic rule.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'fieldId'      => [
				'type'        => 'Float',
				'description' => static fn () => __( 'Target field Id. Field that will have it’s value compared with the value property to determine if this rule is a match. Null if the rule targets entry meta.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => isset( $source['fieldId'] ) && is_numeric( $source['fieldId'] ) ? (float) $source['fieldId'] : null,
			],
			'entryMetaKey' => [
				'type'        => 'String',
				'description' => static fn () => __( 'Target entry meta key. Entry meta that will have its value compared with the value property to determine if this rule is a match. Null if the rule targets a field.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['fieldId'] ) && ! is_numeric( $source['fieldId'] ) ? (string) $source['fieldId'] : null,
			],
			'operator'     => [
				'type'        => FormRuleOperatorEnum::get_type_name(),
				'description' => static fn () => __( 'Operator to be used when evaluating this rule.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => FormRuleOperatorEnum::normalize( $source['operator'] ?? null ),
			],
			'value'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'The value to compare with the field or entry meta specified by fieldId or entryMetaKey.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
