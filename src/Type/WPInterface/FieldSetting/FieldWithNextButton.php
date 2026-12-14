<?php
/**
 * GraphQL Interface for a FormField with the `next_button_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\WPObject\Button\FormButton;

/**
 * Class - FieldWithNextButton
 */
final class FieldWithNextButton extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'next_button_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithNextButtonSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'nextButton' => [
				'type'        => FormButton::get_type_name(),
				'description' => static fn () => __( 'An array containing the the individual properties for the "Next" button.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
