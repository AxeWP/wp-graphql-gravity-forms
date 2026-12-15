<?php
/**
 * GraphQL Interface for a FormField with the `no_urls_setting` setting.
 *
 * @package WPGraphQL\GF\Type\WPInterface\FieldSetting
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

/**
 * Class - FieldWithNoUrls
 */
final class FieldWithNoUrls extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'no_urls_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithNoUrlsSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'shouldAllowUrls' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the field allows links and URLs. When disallowed, the form\'s `spamDetection.urlDetectionAction` applies.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => empty( $source->noURLs ),
			],
		];
	}
}
