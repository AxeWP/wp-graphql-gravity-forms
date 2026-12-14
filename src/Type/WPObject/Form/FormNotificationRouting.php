<?php
/**
 * GraphQL Object Type - Gravity Forms form notification routing
 *
 * @see https://docs.gravityforms.com/notifications-object/#routing-rule-properties
 *
 * @package WPGraphQL\GF\Type\WPObject\Form
 * @since   0.0.1
 * @since   0.3.1 `fieldId` changed to type `Int`.
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Form;

use WPGraphQL\GF\Type\Enum\FormRuleOperatorEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormNotificationRouting
 */
final class FormNotificationRouting extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormNotificationRouting';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Properties for all the email notifications which exist for a form.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'fieldId'  => [
				'type'        => 'Int',
				'description' => static fn () => __( 'Target field ID. The field that will have it’s value compared with the value property to determine if this rule is a match.', 'wp-graphql-gravity-forms' ),
			],
			'operator' => [
				'type'        => FormRuleOperatorEnum::get_type_name(),
				'description' => static fn () => __( 'Operator to be used when evaluating this rule.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => FormRuleOperatorEnum::normalize( $source['operator'] ?? null ),
			],
			'value'    => [
				'type'        => 'String',
				'description' => static fn () => __( 'The value to compare with the field specified by fieldId.', 'wp-graphql-gravity-forms' ),
			],
			'email'    => [
				'type'        => 'String',
				'description' => static fn () => __( 'The email or merge tag to be used as the email To address if this rule is a match.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
