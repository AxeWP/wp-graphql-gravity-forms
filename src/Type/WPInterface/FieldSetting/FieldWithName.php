<?php
/**
 * GraphQL Interface for a FormField with the `name_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\WPInterface\FieldWithInputs;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Interfaces\TypeWithInterfaces;

/**
 * Class - FieldWithName
 */
final class FieldWithName extends AbstractFieldSetting implements TypeWithInterfaces {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'name_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithNameSetting';
	}

	/**
	 * {@inheritDoc}
	 *
	 * The fields are inherited from the `GfFieldWithInputs` interface, so there's nothing to add here.
	 */
	public function get_fields(): array {
		return [];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_interfaces(): array {
		return [
			FieldWithInputs::get_type_name(),
		];
	}
}
