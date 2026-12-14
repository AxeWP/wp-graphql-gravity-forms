<?php
/**
 * GraphQL Interface for a FormField with the `previous_button` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\WPObject\Button\FormButton;

/**
 * Class - FieldWithPreviousButton
 */
final class FieldWithPreviousButton extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'previous_button';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithPreviousButton';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'previousButton' => [
				'type'        => FormButton::get_type_name(),
				'description' => static fn () => __( 'An array containing the the individual properties for the "Previous" button.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
