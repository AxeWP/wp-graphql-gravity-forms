<?php
/**
 * Abstract Class for FormField ChoiceSetting Interfaces
 *
 * @package WPGraphQL\GF\Type\Interface\FieldChoiceSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting;

use WPGraphQL\GF\Type\WPInterface\FieldChoice;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

/**
 * Class - AbstractFieldChoiceSetting
 */
abstract class AbstractFieldChoiceSetting extends InterfaceType implements TypeWithInterfaces {
	/**
	 * The name of GF Field ChoiceSetting
	 *
	 * @var string
	 */
	public static string $field_setting;

	/**
	 * {@inheritDoc}
	 */
	protected function should_load_eagerly(): bool {
		return true;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return sprintf(
			// translators: The Gravity Forms field Setting.
			__( 'A Choice for a form field with the `%s` setting.', 'wp-graphql-gravity-forms' ),
			static::$field_setting
		);
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [
			FieldChoice::get_type_name(),
		];
	}
}
