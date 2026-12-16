<?php
/**
 * Tests the CaptchaValueInput class.
 *
 * @package Tests\WPGraphQL\GF\Integration\Data\FieldValueInput
 */

namespace Tests\WPGraphQL\GF\Integration\Data\FieldValueInput;

use PHPUnit\Framework\Attributes\CoversClass;
use Tests\WPGraphQL\GF\TestCase\GFGraphQLTestCase;
use WPGraphQL\GF\Data\FieldValueInput\CaptchaValueInput;

/**
 * Tests submitting CAPTCHA field values.
 */
#[CoversClass( CaptchaValueInput::class )]
class CaptchaValueInputTest extends GFGraphQLTestCase {
	/**
	 * The reCAPTCHA token that Google accepts.
	 */
	private const TOKEN = 'valid-token';

	/**
	 * {@inheritDoc}
	 */
	public function setUp(): void {
		parent::setUp();

		update_option( 'rg_gforms_captcha_private_key', 'secret-key' );
		update_option( 'rg_gforms_captcha_public_key', 'site-key' );

		add_filter( 'pre_http_request', [ $this, 'mock_recaptcha_response' ], 10, 3 );
	}

	/**
	 * {@inheritDoc}
	 */
	public function tearDown(): void {
		remove_filter( 'pre_http_request', [ $this, 'mock_recaptcha_response' ] );
		delete_option( 'rg_gforms_captcha_private_key' );
		delete_option( 'rg_gforms_captcha_public_key' );

		parent::tearDown();
	}

	/**
	 * Tests that the token is validated for reCAPTCHA fields saved by the form editor, which have no `captchaType`.
	 */
	public function testSubmitRecaptchaWithoutCaptchaType(): void {
		$form_id = $this->create_captcha_form();

		$actual = $this->submit_form(
			$form_id,
			[
				[
					'id'    => 1,
					'value' => self::TOKEN,
				],
				[
					'id'    => 2,
					'value' => 'Text',
				],
			]
		);

		$this->assertNull( $actual['errors'] );
		$this->assertNotEmpty( $actual['entry']['databaseId'] );

		$actual = $this->submit_form(
			$form_id,
			[
				[
					'id'    => 1,
					'value' => 'invalid-token',
				],
				[
					'id'    => 2,
					'value' => 'Text',
				],
			]
		);

		$this->assertSame( 'The reCAPTCHA was invalid. Go back and try it again.', $actual['errors'][0]['message'] ?? null );
	}

	/**
	 * Tests that CAPTCHA types that need Gravity Forms' rendered image are rejected.
	 *
	 * @param string $captcha_type The CAPTCHA type.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'captchaTypeProvider' )]
	public function testSubmitUnsupportedCaptchaType( string $captcha_type ): void {
		$actual = $this->graphql(
			[
				'query'     => 'mutation( $input: SubmitGfFormInput! ) { submitGfForm( input: $input ) { errors { message } } }',
				'variables' => [
					'input' => [
						'id'          => $this->create_captcha_form( [ 'captchaType' => $captcha_type ] ),
						'fieldValues' => [
							[
								'id'    => 1,
								'value' => '5',
							],
							[
								'id'    => 2,
								'value' => 'Text',
							],
						],
					],
				],
			]
		);

		$this->assertSame( 'Mutation not processed. Field 1 uses a math or Really Simple CAPTCHA, which is not supported. Use reCAPTCHA instead.', $actual['errors'][0]['message'] ?? null );
	}

	/**
	 * Data provider for testSubmitUnsupportedCaptchaType().
	 *
	 * @return array<string,array{0:string}>
	 */
	public static function captchaTypeProvider(): array {
		return [
			'simple CAPTCHA' => [ 'simple_captcha' ],
			'math'           => [ 'math' ],
		];
	}

	/**
	 * Accepts only self::TOKEN in the mocked reCAPTCHA verification.
	 *
	 * @param false|array<string,mixed> $preempt The preempted response.
	 * @param array<string,mixed>       $args    The request args.
	 * @param string                    $url     The request URL.
	 *
	 * @return false|array<string,mixed>
	 */
	public function mock_recaptcha_response( $preempt, $args, $url ) {
		if ( ! str_contains( $url, 'www.google.com/recaptcha/api/siteverify' ) ) {
			return $preempt;
		}

		return [
			'body'     => wp_json_encode( [ 'success' => self::TOKEN === ( $args['body']['response'] ?? null ) ] ),
			'response' => [
				'code'    => 200,
				'message' => 'OK',
			],
		];
	}

	/**
	 * Creates a form with a CAPTCHA field.
	 *
	 * @param array<string,mixed> $args The CAPTCHA field properties.
	 */
	private function create_captcha_form( array $args = [] ): int {
		return $this->create_form(
			[
				'fields' => [
					[
						'id'    => 1,
						'type'  => 'captcha',
						'label' => 'CAPTCHA',
					] + $args,
					// Gravity Forms needs a filled-out field.
					[
						'id'    => 2,
						'type'  => 'text',
						'label' => 'Text',
					],
				],
			]
		);
	}
}
