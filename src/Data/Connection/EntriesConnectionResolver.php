<?php
/**
 * ConnectionResolver - Entries
 *
 * Resolves connections to Entries.
 *
 * @package WPGraphQL\GF\Connection
 * @since 0.0.1
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Data\Connection;

use GFAPI;
use GFFormsModel;
use GF_Field;
use GF_Query;
use GF_Query_Call;
use GF_Query_Column;
use GF_Query_Condition;
use GF_Query_Literal;
use GF_Query_Series;
use GraphQL\Error\UserError;
use WPGraphQL\Data\Connection\AbstractConnectionResolver;
use WPGraphQL\GF\Data\Loader\EntriesLoader;
use WPGraphQL\GF\Type\Enum\EntryStatusEnum;
use WPGraphQL\GF\Type\Enum\FieldFiltersModeEnum;
use WPGraphQL\GF\Type\Enum\FieldFiltersOperatorInputEnum;
use WPGraphQL\GF\Utils\Utils;

/**
 * Class - EntriesConnectionResolver
 *
 * @extends \WPGraphQL\Data\Connection\AbstractConnectionResolver<\GF_Query>
 */
class EntriesConnectionResolver extends AbstractConnectionResolver {
	/**
	 * Offset index.
	 *
	 * @var int
	 */
	public ?int $offset_index;

	/**
	 * The IDs of the queried forms whose entries the current user can view, or `0` for every form.
	 *
	 * @var int[]|int|null
	 */
	private $viewable_form_ids;

	/**
	 * @var string[]
	 */
	private const OPERATORS_TO_LIMIT = [
		FieldFiltersOperatorInputEnum::CONTAINS,
		FieldFiltersOperatorInputEnum::GREATER_THAN,
		FieldFiltersOperatorInputEnum::GREATER_THAN_OR_EQUAL,
		FieldFiltersOperatorInputEnum::IS,
		FieldFiltersOperatorInputEnum::IS_NOT,
		FieldFiltersOperatorInputEnum::LESS_THAN,
		FieldFiltersOperatorInputEnum::LESS_THAN_OR_EQUAL,
		FieldFiltersOperatorInputEnum::LIKE,
		FieldFiltersOperatorInputEnum::NOT_LIKE,
	];

	/**
	 * {@inheritDoc}
	 */
	protected function loader_name(): string {
		return EntriesLoader::$name;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function prepare_query_args( array $args ): array {
		$query_args = [
			'form_ids'        => $this->prepare_form_ids( $args ),
			'search_criteria' => $this->prepare_search_criteria( $args ),
			'sorting'         => $this->prepare_sort( $args ),
			'paging'          => $this->prepare_paging( $args ),
		];

		// `fieldFiltersMode` only applies to the `fieldFilters`, so the other filters need to be added separately.
		if ( FieldFiltersModeEnum::ANY === ( $query_args['search_criteria']['field_filters']['mode'] ?? null ) ) {
			$query_args['property_filters'] = $this->get_property_filters( $args );
		}

		/**
		 * Filter the $query args to allow folks to customize queries programmatically
		 *
		 * @param array<string,mixed> $query_args The args that will be passed to the GF_Query
		 * @param self                $resolver   The current instance of the resolver
		 */
		$query_args = apply_filters( 'graphql_gf_entries_connection_query_args', $query_args, $this );

		return $query_args;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function query_class(): string {
		return GF_Query::class;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function is_valid_query_class( string $query_class ): bool {
		return method_exists( $query_class, 'get_ids' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function query( array $query_args ): GF_Query {
		// Only query the forms whose entries the user can view.
		$query_args['form_ids'] = $this->get_viewable_form_ids();

		// The index in the cursor is counted from the other end of the list, so it can only be converted once we know the total.
		if ( $this->is_cursor_reversed() ) {
			$count_query = $this->create_query( array_merge( $query_args, [ 'paging' => [ 'page_size' => 1 ] ] ) );
			$count_query->get_ids();

			$this->offset_index             = max( 0, (int) $count_query->total_found - $this->get_query_offset_index() + 1 );
			$query_args['paging']['offset'] = $this->offset_index;
		}

		// Sort equal values by ID, so each page starts where the last one ended.
		return $this->create_query( $query_args )->order( new GF_Query_Column( 'id' ), $query_args['sorting']['direction'] ?? 'DESC' );
	}

	/**
	 * Creates the query from the query args.
	 *
	 * @param array<string,mixed> $query_args The query args.
	 */
	private function create_query( array $query_args ): GF_Query {
		$query = $this->create_filtered_query( $query_args );

		if ( empty( $query_args['property_filters'] ) ) {
			return $query;
		}

		$property_query = new GF_Query( $query_args['form_ids'] ?? null, [ 'field_filters' => $query_args['property_filters'] ] );

		return $query->where( GF_Query_Condition::_and( $query->_introspect()['where'], $property_query->_introspect()['where'] ) );
	}

	/**
	 * Creates the query for the form IDs, search criteria, sorting and paging.
	 *
	 * @param array<string,mixed> $query_args The query args.
	 */
	private function create_filtered_query( array $query_args ): GF_Query {
		$form_ids        = $query_args['form_ids'] ?? null;
		$search_criteria = $query_args['search_criteria'] ?? null;
		$sorting         = $query_args['sorting'] ?? null;
		$paging          = $query_args['paging'] ?? null;

		$form_id       = absint( is_array( $form_ids ) ? reset( $form_ids ) : $form_ids );
		$field_filters = $search_criteria['field_filters'] ?? [];
		$list_filters  = $this->get_number_field_list_filters( $field_filters, $form_id );

		if ( empty( $list_filters ) ) {
			return new GF_Query( $form_ids, $search_criteria, $sorting, $paging );
		}

		// GF_Query compares Number fields numerically, but drops the values of `IN` and `NOT IN` filters. Build those conditions here.
		$conditions = array_map(
			static fn ( array $filter ) => new GF_Query_Condition(
				GF_Query_Call::CAST( new GF_Query_Column( $filter['key'], $form_id ), GF_Query::TYPE_DECIMAL ),
				strtoupper( $filter['operator'] ),
				new GF_Query_Series( array_map( static fn ( $value ) => new GF_Query_Literal( $value ), $filter['value'] ) )
			),
			array_values( $list_filters )
		);

		// The remaining filters need to be combined with these conditions before the status and dates are applied.
		$other_filters = new GF_Query( $form_ids, [ 'field_filters' => array_diff_key( $field_filters, $list_filters ) ] );
		$conditions[]  = $other_filters->_introspect()['where'];

		unset( $search_criteria['field_filters'] );
		$query = new GF_Query( $form_ids, $search_criteria, $sorting, $paging );

		$filters_condition = FieldFiltersModeEnum::ANY === ( $field_filters['mode'] ?? FieldFiltersModeEnum::ALL )
			? GF_Query_Condition::_or( ...$conditions )
			: GF_Query_Condition::_and( ...$conditions );

		return $query->where( GF_Query_Condition::_and( $query->_introspect()['where'], $filters_condition ) );
	}

	/**
	 * Gets the `IN` and `NOT IN` filters on Number fields.
	 *
	 * @param array<int|string,mixed> $field_filters The field filters from the search criteria.
	 * @param int                     $form_id       The form ID used to look up the fields.
	 *
	 * @return array<int|string,array<string,mixed>>
	 */
	private function get_number_field_list_filters( array $field_filters, int $form_id ): array {
		return array_filter(
			$field_filters,
			static function ( $filter ) use ( $form_id ): bool {
				if ( empty( $filter['key'] ) || empty( $form_id ) || ! is_array( $filter['value'] ?? null ) ) {
					return false;
				}

				$field = GFAPI::get_field( $form_id, $filter['key'] );

				return $field instanceof GF_Field && 'number' === $field->get_input_type();
			}
		);
	}

	/**
	 * {@inheritDoc}
	 *
	 * @throws \GraphQL\Error\UserError .
	 */
	public function should_execute(): bool {
		return [] !== $this->get_viewable_form_ids();
	}

	/**
	 * Gets the IDs of the queried forms whose entries the current user can view.
	 *
	 * @return int[]|int The form IDs, or `0` if the query is for every form and the user can view them all.
	 */
	private function get_viewable_form_ids() {
		if ( isset( $this->viewable_form_ids ) ) {
			return $this->viewable_form_ids;
		}

		$can_view = current_user_can( 'gravityforms_view_entries' ) || current_user_can( 'gform_full_access' );

		$queried_form_ids = $this->get_query_args()['form_ids'];

		/**
		 * Filter to control whether the user should be allowed to view entries.
		 *
		 * @since 0.10.0
		 * @deprecated 0.13.5 Use `graphql_gf_can_view_form_entries` instead. Will be removed in the next breaking release.
		 *
		 * @param bool      $can_view_entries Whether the current user should be allowed to view form entries.
		 * @param int|int[] $form_ids         The IDs of the forms being queried, or `0` for every form.
		 */
		$can_view = apply_filters_deprecated( 'graphql_gf_can_view_entries', [ $can_view, $queried_form_ids ], '0.13.5', 'graphql_gf_can_view_form_entries' );

		// Without `where.formIds`, the connection queries the entries of every form.
		$form_ids = array_map( 'intval', $queried_form_ids ?: GFFormsModel::get_form_ids( null, null ) );

		$viewable_form_ids = array_values(
			array_filter(
				$form_ids,
				static function ( int $form_id ) use ( $can_view ): bool {
					/**
					 * Filters whether the current user can view the entries of a form.
					 *
					 * Applied to each entry, and once per form to entry connections and `quizResults`, with a null `$entry`.
					 *
					 * @since 0.13.5
					 *
					 * @param bool                     $can_view Whether the current user can view the entries.
					 * @param int                      $form_id  The form ID.
					 * @param ?array<int|string,mixed> $entry    The entry, or null when checking the form's entries as a whole.
					 */
					return (bool) apply_filters( 'graphql_gf_can_view_form_entries', $can_view, $form_id, null );
				}
			)
		);

		// Keep querying every form if the user can view them all.
		$this->viewable_form_ids = empty( $queried_form_ids ) && $viewable_form_ids === $form_ids ? 0 : $viewable_form_ids;

		return $this->viewable_form_ids;
	}

	/**
	 * Determine whether or not the the offset is valid, i.e the item corresponding to the offset exists.
	 * Offset is equivalent to WordPress ID (e.g post_id, term_id). So this function is equivalent
	 * to checking if the WordPress object exists for the given ID.
	 *
	 * @param int $offset The offset.
	 *
	 * @return bool Whether the offset is valid.
	 */
	public function is_valid_offset( $offset ) {
		return GFAPI::entry_exists( $offset );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_ids_from_query(): array {
		$query = $this->get_query();
		$ids   = $query->get_ids() ?: [];

		// If we're going backwards, we need to reverse the array.
		$args = $this->get_args();
		if ( ! empty( $args['last'] ) ) {
			$ids = array_reverse( $ids );
		}

		return $ids;
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_offset_for_cursor( ?string $cursor = null ) {
		$offset = false;

		// Bail early if no cursor to offset.
		if ( empty( $cursor ) ) {
			return $offset;
		}

		$current_loc = $this->parse_cursor( $cursor );

		if ( isset( $current_loc['offset'] ) ) {
			$offset = $current_loc['offset'];
		}

		return is_numeric( $offset ) ? absint( $offset ) : $offset;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function is_valid_model( $model ) {
		return ! empty( $model->databaseId ) || ! empty( $model->resumeToken );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_cursor_for_node( $id ): string {
		$args  = $this->get_args();
		$nodes = $this->get_nodes();

		// The GF_Query offset index is based on the original sort order.
		$nodes = ! empty( $args['last'] ) ? array_reverse( $nodes, true ) : $nodes;

		$index = $this->get_query_offset_index() + array_search( $id, array_keys( $nodes ), true );

		// The index is counted from the end of the list on `last` queries.
		return base64_encode( 'arrayconnection:' . $index . ':' . $id . ( ! empty( $args['last'] ) ? ':last' : ':first' ) );
	}

	/**
	 * Gets the array index for offsetting GF_Query.
	 */
	public function get_query_offset_index(): int {
		if ( ! isset( $this->offset_index ) ) {
			$cursor = $this->get_cursor_to_offset();

			$this->offset_index = null !== $cursor ? $this->parse_cursor( $cursor )['index'] + 1 : 0;
		}

		return $this->offset_index;
	}

	/**
	 * Gets the cursor the query starts from.
	 */
	private function get_cursor_to_offset(): ?string {
		$args   = $this->get_args();
		$cursor = ! empty( $args['last'] ) ? ( $args['before'] ?? null ) : ( $args['after'] ?? null );

		return ! empty( $cursor ) ? $cursor : null;
	}

	/**
	 * Whether the cursor was generated by a query that goes in the other direction.
	 */
	private function is_cursor_reversed(): bool {
		$cursor = $this->get_cursor_to_offset();

		if ( null === $cursor ) {
			return false;
		}

		$cursor_direction = $this->parse_cursor( $cursor )['direction'];
		$direction        = ! empty( $this->get_args()['last'] ) ? 'last' : 'first';

		// Cursors generated by older versions don't include the direction.
		return null !== $cursor_direction && $direction !== $cursor_direction;
	}

	/**
	 * Gets the index (array offset), offset (entry id) and query direction (`first` or `last`) from the decoded cursor.
	 *
	 * @param string $cursor .
	 *
	 * @return array{
	 *   index:int,
	 *   offset:int,
	 *   direction:?string
	 * }
	 */
	protected function parse_cursor( string $cursor ): array {
		$decoded     = base64_decode( $cursor );
		$current_loc = explode( ':', $decoded );

		return [
			'index'     => absint( $current_loc[1] ?? 0 ),
			'offset'    => absint( $current_loc[2] ?? 0 ),
			'direction' => $current_loc[3] ?? null,
		];
	}

	/**
	 * Prepares the form IDs for the query.
	 *
	 * @param array<string,mixed> $args The GraphQL args.
	 *
	 * @return int[]|int
	 */
	private function prepare_form_ids( array $args ) {
		if ( empty( $args['where']['formIds'] ) ) {
			return 0;
		}

		// Convert single form ID to array.
		if ( ! is_array( $args['where']['formIds'] ) ) {
			$args['where']['formIds'] = [ $args['where']['formIds'] ];
		}

		return array_map(
			static fn ( $id ) => Utils::get_form_id_from_id( $id ),
			$args['where']['formIds']
		);
	}

	/**
	 * Prepares the search criteria for the query.
	 *
	 * @param array<string,mixed> $args The GraphQL args.
	 *
	 * @return array<string,mixed>
	 */
	private function prepare_search_criteria( array $args ): array {
		$search_criteria = $this->apply_status_to_search_criteria( [] );

		if ( ! empty( $args['where']['dateFilters']['startDate'] ) ) {
			$search_criteria['start_date'] = sanitize_text_field( $args['where']['dateFilters']['startDate'] );
		}

		if ( ! empty( $args['where']['dateFilters']['endDate'] ) ) {
			$search_criteria['end_date'] = sanitize_text_field( $args['where']['dateFilters']['endDate'] );
		}

		if ( ! empty( $args['where']['fieldFilters'] ) && is_array( $args['where']['fieldFilters'] ) ) {
			$search_criteria['field_filters'] = array_merge(
				[ 'mode' => $args['where']['fieldFiltersMode'] ?? FieldFiltersModeEnum::ALL ],
				$this->format_field_filters( $args['where']['fieldFilters'] )
			);
		}

		$property_filters = $this->get_property_filters( $args );

		// When matching ANY of the field filters, these are added separately.
		if ( ! empty( $property_filters ) && FieldFiltersModeEnum::ANY !== ( $search_criteria['field_filters']['mode'] ?? null ) ) {
			$search_criteria['field_filters'] = array_merge(
				$search_criteria['field_filters'] ?? [ 'mode' => FieldFiltersModeEnum::ALL ],
				$property_filters
			);
		}

		return $search_criteria;
	}

	/**
	 * Gets the filters for the `isRead` and `isStarred` args.
	 *
	 * @param array<string,mixed> $args The GraphQL args.
	 *
	 * @return array{key:string,value:bool}[]
	 */
	private function get_property_filters( array $args ): array {
		$filters = [];

		if ( isset( $args['where']['isRead'] ) ) {
			$filters[] = [
				'key'   => 'is_read',
				'value' => (bool) $args['where']['isRead'],
			];
		}

		if ( isset( $args['where']['isStarred'] ) ) {
			$filters[] = [
				'key'   => 'is_starred',
				'value' => (bool) $args['where']['isStarred'],
			];
		}

		return $filters;
	}

	/**
	 * Adds 'status' value to search criteria.
	 *
	 * @param array<string,mixed> $search_criteria The search criteria for the entry Ids.
	 *
	 * @return array<string,mixed>
	 */
	private function apply_status_to_search_criteria( array $search_criteria ): array {
		$args = $this->get_args();

		// `statusIn` takes precedence over `status`.
		if ( ! empty( $args['where']['statusIn'] ) ) {
			// Including `ALL` is the same as not filtering by status.
			if ( in_array( EntryStatusEnum::ALL, $args['where']['statusIn'], true ) ) {
				return $search_criteria;
			}

			$search_criteria['status'] = $args['where']['statusIn'];

			return $search_criteria;
		}

		$status = $args['where']['status'] ?? EntryStatusEnum::ACTIVE; // Default to active entries.

		// For all entries, don't add a 'status' value to search criteria.
		if ( EntryStatusEnum::ALL === $status ) {
			return $search_criteria;
		}

		$search_criteria['status'] = sanitize_text_field( $status );

		return $search_criteria;
	}

	/**
	 * Correctly formats the field filters for search criteria.
	 *
	 * @param array<string,mixed>[] $field_filters The field filters.
	 *
	 * @return array{key?:string,operator:string,value:mixed}[]
	 */
	private function format_field_filters( array $field_filters ): array {
		return array_reduce(
			$field_filters,
			function ( $field_filters, $field_filter ) {
				$key      = empty( $field_filter['key'] ) ? 0 : sanitize_text_field( $field_filter['key'] );
				$operator = $field_filter['operator'] ?? FieldFiltersOperatorInputEnum::IN; // Default to "in".
				$value    = $this->get_field_filter_value( $field_filter, $operator );

				// Key should be omitted when searching all of them.
				$field_filters[] = 0 === $key ? compact( 'operator', 'value' ) : compact( 'key', 'operator', 'value' );

				return $field_filters;
			},
			[]
		);
	}

	/**
	 * Gets filter value for each field used in search criteria.
	 *
	 * @param array<string,mixed> $field_filter Field filter.
	 * @param string              $operator     Operator.
	 *
	 * @throws \GraphQL\Error\UserError Field filters must have one value field.
	 *
	 * @return mixed|mixed[]
	 */
	private function get_field_filter_value( array $field_filter, string $operator ) {
		$value_fields = $this->get_field_filter_value_fields( $field_filter );

		if ( 1 !== count( $value_fields ) ) {
			throw new UserError( esc_html__( 'Every field filter must have one value field.', 'wp-graphql-gravity-forms' ) );
		}

		// `sanitize_text_field()` would strip wildcards that look like URL-encoded characters, such as `%de`. GF_Query escapes the values.
		$has_wildcards       = in_array( $operator, [ FieldFiltersOperatorInputEnum::LIKE, FieldFiltersOperatorInputEnum::NOT_LIKE ], true );
		$field_filter_values = array_map( $has_wildcards ? 'strval' : 'sanitize_text_field', $field_filter[ $value_fields[0] ] );

		if ( $this->should_field_filter_be_limited_to_single_value( $operator ) ) {
			if ( 1 !== count( $field_filter_values ) ) {
				throw new UserError(
					// translators: FieldFiltersOperatorInputEnum.
					sprintf( esc_html__( '%s requires passing only a single value. Array passed.', 'wp-graphql-gravity-forms' ), esc_html( $operator ) )
				);
			}

			return $field_filter_values[0] ?? '';
		}

		return $field_filter_values;
	}

	/**
	 * Returns whether field filter should be limited to a single value.
	 *
	 * @param string $operator Operator.
	 */
	private function should_field_filter_be_limited_to_single_value( string $operator ): bool {
		return in_array( $operator, self::OPERATORS_TO_LIMIT, true );
	}

	/**
	 * Get value fields for the field filter.
	 *
	 * @param array<string,mixed> $field_filter Field filter.
	 *
	 * @return mixed[]
	 */
	private function get_field_filter_value_fields( array $field_filter ): array {
		return array_values(
			array_filter(
				[ 'stringValues', 'intValues', 'floatValues', 'boolValues' ],
				static function ( $value_field ) use ( $field_filter ): bool {
					return ! empty( $field_filter[ $value_field ] );
				}
			)
		);
	}

	/**
	 * Prepares the sort argument for the query.
	 *
	 * @param array<string,mixed> $args The GraphQL args.
	 *
	 * @return array<string,mixed>
	 */
	private function prepare_sort( array $args ): array {
		// Set default sort direction.
		$sort = [
			'direction' => 'DESC',
		];

		if ( ! empty( $args['where']['orderby'] ) && is_array( $args['where']['orderby'] ) ) {
			$sort = [
				'key'        => sanitize_text_field( $args['where']['orderby']['field'] ?? '' ),
				'direction'  => $args['where']['orderby']['order'] ?? 'ASC',
				// Gravity Forms checks the field type if it isn't set.
				'is_numeric' => $args['where']['orderby']['isNumeric'] ?? null,
			];
		}

		// Flip the direction on `last` query.
		if ( ! empty( $args['last'] ) ) {
			$sort['direction'] = 'ASC' === $sort['direction'] ? 'DESC' : 'ASC';
		}

		return $sort;
	}

	/**
	 * Prepare paging arguments for the query.
	 *
	 * @param array<string,mixed> $args The GraphQL args.
	 *
	 * @return array{offset:int,page_size:int}
	 *
	 * @throws \GraphQL\Error\UserError When using unsupported pagination.
	 */
	private function prepare_paging( array $args ): array {
		return [
			'offset'    => $this->get_query_offset_index(),
			'page_size' => $this->get_query_amount() + 1, // overfetch for prev/next.
		];
	}
}
