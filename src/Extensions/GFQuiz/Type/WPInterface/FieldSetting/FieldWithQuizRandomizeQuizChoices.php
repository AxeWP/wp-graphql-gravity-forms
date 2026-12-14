<?php
/**
 * GraphQL Interface for a FormField with the `gquiz-setting-randomize-quiz-choices` setting.
 *
 * @package  WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\WPInterface\FieldSetting\AbstractFieldSetting;

/**
 * Class - FieldWithQuizRandomizeQuizChoices
 */
final class FieldWithQuizRandomizeQuizChoices extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'gquiz-setting-randomize-quiz-choices';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithQuizRandomizeQuizChoicesSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'shouldRandomizeQuizChoices' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether to randomize the order in which the answers are displayed to the user.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): bool => ! empty( $source->gquizEnableRandomizeQuizChoices ),
			],
		];
	}
}
