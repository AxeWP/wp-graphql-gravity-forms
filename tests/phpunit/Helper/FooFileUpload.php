<?php
/**
 * Mock field for tests that upload files.
 *
 * @package Tests\WPGraphQL\GF\Helper
 */

namespace Tests\WPGraphQL\GF\Helper;

use GFFormsModel;

/**
 * Mocks the file upload field, so test uploads pass validation.
 */
class FooFileUpload extends \GF_Field_FileUpload {
	use MockFileUploadTrait;

	public function is_invalid_file( $file, $is_new = true ) {
		// Mock valid upload for test files in /tmp.
		if ( $is_new && isset( $file['tmp_name'] ) && strpos( $file['tmp_name'], '/tmp/img' ) === 0 ) {
			return false;
		}
		return parent::is_invalid_file( $file, $is_new );
	}

	public function upload_file( $form_id, $file ) {
		\GFCommon::log_debug( __METHOD__ . '(): Uploading file: ' . $file['name'] );
		$target = GFFormsModel::get_file_upload_path( $form_id, $file['name'] );
		if ( ! $target ) {
			\GFCommon::log_debug( __METHOD__ . '(): FAILED (Upload folder could not be created.)' );

			return 'FAILED (Upload folder could not be created.)';
		}
		\GFCommon::log_debug( __METHOD__ . '(): Upload folder is ' . print_r( $target, true ) );

		if ( copy( $file['tmp_name'], $target['path'] ) ) {
			\GFCommon::log_debug( __METHOD__ . '(): File ' . $file['tmp_name'] . ' successfully moved to ' . $target['path'] . '.' );
			$this->set_permissions( $target['path'] );

			return $target['url'];
		} else {
			\GFCommon::log_debug( __METHOD__ . '(): FAILED (Temporary file ' . $file['tmp_name'] . ' could not be copied to ' . $target['path'] . '.)' );

			return 'FAILED (Temporary file could not be copied.)';
		}
	}
}
