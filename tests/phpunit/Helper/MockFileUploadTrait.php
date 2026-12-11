<?php
/**
 * Mocks for the GF_Field_FileUpload methods that require real HTTP uploads.
 *
 * @package Tests\WPGraphQL\GF\Helper
 */

namespace Tests\WPGraphQL\GF\Helper;

use GFFormsModel;

/**
 * Trait - MockFileUploadTrait
 *
 * For use by GF_Field_FileUpload subclasses in tests.
 */
trait MockFileUploadTrait {
	/**
	 * Copies test files in /tmp to the form tmp folder.
	 *
	 * Gravity Forms 2.9.18+ uses move_uploaded_file(), and GF 3.0+ also checks is_uploaded_file(), neither of which work with files that weren't uploaded via HTTP POST.
	 *
	 * @param array $file The file details parsed from $_FILES.
	 *
	 * @return array The temporary file details.
	 */
	public function upload_tmp_file( $file ) {
		if ( ! isset( $file['tmp_name'] ) || strpos( $file['tmp_name'], '/tmp/img' ) !== 0 ) {
			return parent::upload_tmp_file( $file );
		}

		$details  = $this->get_tmp_file_details( $file );
		$location = GFFormsModel::get_tmp_upload_location( absint( $this->formId ) );

		if ( empty( $details['temp_filename'] ) || empty( $location['path'] ) ) {
			return [];
		}

		wp_mkdir_p( $location['path'] );

		if ( ! copy( $file['tmp_name'], $location['path'] . $details['temp_filename'] ) ) {
			return [];
		}

		$this->set_permissions( $location['path'] . $details['temp_filename'] );

		return $details;
	}
}
