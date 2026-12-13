<?php
/**
 * Abstract GraphQL Type.
 *
 * @package WPGraphQL\GF\Type
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type;

use WPGraphQL\GF\Interfaces\Hookable;
use WPGraphQL\GF\Interfaces\Registrable;

/**
 * Class - AbstractType
 */
abstract class AbstractType implements Hookable, Registrable {
	/**
	 * Type registered in WPGraphQL.
	 *
	 * @deprecated 0.13.5 Use `get_type_name()` instead. Will be removed in the next breaking release.
	 *
	 * @var string
	 */
	public static string $type;

	/**
	 * Whether the type should be loaded eagerly by WPGraphQL. Defaults to false.
	 *
	 * Eager load should only be necessary for types that are not referenced directly (e.g. in Unions, Interfaces ).
	 *
	 * @var bool
	 */
	public static bool $should_load_eagerly = false;

	/**
	 * {@inheritDoc}
	 */
	public static function register_hooks(): void {
		add_action( 'graphql_register_types', [ static::class, 'register' ] );
	}

	/**
	 * Gets the name of the type registered in WPGraphQL.
	 *
	 * @since 0.13.5
	 */
	public static function get_type_name(): string {
		// @phpstan-ignore staticProperty.deprecated (The replacement reads the property until it is removed.)
		return static::$type;
	}

	/**
	 * Gets the WPGraphQL config array used to register the type.
	 *
	 * @return array<string,mixed>
	 */
	abstract public static function get_type_config(): array;
}
