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
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\Contracts\Interfaces\Registrable;

/**
 * Class - CoreSchemaFilters
 *
 * @internal
 */
final class CoreSchemaFilters implements Registrable {
	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		// Resolve node types to models.
		add_filter( 'graphql_resolve_node_type', [ Factory::class, 'resolve_node_type' ], 10, 2 );

		// Change max query amount for form fields.
		add_filter( 'graphql_connection_max_query_amount', [ Factory::class, 'set_max_query_amount' ], 11, 5 );

		// Register data loaders classes.
		add_filter( 'graphql_data_loader_classes', [ Factory::class, 'register_loader_classes' ], 10 );

		// Allow file uploads, which are sent as `multipart/form-data`.
		add_filter( 'graphql_is_valid_http_content_type', [ $this, 'allow_multipart_requests' ], 10, 2 );
	}

	/**
	 * Allows `multipart/form-data` requests when WPGraphQL Upload is active.
	 *
	 * @internal called by `graphql_is_valid_http_content_type`
	 *
	 * @param bool   $is_valid     Whether the content type is valid.
	 * @param string $content_type The content type of the request.
	 */
	public function allow_multipart_requests( $is_valid, $content_type ): bool {
		if ( $is_valid || ! Utils::is_graphql_upload_enabled() ) {
			return (bool) $is_valid;
		}

		return 0 === stripos( (string) $content_type, 'multipart/form-data' );
	}
}
