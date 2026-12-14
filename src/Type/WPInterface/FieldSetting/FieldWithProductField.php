<?php
/**
 * GraphQL Interface for a FormField with the `product_field_setting` setting.
 *
 * @package WPGraphQL\GF\Type\Interface\FieldSetting
 * @since 0.12.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Type\WPInterface\FieldSetting;

use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Loader\FormFieldsLoader;
use WPGraphQL\GF\Model\FormField;

/**
 * Class - FieldWithProductField
 */
final class FieldWithProductField extends AbstractFieldSetting {
	/**
	 * The name of GF Field Setting
	 *
	 * @var string
	 */
	public static string $field_setting = 'product_field_setting';

	/**
	 * {@inheritDoc}
	 */
	protected static function type_name(): string {
		return 'GfFieldWithProductFieldSetting';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields(): array {
		return [
			'connectedProductField' => [
				'type'        => 'ProductField',
				'description' => static fn () => __( 'The product field to which the field is associated.', 'wp-graphql-gravity-forms' ),
				'resolve'     => static function ( $source, array $args, AppContext $context ) {
					if ( ! $source instanceof FormField || empty( $source->productField ) ) {
						return null;
					}

					$id_for_loader = FormFieldsLoader::prepare_loader_id( (int) $source->formId, (int) $source->productField );
					$entry         = $source->get_source_entry();

					return $context->get_loader( FormFieldsLoader::$name )->load_deferred( $id_for_loader )?->then(
						static fn ( $field ) => $field instanceof FormField && null !== $entry ? $field->with_entry( $entry ) : $field
					);
				},
			],
		];
	}
}
