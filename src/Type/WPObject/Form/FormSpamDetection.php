<?php
/**
 * GraphQL Object Type - Gravity Forms spam detection settings.
 *
 * @package WPGraphQL\GF\Type\WPObject\Form
 * @since   @todo
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Form;

use WPGraphQL\GF\Type\Enum\FormHoneypotActionEnum;
use WPGraphQL\GF\Type\Enum\FormSubmitSpeedCheckModeEnum;
use WPGraphQL\GF\Type\Enum\FormUrlDetectionActionEnum;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormSpamDetection
 */
final class FormSpamDetection extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormSpamDetection';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'The spam detection settings of a Gravity Forms form.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'hasHoneypot'               => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the honeypot is enabled.', 'wp-graphql-gravity-forms' ),
			],
			'hasSpamConfirmation'       => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether submissions marked as spam are shown the spam confirmation instead of the default confirmation.', 'wp-graphql-gravity-forms' ),
			],
			'hasSubmitSpeedCheck'       => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether submissions completed faster than `submitSpeedCheckThreshold` are marked as spam.', 'wp-graphql-gravity-forms' ),
			],
			'honeypotFieldId'           => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The field ID to submit the honeypot value with. Null when the honeypot is disabled.', 'wp-graphql-gravity-forms' ),
			],
			'honeypotAction'            => [
				'type'        => FormHoneypotActionEnum::get_type_name(),
				'description' => static fn () => __( 'What happens when the honeypot catches a submission.', 'wp-graphql-gravity-forms' ),
			],
			'submitSpeedCheckMode'      => [
				'type'        => FormSubmitSpeedCheckModeEnum::get_type_name(),
				'description' => static fn () => __( 'How strictly the submission speed check is applied.', 'wp-graphql-gravity-forms' ),
			],
			'submitSpeedCheckThreshold' => [
				'type'        => 'Int',
				'description' => static fn () => __( 'The minimum time, in milliseconds, a submission must take to not be marked as spam.', 'wp-graphql-gravity-forms' ),
			],
			'urlDetectionAction'        => [
				'type'        => FormUrlDetectionActionEnum::get_type_name(),
				'description' => static fn () => __( 'What happens when links or URLs are found in fields that do not allow them.', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
