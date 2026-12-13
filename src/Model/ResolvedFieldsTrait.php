<?php
/**
 * Trait for models that return resolved field values without calling them.
 *
 * @package WPGraphQL\GF\Model
 * @since   0.13.5
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Model;

/**
 * Trait - ResolvedFieldsTrait
 *
 * @internal will be removed when WPGraphQL < 2.21.1 is no longer supported.
 */
trait ResolvedFieldsTrait {
	/**
	 * {@inheritDoc}
	 *
	 * WPGraphQL 2.3.3 - 2.21.0 treat resolved strings that match a PHP function name as unresolved callbacks, so we return resolved values ourselves.
	 *
	 * @todo Remove when WPGraphQL < 2.21.1 is no longer supported.
	 */
	public function __get( $key ) {
		if ( isset( $this->fields[ $key ] ) && ! $this->fields[ $key ] instanceof \Closure ) {
			return $this->fields[ $key ];
		}

		return parent::__get( $key );
	}
}
