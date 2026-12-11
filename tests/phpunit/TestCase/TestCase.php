<?php
/**
 * Provide a base class for all unit tests by extending WPGraphQLUnitTestCase.
 *
 * @package Tests\WPGraphQL\GF
 */

declare( strict_types = 1 );

namespace Tests\WPGraphQL\GF\TestCase;

use ReflectionClass;
use Tests\WPGraphQL\TestCase\WPGraphQLUnitTestCase;

/**
 * Class - TestCase
 */
abstract class TestCase extends WPGraphQLUnitTestCase {
	/**
	 * {@inheritDoc}
	 */
	public function set_up(): void {
		$this->ignore_third_party_deprecations();

		parent::set_up();
	}

	/**
	 * {@inheritDoc}
	 */
	public function tear_down(): void {
		parent::tear_down();

		restore_error_handler();
	}

	/**
	 * Stops PHP deprecations in WordPress, other plugins and Composer packages from failing our tests.
	 *
	 * PHPUnit 9 converts every deprecation to an exception, which also interrupts the file being loaded.
	 *
	 * @todo Replace with `ignoreIndirectDeprecations` in phpunit.xml.dist when PHPUnit 9 is no longer supported.
	 */
	private function ignore_third_party_deprecations(): void {
		$phpunit_handler = null;
		$phpunit_handler = set_error_handler( // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- Wraps the PHPUnit handler.
			static function ( int $type, string $message, string $file = '', int $line = 0 ) use ( &$phpunit_handler ): bool {
				$is_deprecation = in_array( $type, [ E_DEPRECATED, E_USER_DEPRECATED ], true );

				if ( $is_deprecation && ! self::is_plugin_file( $file ) ) {
					return true;
				}

				return null !== $phpunit_handler && (bool) $phpunit_handler( $type, $message, $file, $line );
			}
		);
	}

	/**
	 * Whether the file is part of this plugin or its tests.
	 *
	 * @param string $file The absolute path to the file.
	 */
	private static function is_plugin_file( string $file ): bool {
		$path = str_replace( TESTS_REPO_ROOT_DIR . '/', '', $file );

		return 1 === preg_match( '#^(src/|tests/phpunit/|[^/]+\.php$)#', $path );
	}

	/**
	 * {@inheritDoc}
	 *
	 * Prevents wp-phpunit failures with PHPUnit 11.5.
	 *
	 * @return array<string, array<string, list<string>>>
	 */
	public function getAnnotations(): array {
		// `TestCase::name()` replaced `getName()` in PHPUnit 10.
		$method_name       = method_exists( $this, 'name' ) ? $this->name() : $this->getName( false );
		$class_reflection  = new ReflectionClass( static::class );
		$method_reflection = $class_reflection->hasMethod( $method_name )
			? $class_reflection->getMethod( $method_name )
			: null;

		return [
			'class'  => self::parse_docblock_annotations( $class_reflection->getDocComment() ?: '' ),
			'method' => self::parse_docblock_annotations( $method_reflection?->getDocComment() ?: '' ),
		];
	}

	/**
	 * Parse selected docblock tags used in WP unit testing expectations.
	 *
	 * @param string $docblock Source docblock.
	 *
	 * @return array<string, list<string>>
	 */
	private static function parse_docblock_annotations( string $docblock ): array {
		if ( '' === trim( $docblock ) ) {
			return [];
		}

		$annotations = [];
		$tags        = [
			'ticket',
			'group',
			'expectedDeprecated',
			'expectedIncorrectUsage',
		];

		foreach ( $tags as $tag ) {
			$matches = [];
			preg_match_all(
				'/^[ \\t\\*]*@' . preg_quote( $tag, '/' ) . '\\s+([^\\r\\n\\*]+)/mi',
				$docblock,
				$matches
			);

			if ( ! empty( $matches[1] ) ) {
				$annotations[ $tag ] = array_values(
					array_filter(
						array_map( 'trim', $matches[1] ),
						static fn ( string $value ): bool => '' !== $value
					)
				);
			}
		}

		return $annotations;
	}
}
