<?php
/**
 * GraphQL Interface for a FormField with the `chained_selects_hide_inactive_setting` setting.
 *
 * @package  WPGraphQL\GF\Extensions\GFChainedSelects\Type\WPInterface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFChainedSelects\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\WPInterface\FieldSetting\AbstractFieldSetting;

/**
 * Class - FieldWithChainedSelectsHideInactive
 */
final class FieldWithChainedSelectsHideInactive extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'chained_selects_hide_inactive_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithChainedSelectsHideInactiveSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'shouldHideInactiveChoices' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether inactive dropdowns should be hidden.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source->chainedSelectsHideInactive ),
			],
		];
	}
}
