<?php
/**
 * Tests which Gravity Forms field types get registered to the schema.
 *
 * @package Tests\WPGraphQL\GF\Integration\Registry
 */

namespace Tests\WPGraphQL\GF\Integration\Registry;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Registry\FormFieldRegistry;
use WPGraphQL\GF\Type\Enum\FormCreditCardTypeEnum;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithCreditCard;
use WPGraphQL\GF\Type\WPInterface\FieldSetting\FieldWithForceSSLField;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - FormFieldRegistryTest
 */
#[CoversClass( FieldWithCreditCard::class )]
#[CoversClass( FieldWithForceSSLField::class )]
#[CoversClass( FormCreditCardTypeEnum::class )]
#[CoversClass( FormFieldRegistry::class )]
#[CoversClass( Utils::class )]
class FormFieldRegistryTest extends GFGraphQLTestCase {
	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		wp_set_current_user( $this->admin->ID );
	}

	/**
	 * Tests that the experimental credit card field resolves its settings once it's no longer ignored.
	 */
	public function testCreditCardFieldCanBeEnabled(): void {
		add_filter( 'graphql_gf_ignored_field_types', static fn ( array $types ): array => array_values( array_diff( $types, [ 'creditcard' ] ) ) );
		FormFieldRegistry::register( \GF_Fields::get( 'creditcard' ) );

		$form_id = $this->create_form(
			[
				'fields' => [
					[
						'id'          => 1,
						'type'        => 'creditcard',
						'label'       => 'Card',
						'creditCards' => [ 'amex', 'visa' ],
						'forceSSL'    => true,
						'inputs'      => [
							[
								'id'    => '1.1',
								'label' => 'Card Number',
							],
							[
								'id'    => '1.2_month',
								'label' => 'Expiration Month',
							],
							[
								'id'    => '1.2_year',
								'label' => 'Expiration Year',
							],
							[
								'id'    => '1.3',
								'label' => 'Security Code',
							],
							[
								'id'    => '1.4',
								'label' => 'Card Type',
							],
							[
								'id'    => '1.5',
								'label' => 'Cardholder Name',
							],
						],
					],
				],
			]
		);

		$data = $this->query_form( $form_id, 'formFields { nodes { __typename ... on GfFieldWithCreditCardSetting { supportedCreditCards } ... on GfFieldWithForceSSLFieldSetting { isSSLForced } } }' );

		$this->assertSame(
			[
				'__typename'           => 'CreditCardField',
				'supportedCreditCards' => [ 'AMEX', 'VISA' ],
				'isSSLForced'          => true,
			],
			$data['formFields']['nodes'][0]
		);
	}
}
