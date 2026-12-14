<?php
/**
 * GraphQL Interface for a FormField with the `credit_card_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\FormCreditCardTypeEnum;

/**
 * Class - FieldWithCreditCard
 */
final class FieldWithCreditCard extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'credit_card_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithCreditCardSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'supportedCreditCards' => [
				'type'        => [ 'list_of' => FormCreditCardTypeEnum::get_type_name() ],
				'description' => static fn () => __( 'The credit card type.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->creditCards ) ? $source->creditCards : null,
			],
		];
	}
}
