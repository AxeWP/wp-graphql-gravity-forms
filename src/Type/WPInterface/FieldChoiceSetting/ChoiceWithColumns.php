<?php
/**
 * GraphQL Interface for a FormField with the `columns_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldChoiceSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting;

use WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting\AbstractFieldChoiceSetting;

/**
 * Class - ChoiceWithColumns
 */
final class ChoiceWithColumns extends AbstractFieldChoiceSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'columns_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldChoiceWithColumnsSetting';
	}

	/**
	 * {@inheritDoc}
	 *
	 * The fields are inherited from the `GfFieldChoice` interface, so there's nothing to add here.
	 */
	public function get_fields(): array {
		return [];
	}
}
