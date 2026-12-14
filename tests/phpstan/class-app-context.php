<?php

namespace GraphQL;
class Deferred {}

namespace WPGraphQL\Data\Loader;
abstract class AbstractDataLoader {
	/**
	 * Returns null for an empty ID, which the WPGraphQL stubs' conditional return type misses.
	 *
	 * @param mixed $database_id
	 * @return \GraphQL\Deferred|null
	 */
	public function load_deferred($database_id) {}
}

namespace WPGraphQL\GF\Data\Loader;
class DraftEntriesLoader {}
class EntriesLoader {}
class FormsLoader {}
class FormFieldsLoader {}

namespace WPGraphQL;

class AppContext {
	/**
	 * @param string $key
	 * @return ( $key is 'gf_draft_entry' ? \WPGraphQL\GF\Data\Loader\DraftEntriesLoader :
	 *                  ( $key is 'gf_entry' ? \WPGraphQL\GF\Data\Loader\EntriesLoader :
	 *                   ( $key is 'gf_form' ? \WPGraphQL\GF\Data\Loader\FormsLoader :
	 *                    ( $key is 'gf_form_field' ? \WPGraphQL\GF\Data\Loader\FormFieldsLoader : \WPGraphQL\Data\Loader\AbstractDataLoader )
	 *                   )
	 *                  )
	 *                 )
	 */
	public function get_loader($key){}
}
