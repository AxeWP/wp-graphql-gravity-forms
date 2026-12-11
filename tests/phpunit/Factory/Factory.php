<?php
/**
 * Factory with the Gravity Forms fixtures.
 *
 * @package Tests\WPGraphQL\GF\Factory
 */

namespace Tests\WPGraphQL\GF\Factory;

/**
 * Class - Factory
 */
class Factory extends \WP_UnitTest_Factory {
	/**
	 * Generates draft entries.
	 *
	 * @var \Tests\WPGraphQL\GF\Factory\DraftEntry
	 */
	public $draft_entry;

	/**
	 * Generates entries.
	 *
	 * @var \Tests\WPGraphQL\GF\Factory\Entry
	 */
	public $entry;

	/**
	 * Generates form fields.
	 *
	 * @var \Tests\WPGraphQL\GF\Factory\Field
	 */
	public $field;

	/**
	 * Generates forms.
	 *
	 * @var \Tests\WPGraphQL\GF\Factory\Form
	 */
	public $form;

	/**
	 * Constructor
	 */
	public function __construct() {
		parent::__construct();

		$this->draft_entry = new DraftEntry( $this );
		$this->entry       = new Entry( $this );
		$this->field       = new Field( $this );
		$this->form        = new Form( $this );
	}
}
