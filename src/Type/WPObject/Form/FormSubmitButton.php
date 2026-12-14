<?php
/**
 * GraphQL Object Type - FormSubmitButton
 *
 * @see https://docs.gravityforms.com/submit-button
 *
 * @package WPGraphQL\GF\Type\WPObject\Form\FormSubmitButton
 * @since   0.11.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Form;

use WPGraphQL\GF\Type\Enum\FormButtonTypeEnum;
use WPGraphQL\GF\Type\Enum\FormSubmitButtonLocationEnum;
use WPGraphQL\GF\Type\Enum\FormSubmitButtonWidthEnum;
use WPGraphQL\GF\Type\WPObject\ConditionalLogic\ConditionalLogic;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormSubmitButton
 */
final class FormSubmitButton extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormSubmitButton';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Gravity Forms submit button.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'type'                 => [
				'type'        => FormButtonTypeEnum::get_type_name(),
				'description' => static fn () => __( 'Specifies the type of button to be displayed. Defaults to TEXT.', 'wp-graphql-gravity-forms' ),
			],
			'text'                 => [
				'type'        => 'String',
				'description' => static fn () => __( 'Contains the button text. Only applicable when type is set to text.', 'wp-graphql-gravity-forms' ),
			],
			'imageUrl'             => [
				'type'        => 'String',
				'description' => static fn () => __( 'Contains the URL for the image button. Only applicable when type is set to image.', 'wp-graphql-gravity-forms' ),
			],
			'conditionalLogic'     => [
				'type'        => ConditionalLogic::get_type_name(),
				'description' => static fn () => __( 'Controls when the form button should be visible based on values selected on the form.', 'wp-graphql-gravity-forms' ),
			],
			'layoutGridColumnSpan' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The number of CSS grid columns the field should span.', 'wp-graphql-gravity-forms' ),
			],
			'location'             => [
				'type'        => FormSubmitButtonLocationEnum::get_type_name(),
				'description' => static fn () => __( 'Where the submit button should be located.', 'wp-graphql-gravity-forms' ),
			],
			'width'                => [
				'type'        => FormSubmitButtonWidthEnum::get_type_name(),
				'description' => static fn () => __( 'The width of the submit button element.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
