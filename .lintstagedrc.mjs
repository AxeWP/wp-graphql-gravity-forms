/**
 * @type {import('lint-staged').Configuration}
 */
export default {
	/**
	 * @todo Simplify when we can use PHPCS 4.x's improved exit codes.
	 * @see https://github.com/PHPCSStandards/PHP_CodeSniffer/issues/184
	 */
	'**/*.php': [
		'sh -c \'./vendor/bin/phpcbf "$@" || true\' _',
		'./vendor/bin/phpcs',
	],
	'**/*.{json,md,mjs,yml,yaml}': [ 'wp-scripts format --' ],
};
