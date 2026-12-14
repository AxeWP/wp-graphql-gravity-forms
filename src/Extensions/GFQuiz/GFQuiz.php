<?php
/**
 * Adds support for GFQuiz.
 *
 * @package WPGraphQL\GF\Extensions\GFQuiz
 * @since   0.10.0
 */

declare( strict_types = 1 );

namespace WPGraphQL\GF\Extensions\GFQuiz;

use GFCommon;
use GF_Field;
use WPGraphQL\AppContext;
use WPGraphQL\GF\Data\Loader\FormsLoader;
use WPGraphQL\GF\Extensions\GFQuiz\Type\Enum;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPInterface;
use WPGraphQL\GF\Extensions\GFQuiz\Type\WPObject;
use WPGraphQL\GF\Model\Form;
use WPGraphQL\GF\Utils\Utils;
use WPGraphQL\GF\Vendor\AxeWP\Common\Contracts\Interfaces\Registrable;

/**
 * Class - GFQuiz
 *
 * @internal
 */
final class GFQuiz implements Registrable {
	/**
	 * Hook extension into plugin.
	 */
	public function register_hooks(): void {
		if ( ! $this->is_gf_quiz_enabled() ) {
			return;
		}

		// Register Enums.
		add_filter( 'graphql_gf_registered_enum_classes', [ $this, 'enums' ] );

		// Register Form Field Settings interfaces.
		add_filter( 'graphql_gf_registered_form_field_setting_classes', [ $this, 'form_field_settings' ] );
		add_filter( 'graphql_gf_registered_form_field_setting_choice_classes', [ $this, 'form_field_setting_choices' ] );

		// Register Objects.
		add_filter( 'graphql_gf_registered_object_classes', [ $this, 'objects' ] );

		// Register Child Field types.
		add_filter( 'graphql_gf_form_field_child_types', [ $this, 'field_child_types' ], 10, 2 );

		// Add quiz to Form Model.
		add_filter( 'graphql_model_prepare_fields', [ $this, 'form_model' ], 10, 3 );
	}

	/**
	 * Returns whether Gravity Forms Quiz is enabled.
	 */
	private function is_gf_quiz_enabled(): bool {
		return class_exists( 'GFQuiz' );
	}

	/**
	 * Whether the current user can view the quiz answers of any form.
	 */
	public static function current_user_can_view_answers(): bool {
		return GFCommon::current_user_can_any( [ 'gravityforms_edit_forms', 'gravityforms_quiz_results', 'gravityforms_view_entries' ] );
	}

	/**
	 * Whether the field shows instant feedback, which sends its correct answer and shown answer explanation to the browser.
	 *
	 * Instant feedback only applies to radio button quiz fields.
	 *
	 * @param \GF_Field             $field   The quiz field.
	 * @param \WPGraphQL\AppContext $context The AppContext.
	 */
	public static function shows_instant_feedback( GF_Field $field, AppContext $context ): bool {
		if ( 'radio' !== $field->get_input_type() ) {
			return false;
		}

		$form = $context->get_loader( FormsLoader::$name )->load( (int) $field->formId );

		return $form instanceof Form && ! empty( $form->form['gravityformsquiz']['instantFeedback'] );
	}

	/**
	 * Register enum classes.
	 *
	 * @internal called by `graphql_gf_registered_enum_classes`
	 *
	 * @param class-string[] $classes .
	 *
	 * @return class-string[]
	 */
	public function enums( array $classes ): array {
		$classes[] = Enum\QuizFieldGradingTypeEnum::class;
		$classes[] = Enum\QuizFieldTypeEnum::class;

		return $classes;
	}

	/**
	 * Registers the mapped list of GF form field settings to their interface classes.
	 *
	 * @internal called by `graphql_gf_registered_form_field_setting_classes`
	 *
	 * @param array<string,class-string> $classes .
	 *
	 * @return array<string,class-string>
	 */
	public function form_field_settings( array $classes ): array {
		$classes['gquiz-setting-choices']                 = WPInterface\FieldSetting\FieldWithQuizChoices::class;
		$classes['gquiz-setting-question']                = WPInterface\FieldSetting\FieldWithQuizQuestion::class;
		$classes['gquiz-setting-randomize-quiz-choices']  = WPInterface\FieldSetting\FieldWithQuizRandomizeQuizChoices::class;
		$classes['gquiz-setting-show-answer-explanation'] = WPInterface\FieldSetting\FieldWithQuizShowAnswerExplanation::class;

		return $classes;
	}

	/**
	 * Registers the mapped list of GF form field settings to their choice interface classes.
	 *
	 * @internal called by `graphql_gf_registered_form_field_setting_choice_classes`
	 *
	 * @param array<string,class-string> $classes .
	 *
	 * @return array<string,class-string>
	 */
	public function form_field_setting_choices( array $classes ): array {
		$classes['gquiz-setting-choices'] = WPInterface\FieldChoiceSetting\ChoiceWithQuizChoices::class;

		return $classes;
	}

	/**
	 * Register object classes.
	 *
	 * @internal called by `graphql_gf_registered_object_classes`
	 *
	 * @param class-string[] $classes .
	 *
	 * @return class-string[]
	 */
	public function objects( array $classes ): array {
		$classes[] = WPObject\Entry\EntryQuizResults::class;
		$classes[] = WPObject\Form\FormQuizGrades::class;
		$classes[] = WPObject\Form\FormQuizConfirmation::class;
		$classes[] = WPObject\Form\FormQuiz::class;
		$classes[] = WPObject\QuizResults\QuizResultsGradeCount::class;
		$classes[] = WPObject\QuizResults\QuizResultsScoreCount::class;
		$classes[] = WPObject\QuizResults\QuizResultsChoiceCount::class;
		$classes[] = WPObject\QuizResults\QuizResultsFieldCount::class;
		$classes[] = WPObject\QuizResults\QuizResults::class;

		return $classes;
	}

	/**
	 * Sets the Form Field child types.
	 *
	 * @internal called by `graphql_gf_form_field_child_types`
	 *
	 * @param array<string,string> $child_types An array of GF_Field::$type => GraphQL type names.
	 * @param string               $field_type  The 'parent' GF_Field type.
	 *
	 * @return array<string,string>
	 */
	public function field_child_types( array $child_types, string $field_type ): array {
		if ( 'quiz' === $field_type ) {
			$prefix = Utils::get_safe_form_field_type_name( $field_type );

			$child_types = [
				'checkbox' => $prefix . 'CheckboxField',
				'radio'    => $prefix . 'RadioField',
				'select'   => $prefix . 'SelectField',
			];
		}

		return $child_types;
	}

	/**
	 * Adds quiz to model
	 *
	 * @internal called by `graphql_model_prepare_fields`
	 *
	 * @param array<string,mixed> $fields .
	 * @param string              $model_name .
	 * @param array<string,mixed> $data .
	 *
	 * @return array<string,mixed>
	 */
	public function form_model( $fields, string $model_name, $data ): array {
		if ( 'FormObject' === $model_name ) {
			$fields['quiz'] = static fn (): ?array => empty( $data['gravityformsquiz'] ) ? null : $data['gravityformsquiz'];
		}

		return $fields;
	}
}
