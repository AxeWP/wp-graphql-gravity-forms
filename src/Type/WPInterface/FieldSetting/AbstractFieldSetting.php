<?php
/**
 * Abstract Class for FormField Setting Interfaces
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;

/**
 * Class - AbstractFieldSetting
 */
abstract class AbstractFieldSetting extends InterfaceType {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting;

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return sprintf(
			// translators: The Gravity Forms field setting.
			__( 'A form field with the `%s` setting.', 'wp-graphql-gravity-forms' ),
			static::$field_setting
		);
	}
}
