<?php
/**
 * GraphQL Interface for a FormField choice with the `image_choice_ui_show_label_setting` setting.
 *
 * @package WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldChoiceSetting;

use WPGraphQL\AppContext;

/**
 * Class - ChoiceWithImageChoiceUiShowLabel
 */
final class ChoiceWithImageChoiceUiShowLabel extends AbstractFieldChoiceSetting {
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
		return 'GfFieldChoiceWithImageChoiceSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'image'           => [
				'type'        => 'MediaItem',
				'description' => static fn () => __( 'The MediaItem of the choice.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source, array $args, AppContext $context ) => ! empty( $source['attachment_id'] ) ? $context->get_loader( 'post' )->load_deferred( (int) $source['attachment_id'] ) : null,
			],
			'imageDatabaseId' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The database ID of the image attachment of the choice.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?int => ! empty( $source['attachment_id'] ) ? (int) $source['attachment_id'] : null,
			],
			'imageUrl'        => [
				'type'        => 'String',
				'description' => static fn () => __( 'The URL of the image of the choice.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ): ?string => ! empty( $source['file_url'] ) ? (string) $source['file_url'] : null,
			],
		];
	}
}
