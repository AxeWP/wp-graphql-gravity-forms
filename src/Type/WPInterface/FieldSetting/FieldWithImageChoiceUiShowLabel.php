<?php
/**
 * GraphQL Interface for a FormField with the `image_choice_ui_show_label_setting` setting.
 *
 * @package WPGraphQL\GF\Type\WPInterface\FieldSetting
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\GF\Type\Enum\ImageChoiceLabelVisibilityEnum;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - FieldWithImageChoiceUiShowLabel
 */
final class FieldWithImageChoiceUiShowLabel extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'image_choice_ui_show_label_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithImageChoiceUiShowLabelSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'choiceLabelVisibility' => [
				'type'        => ImageChoiceLabelVisibilityEnum::get_type_name(),
				'description' => static fn () => __( 'Whether the labels of the image choices are displayed.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source ): ?string {
					$visibility = ! empty( $source->imageChoiceLabelVisibility ) ? $source->imageChoiceLabelVisibility : \GF_Field_Image_Choice::get_image_choice_label_visibility_setting_default( $source->formId );

					return Utils::get_supported_enum_value( ImageChoiceLabelVisibilityEnum::get_type_name(), $visibility );
				},
			],
		];
	}
}
