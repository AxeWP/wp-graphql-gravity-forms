<?php
/**
 * Abstract Class for FormField InputSetting Interfaces
 *
 * @package WPGraphQL\GF\Type\Interface\FieldInputSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldInputSetting;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\InterfaceType;

/**
 * Class - AbstractFieldInputSetting
 */
abstract class AbstractFieldInputSetting extends InterfaceType {
	/**
	 * The name of GF Field InputSetting
	 *
	 * @var string
	 */
	public static string $field_setting;

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return sprintf(
			// translators: The Gravity Forms field Setting.
			__( 'An Input for a form field with the `%s` setting.', 'wp-graphql-gravity-forms' ),
			static::$field_setting
		);
	}
}
