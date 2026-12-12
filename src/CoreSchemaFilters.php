<?php
/**
 * Adds filters that modify core schema.
 *
 * @package WPGraphQL\GF
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF;

use WPGraphQL\GF\Data\Factory;
use WPGraphQL\GF\Interfaces\Hookable;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - CoreSchemaFilters
 */
class CoreSchemaFilters implements Hookable {
	/**
	 * {@inheritDoc}
	 */
	public static function register_hooks(): void {
		// Resolve node types to models.
		add_filter( 'graphql_resolve_node_type', [ Factory::class, 'resolve_node_type' ], 10, 2 );

		// Change max query amount for form fields.
		add_filter( 'graphql_connection_max_query_amount', [ Factory::class, 'set_max_query_amount' ], 11, 5 );

		if ( defined( 'WPGRAPHQL_VERSION' ) && version_compare( WPGRAPHQL_VERSION, '2.3.2', '>=' ) ) {
			// Register data loaders classes.
			add_filter( 'graphql_data_loader_classes', [ Factory::class, 'register_loader_classes' ], 10 );
		} else {
			// @todo remove once WPGraphQL 2.3.2+ is required.
			add_filter(
				'graphql_data_loaders',
				static function ( $loaders, $context ) {
					// We just get the class names.
					$loader_classes = Factory::register_loader_classes( [] );
					foreach ( $loader_classes as $name => $class ) {
						$loaders[ $name ] = new $class( $context );
					}
					return $loaders;
				},
				10,
				2
			);
		}

		/**
		 * Allow file uploads, which are sent as `multipart/form-data`.
		 *
		 * @todo remove the version check once WPGraphQL 2.5.4+ is required.
		 */
		if ( defined( 'WPGRAPHQL_VERSION' ) && version_compare( WPGRAPHQL_VERSION, '2.5.4', '>=' ) ) {
			add_filter( 'graphql_is_valid_http_content_type', [ self::class, 'allow_multipart_requests' ], 10, 2 );
		}
	}

	/**
	 * Allows `multipart/form-data` requests when WPGraphQL Upload is active.
	 *
	 * @param bool   $is_valid     Whether the content type is valid.
	 * @param string $content_type The content type of the request.
	 */
	public static function allow_multipart_requests( $is_valid, $content_type ): bool {
		if ( $is_valid || ! Utils::is_graphql_upload_enabled() ) {
			return (bool) $is_valid;
		}

		return 0 === stripos( (string) $content_type, 'multipart/form-data' );
	}
}
