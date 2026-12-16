<?php
/**
 * Manipulates input data for Captcha field values.
 *
 * @package WPGraphQL\GF\Data\FieldValueInput
 * @since 0.11.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\FieldValueInput;

use GF_Field;
use GraphQL\Error\UserError;

/**
 * Class - CaptchaValueInput
 *
 * @internal
 */
final class CaptchaValueInput extends AbstractFieldValueInput {
	/**
	 * {@inheritDoc}
	 *
	 * @throws \GraphQL\Error\UserError If the field uses a math or Really Simple CAPTCHA.
	 */
	public function __construct( array $input_args, array $form, bool $is_draft, ?GF_Field $field = null, ?array $entry = null ) {
		parent::__construct( $input_args, $form, $is_draft, $field, $entry );

		// Gravity Forms checks these answers against the image prefixes it renders, which the schema doesn't expose.
		if ( in_array( $this->field->captchaType, [ 'simple_captcha', 'math' ], true ) ) {
			throw new UserError(
				sprintf(
					// translators: field ID.
					esc_html__( 'Mutation not processed. Field %s uses a math or Really Simple CAPTCHA, which is not supported. Use reCAPTCHA instead.', 'wp-graphql-gravity-forms' ),
					esc_html( (string) $this->field->id )
				)
			);
		}

		// reCAPTCHA uses the posted response token.
		$_POST['g-recaptcha-response'] = $this->value;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_field_name(): string {
		return 'value';
	}

	/**
	 * {@inheritDoc}
	 *
	 * Recaptchas are validated using the $_POST object, not in the submission values.
	 */
	public function add_value_to_submission( array &$field_values ): void {
		// noop.
	}
}
