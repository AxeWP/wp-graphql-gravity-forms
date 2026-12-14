<?php
/**
 * GraphQL Object Type - Gravity Forms form notification
 *
 * @see https://docs.gravityforms.com/notifications-object/
 *
 * @package WPGraphQL\GF\Type\WPObject\Form
 * @since   0.0.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPObject\Form;

use WPGraphQL\GF\Type\Enum\FormNotificationToTypeEnum;
use WPGraphQL\GF\Type\WPObject\ConditionalLogic\ConditionalLogic;
use WPGraphQL\GF\Vendor\AxeWP\Common\GraphQL\Abstracts\ObjectType;

/**
 * Class - FormNotification
 */
final class FormNotification extends ObjectType {
	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'FormNotification';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_description(): string {
		return __( 'Properties for all the email notifications which exist for a form.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'bcc'                   => [
				'type'        => 'String',
				'description' => static fn () => __( 'The email or merge tags to be used as the email bcc address.', 'wp-graphql-gravity-forms' ),
			],
			'cc'                    => [
				'type'        => 'String',
				'description' => static fn () => __( 'The email or merge tags to be used as the email cc address. Only used when the `gform_notification_enable_cc` filter is enabled.', 'wp-graphql-gravity-forms' ),
			],
			'conditionalLogic'      => [
				'type'        => ConditionalLogic::get_type_name(),
				'description' => static fn () => __( 'An associative array containing the conditional logic rules. See the Conditional Logic Object for more details.', 'wp-graphql-gravity-forms' ),
			],
			'event'                 => [
				'type'        => 'String',
				'description' => static fn () => __( 'The notification event. Default is form_submission.', 'wp-graphql-gravity-forms' ),
			],
			'from'                  => [
				'type'        => 'String',
				'description' => static fn () => __( 'The email or merge tag to be used as the email from address.', 'wp-graphql-gravity-forms' ),
			],
			'fromName'              => [
				'type'        => 'String',
				'description' => static fn () => __( 'The text or merge tag to be used as the email from name.', 'wp-graphql-gravity-forms' ),
			],
			'id'                    => [
				'type'        => 'String',
				'description' => static fn () => __( 'The notification ID. A 13 character unique ID.', 'wp-graphql-gravity-forms' ),
			],
			'isActive'              => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Is the notification active or inactive. The default is true (active).', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => isset( $source['isActive'] ) ? (bool) $source['isActive'] : true,
			],
			'isAutoformatted'       => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Whether the email message should be formatted so that paragraphs are automatically added for new lines.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => empty( $source['disableAutoformat'] ),
			],
			'message'               => [
				'type'        => 'String',
				'description' => static fn () => __( 'The email body/content. Merge tags supported.', 'wp-graphql-gravity-forms' ),
			],
			'name'                  => [
				'type'        => 'String',
				'description' => static fn () => __( 'The notification name.', 'wp-graphql-gravity-forms' ),
			],
			'service'               => [
				'type'        => 'String',
				'description' => static fn () => __( 'The name of the service to be used when sending this notification. Default is wordpress.', 'wp-graphql-gravity-forms' ),
			],
			'replyTo'               => [
				'type'        => 'String',
				'description' => static fn () => __( 'The email or merge tags to be used as the email reply to address.', 'wp-graphql-gravity-forms' ),
			],
			'routing'               => [
				'type'        => [ 'list_of' => FormNotificationRouting::get_type_name() ],
				'description' => static fn () => __( 'Routing rules.', 'wp-graphql-gravity-forms' ),
			],
			'shouldSendAttachments' => [
				'type'        => 'Boolean',
				'description' => static fn () => __( 'Determines if files uploaded on the form should be included when the notification is sent.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static fn ( $source ) => ! empty( $source['enableAttachments'] ),
			],
			'subject'               => [
				'type'        => 'String',
				'description' => static fn () => __( 'The email subject line. Merge tags supported.', 'wp-graphql-gravity-forms' ),
			],
			'to'                    => [
				'type'        => 'String',
				'description' => static fn () => __( 'The ID of an email field, an email address or merge tag to be used as the email to address.', 'wp-graphql-gravity-forms' ),
			],
			'toType'                => [
				'type'        => FormNotificationToTypeEnum::get_type_name(),
				'description' => static fn () => __( 'Identifies what to use for the notification "to".', 'wp-graphql-gravity-forms' ),
			],
		];
	}
}
