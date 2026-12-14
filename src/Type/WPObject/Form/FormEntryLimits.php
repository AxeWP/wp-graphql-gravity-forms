<?php
/**
 * GraphQL Object Type - Gravity Forms Entry Limits data.
 *
 * @package WPGraphQL\GF\Type\WPObject\Form
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Form;

use WPGraphQL\GF\Type\Enum\FormLimitEntriesPeriodEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormEntryLimits
 */
final class FormEntryLimits extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormEntryLimits';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms form entry limititation details.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'hasLimit'            => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the form has a limit on the number of submissions.', 'wp-graphql-gravity-forms' ),
			],
			'limitationPeriod'    => [
				'type'        => FormLimitEntriesPeriodEnum::get_type_name(),
				'description' => static fn () => __( 'The time period during which submissions are allowed.', 'wp-graphql-gravity-forms' ),
			],
			'limitReachedMessage' => [
				'type'        => 'String',
				'description' => static fn () => __( 'Message that will be displayed when the maximum number of submissions have been reached.', 'wp-graphql-gravity-forms' ),
			],
			'maxEntries'          => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The number of submissions allowed.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
