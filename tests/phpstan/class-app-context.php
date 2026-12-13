<?php

namespace WPGraphQL\GF\Model;
class Form {}
class SubmittedEntry {}
class DraftEntry {}
class FormField {}

namespace WPGraphQL\Data\Loader;
abstract class AbstractDataLoader {}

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

	/**
	 * @param string $namespace
	 * @param string $key
	 * @param mixed  $default
	 *
	 * @return ( $namespace is 'gf' ?
	 *   ( $key is 'gfForm' ? ?\WPGraphQL\GF\Model\Form :
	 *     ( $key is 'gfEntry' ? \WPGraphQL\GF\Model\SubmittedEntry|\WPGraphQL\GF\Model\DraftEntry|null :
	 *       ( $key is 'gfField' ? ?\WPGraphQL\GF\Model\FormField : mixed )
	 *     )
	 *   ) : mixed
	 * )
	 */
	public function get( string $namespace, string $key, $default = null ) {}
}
