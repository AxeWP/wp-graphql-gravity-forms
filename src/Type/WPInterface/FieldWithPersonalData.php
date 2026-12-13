<?php
/**
 * Interface - Form Field personal data.
 *
 * @package WPGraphQL\GF\Type\Interface
 * @since   0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface;

use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Type\WPObject\FormField\FormFieldDataPolicy;

/**
 * Class - FieldWithPersonalData
 */
class FieldWithPersonalData extends AbstractInterface {
	/**
	 * Type registered in WPGraphQL.
	 *
	 * @var string
	 */
	public static string $type = 'GfFieldWithPersonalData';

	/**
	 * {@inheritDoc}
	 */
	public static function get_description(): string {
		return __( 'The form field-specifc policies for exporting and erasing personal data.', 'wp-graphql-gravity-forms' );
	}

	/**
	 * {@inheritDoc}
	 */
	public static function get_fields(): array {
		return [
			'personalData' => [
				'type'        => FormFieldDataPolicy::get_type_name(),
				'description' => static fn () => __( 'The form field-specifc policies for exporting and erasing personal data.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					/** @var ?\WPGraphQL\GF\Model\Form $form_model */
					$form_model = $context->get_loader( FormsLoader::$name )->load( $source->formId );
					if ( empty( $form_model->personalData['dataPolicies']['identificationField'] ) ) {
						return null;
					}

					return [
						'id'                    => $source->databaseId ?? null,
						'isIdentificationField' => isset( $form_model->personalData['dataPolicies']['identificationFieldDatabaseId'] ) && $form_model->personalData['dataPolicies']['identificationFieldDatabaseId'] === $source->databaseId,
						'shouldErase'           => ! empty( $source->personalDataErase ),
						'shouldExport'          => ! empty( $source->personalDataExport ),
					];
				},
			],
		];
	}
}
