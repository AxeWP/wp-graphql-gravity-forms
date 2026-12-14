<?php
/**
 * GraphQL Object Type - Logging Settings
 *
 * @package WPGraphQL\GF\Type
 * @since   0.10.2
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Settings;

use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - Logger
 */
final class Logger extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfLogger';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms Logging Settings.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'isEnabled' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the logger is enabled.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['enable'] ),
			],
			'name'      => [
				'type'        => 'String',
				'description' => static fn () => __( 'The name of the Gravity Forms logger.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
