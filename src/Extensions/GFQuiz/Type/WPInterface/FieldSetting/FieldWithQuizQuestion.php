<?php
/**
 * GraphQL Interface for a FormField with the `gquiz-setting-question` setting.
 *
 * It's an alias of FieldWithLabel, to make it easier for the targeted addition of GraphQL fields.
 *
 * @package  WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithLabel;

/**
 * Class - FieldWithQuizQuestion
 */
final class FieldWithQuizQuestion extends FieldWithLabel {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'gquiz-setting-question';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithQuizQuestionSetting';
	}
}
