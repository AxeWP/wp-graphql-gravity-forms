<?php
/**
 * GraphQL Interface for a FormField with the `duplicate_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithDuplicates
 */
final class FieldWithDuplicates extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'duplicate_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithDuplicatesSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'shouldAllowDuplicates' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Determines if the field allows duplicate submissions.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => empty( $source->noDuplicates ),
			],
		];
	}
}
