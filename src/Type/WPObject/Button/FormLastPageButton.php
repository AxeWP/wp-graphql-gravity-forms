<?php
/**
 * GraphQL Object Type - FormLastPageButton
 *
 * @see https://docs.gravityforms.com/button/
 *
 * @package WPGraphQL\GF\Type\WPObject\FormLastPageButton
 * @since   0.4.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Button;

use WPGraphQL\GF\Type\Enum\FormButtonTypeEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormLastPageButton
 */
final class FormLastPageButton extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormLastPageButton';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms button.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'type'     => [
				'type'        => FormButtonTypeEnum::get_type_name(),
				'description' => static fn () => __( 'Specifies the type of button to be displayed. Defaults to TEXT.', 'wp-graphql-gravity-forms' ),
			],
			'text'     => [
				'type'        => 'String',
				'description' => static fn () => __( 'Contains the button text. Only applicable when type is set to text.', 'wp-graphql-gravity-forms' ),
			],
			'imageUrl' => [
				'type'        => 'String',
				'description' => static fn () => __( 'Contains the URL for the image button. Only applicable when type is set to image.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
