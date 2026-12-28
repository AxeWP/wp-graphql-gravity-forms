# Changelog

## [0.14.0](https://github.com/AxeWP/wp-graphql-gravity-forms/compare/v0.13.5...v0.14.0) (2026-12-28)


### ⚠ BREAKING CHANGES

* return the `GfPhoneFormat` object from `PhoneField.phoneFormat` ([#641](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/641))
* add radio and checkbox variants and settings to Multiple Choice and Image Choice fields ([#640](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/640))
* submit Credit Card field values ([#636](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/636))
* migrate to axewp-common and the AxeWP plugin scaffold ([#625](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/625))
* drop support for Gravity Forms < 3.0.3 ([#624](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/624))
* bump min PHP 8.2, WordPress 6.9 and WPGraphQL 2.21.1 ([#622](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/622))

### Features

* add `GfSettings.defaultTheme` ([#643](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/643)) ([5afa0af](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/5afa0af8da2124390e18c947aeca94a138494423))
* add `validateGfForm` mutation ([#647](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/647)) ([5afc475](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/5afc47558ec56360d2e6e2a2c099d5447a5d49c8))
* add choice layout settings to choice fields ([#639](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/639)) ([5b0a1de](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/5b0a1deacefa93e890842967ae44f5b0c4044d20))
* add entry notes ([#646](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/646)) ([eff4939](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/eff493978e8c10d2dbdc1c53db5eef51ad59f8af))
* add radio and checkbox variants and settings to Multiple Choice and Image Choice fields ([#640](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/640)) ([e8678ee](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/e8678ee8490829492c783d0aabbb2fdf1d29074f))
* bump min PHP 8.2, WordPress 6.9 and WPGraphQL 2.21.1 ([#622](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/622)) ([5a00fca](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/5a00fca623f6b4b5063363f83759f8b4a46fddc7))
* drop support for Gravity Forms &lt; 3.0.3 ([#624](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/624)) ([3de1abd](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/3de1abd6284ae5559b6cb21d034c6a185649f0c8))
* expose form spam detection settings ([#644](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/644)) ([a7ee095](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/a7ee095a862c1e089104af086091173030f6059f))
* purge cached entry queries with WPGraphQL Smart Cache ([#645](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/645)) ([43b74ea](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/43b74ea975465e9a82b66f5de60f9a8ae4cf1361))
* return the `GfPhoneFormat` object from `PhoneField.phoneFormat` ([#641](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/641)) ([40f7af0](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/40f7af00b8debe498b8577f6762d361243eb9b2a))
* submit Credit Card field values ([#636](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/636)) ([685eecc](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/685eecc5417db3a5f23a610bccddd3e8a7192c46))
* submit Password field values ([#637](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/637)) ([1be9b7c](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/1be9b7cd27033f9135e897db7aff006d7b18f86a))


### Bug Fixes

* allow auto-updates for non-breaking releases ([#635](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/635)) ([f2207d6](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/f2207d6ad9c05eb2b7265ce408aba11cb86698fe))
* build Post Category choices from the categories ([#653](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/653)) ([a166259](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/a166259146ce566a0610be109facd2cb7b0fc7b1))
* entry mutation cleanups ([#663](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/663)) ([4daa589](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/4daa589a7e2106cfa94eba485e35fca84d887154))
* keep the consent text and revision when updating an entry ([#662](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/662)) ([874ff42](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/874ff426143df5e91327a8596c8f1a9256f7f802))
* read Multi Select values of fields saved without an input type ([#652](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/652)) ([e4be7be](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/e4be7bed68e4c2e2fc28fd6a9f9b78622ccf7692))
* resolve form fields saved without an input type ([#650](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/650)) ([f5a8476](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/f5a84766d005ea0fa3ef60517ce3214bc43e0f6a))
* resolve form fields with `node( id: )` and check entry ID types ([#656](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/656)) ([a70ef58](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/a70ef58692d65584824922d61876ef6c2516f2ba))
* save signature images with GF Signature ([#658](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/658)) ([4c57b9c](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/4c57b9c31072ceae0ec70abf18863dbe9c064d13))
* stop changing Gravity Forms' cached fields when modelling them ([#654](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/654)) ([00bcf92](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/00bcf92aeba4c9d9ed7eaeea3d79e918b33f1452))
* submit "all categories" Post Category checkbox fields ([#661](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/661)) ([edd6f24](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/edd6f2483535a20caabb9aeff11684cb64816791))
* submit drafts saved by Gravity Forms ([#665](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/665)) ([dee1594](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/dee1594539a189e4c288394d4aaf51a04f75d1e8))
* submit reCAPTCHA tokens for editor-made fields and expose the site key ([#657](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/657)) ([8a74a28](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/8a74a28d398c7019133793d39908c0d6d1303934))
* validate the "other" choice of Radio fields on entry updates ([#660](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/660)) ([6fa4425](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/6fa4425a69251a18c1f35b53535a90208f306ee2))


### Miscellaneous Chores

* cleanup pr-drafts ([#664](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/664)) ([e31f48b](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/e31f48b33388907ed5778786549429e753fe2c73))
* **deps-dev:** bump axepress/wp-graphql-stubs ([#667](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/667)) ([7e49657](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/7e49657141b6b7fd92a8770e54d51ee13cc3903b))
* **deps:** bump the github-actions-updates group with 2 updates ([#628](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/628)) ([f703fee](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/f703fee0f9bfe0f8e1abe65d895316e6d9e3f81c))
* **deps:** bump the github-actions-updates group with 2 updates ([#666](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/666)) ([a173e27](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/a173e27b4face6b7e9a45a44e9e10c1292c2e0bd))
* **deps:** update yahnis-elsts/plugin-update-checker to v6.0 ([#632](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/632)) ([1159c41](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/1159c41ad4cef8cb4bd85c482d87f6faab4336db))


### Code Refactoring

* migrate to axewp-common and the AxeWP plugin scaffold ([#625](https://github.com/AxeWP/wp-graphql-gravity-forms/issues/625)) ([d17e8c8](https://github.com/AxeWP/wp-graphql-gravity-forms/commit/d17e8c8dc571ad6b916272e3f62d70c433825a92))

## [Unreleased]

- feat!: bump minimum required WordPress version to 6.9, PHP version to 8.2, Gravity Forms to 3.0.3, and WPGraphQL version to 2.21.1.

## [v0.13.5]

This _minor_ release fixes several security issues that exposed restricted form, entry and quiz data to users without the matching Gravity Forms capabilities. It also adds compatibility with Gravity Forms 3.x and WPGraphQL Smart Cache, exposes more form, entry and field settings, and fixes a long list of bugs in entry queries, form submissions and entry updates.

The next release will be a breaking one, and will remove deprecated fields, hooks and PHP APIs.

### Security

- fix: only accept files uploaded with the request in `fileUploadValues` and `imageValues`.
- fix: require the `gravityforms_edit_entries` or `gform_full_access` capability to update entries submitted by guests with `updateGfEntry`. Logged-in users can still update their own entries.
- fix: only allow users with the `gravityforms_edit_entries` or `gform_full_access` capability to set `entryMeta.createdById` to another user in `submitGfForm` and `updateGfDraftEntry`.
- fix: require the `gravityforms_quiz_results`, `gravityforms_view_entries` or `gform_full_access` capability to query `quizResults` on `GfForm.entries`.
- fix: require the `gravityforms_edit_forms` or `gform_full_access` capability to query `GfForm.notifications`, which include email addresses.
- fix: require the `gravityforms_delete_forms` or `gform_full_access` capability to query trashed forms.
- fix: require the `gravityforms_edit_forms`, `gravityforms_view_entries` or `gform_full_access` capability to query inactive forms.
- fix: hide the entries and draft entries of trashed and inactive forms from the users who submitted them, and from anyone with a draft's resume token, unless they can view the form.
- fix: require the `gravityforms_edit_forms`, `gravityforms_quiz_results`, `gravityforms_view_entries` or `gform_full_access` capability to query the `weight` of quiz choices, and the `isCorrect` of quiz choices and `answerExplanation` of quiz fields unless the form shows instant feedback.
- dev: add the `graphql_gf_can_view_form_entries` filter, applied to single entries, entry connections and `quizResults` with the same arguments, and deprecate `graphql_gf_can_view_entries`.

### What's New

- feat: add compatibility with Gravity Forms 3.x.
- feat: support WPGraphQL Smart Cache by tracking the forms in a response, and purging their cached queries when a form changes.
- feat: add `currency` and the payment fields (`paymentAmount`, `paymentDate`, `paymentDateGmt`, `paymentMethod`, `paymentStatus`, `transactionId`, `transactionType`) to `GfSubmittedEntry`. The payment fields require the `gravityforms_view_entries` or `gform_full_access` capability.
- feat: add `GfForm.columnLayout`, `GfForm.validationPlacement` and `FormField.layoutGroupId`.
- feat: add `FormConfirmation.event` and `FormNotification.cc`.
- feat: add `GfSettings.hasBackgroundNotifications` and `GfSettings.isAkismetEnabled`.
- feat: add `textareaHeight` to `TextAreaField`, `PostContentField`, `PostExcerptField` and `PostCustomField`, and deprecate their `size` field. Props @jmotes
- feat: add `ConditionalLogicRule.entryMetaKey` for conditional logic rules that target entry meta.
- feat: add the `statusIn` filter to `gfEntries`, `gfSubmittedEntries` and `GfForm.entries`.
- feat: add the `GREATER_THAN`, `GREATER_THAN_OR_EQUAL`, `LESS_THAN`, `LESS_THAN_OR_EQUAL` and `NOT_LIKE` operators to `FieldFiltersOperatorEnum`.

### Deprecations

- feat: add deprecation notices for functionality removed in Gravity Forms < 3.0.3.
- feat: deprecate `canPrepopulate` and `inputName` on `FileUploadField`, which Gravity Forms no longer supports.
- feat: deprecate `GfSettings.isHtml5Enabled`, which Gravity Forms 2.8+ no longer reads, and `GfSettings.recaptcha`, since Gravity Forms 3.x deprecates its built-in reCAPTCHA in favor of the reCAPTCHA Add-On.
- dev: deprecate the `gfEntry` and `gfForm` AppContext keys, and passing a source other than a `Form` model to `Factory::resolve_form_fields_connection()`. They will be removed in the next breaking release. Use `$source->get_source_entry()` for the entry of a form field, and the `FormsLoader` to load its form by `$source->formId`.
- dev: add `get_type_name()` to the type and mutation classes, and deprecate their static `$type` and `$name` properties.

### Fixes

#### Querying forms and form fields

- fix: resolve Gravity Forms types in `node( id: )` queries
- fix: resolve `quizResults`, `personalData`, `connectedProductField`, `targetPageFormFields` and form field values that depend on the form, such as calculated prices, from their own form when querying multiple forms in the same request.
- fix: return the last forms when querying `gfForms` with both `formIds` and `last`.
- fix: skip `formIds` that do not exist when querying `gfForms`, instead of returning an error.
- fix: skip form fields with unsupported types types in `formFields` and `connectedFormField`.
- fix: prevent errors in queries with fragments on form field types, such as `... on OptionField`, when WPGraphQL's Query Analyzer is enabled. WPGraphQL Smart Cache enables it on every site.
- fix: return form and entry values unchanged on older WPGraphQL versions
- fix: add the missing `FormPageProgressStyleEnum` (`GRAY`, `SPRING`, `BLUES`, `RAINBOW`), `FormFieldSubLabelPlacementEnum` (`HIDDEN`) and `PhoneFieldFormatEnum` (`FORMATTED`) values, and deprecate `FormPageProgressStyleEnum.GREY` in favor of `GRAY`.
- fix: return `null` instead of an error for unsupported rule operators, custom phone format types, and the `fieldId` of conditional logic rules that target entry meta. Unsupported operators and formats log a `graphql_debug()` message with the filter to use to support them.
- fix: support the `greater_than` and `less_than` aliases in conditional logic and notification routing rules.
- fix: return the correct `isIdentificationField`, `maxFileSize` and `allowedExtensions` for form fields, and `hasChoiceValue` for the inputs of Name fields.
- fix: resolve the `inputs` of Multiple Choice and Image Choice fields with checkboxes.
- fix: resolve `TextAreaField.size` from the Gravity Forms 3 `textareaHeight`. H/t @jmotes, @rickey29
- fix: add `hasAutocomplete` and `autocompleteAttribute` to `WebsiteField` on Gravity Forms < 2.9.7.
- fix: return `null` for a confirmation `page` if none is set, for an empty `saveAndContinue.buttonText`, and for `identificationFieldDatabaseId` if entries are identified by the user.
- fix: prevent an undefined array key warning for confirmations without a `pageId`.
- fix: respect `gform_disable_css` in `hasDefaultCss`.
- fix: match GFFormDisplay::validate_form_schedule() logic when parsing scheduled dates.
- fix: pass all the arguments to the `gform_pre_render` filter.

#### Querying entries

- fix: let users view the entries they submitted.
- fix: resolve the form fields, values and order summary of each entry when querying multiple entries in the same request, including entries from different forms.
- fix: return the correct entries when switching between forward and backward pagination, and when using `after` without `first`.
- fix: sort entries by the `orderby.field` connection arg, instead of always by ID.
- fix: return entries of every status when filtering entries by `status: ALL`.
- fix: apply `fieldFiltersMode: ANY` only to the `fieldFilters`, and not to `isRead` and `isStarred`.
- fix: respect the values of `IN` and `NOT_IN` field filters on Number fields.
- fix: preserve `%` wildcards in `LIKE` field filters when they are followed by characters that look URL-encoded, such as `%default%`.
- fix: return an error when querying `gfEntries` with an unsupported `entryType`, instead of ignoring it.
- fix: return the `createdById` of draft entries, and `null` for the creator of guest drafts.
- fix: return `0` instead of `null` for form field values, and instead of `1` for the product `quantity`.
- fix: return `null` for the `productValues` of product choice fields without a selection, and keep the submitted product if its choice was removed from the form.
- fix: return the quiz results of entries, the `weight` of quiz choices and the `formField` of quiz `fieldCounts`. Weighted entry scores are rounded, since `score` is an `Int`.
- fix: keep the decimals of weighted scores in the `sum`, `averageScore` and `averagePercentage` of form quiz results.

#### Submitting forms and updating entries

- fix: accept global form IDs in `submitGfForm`.
- fix: accept honeypot values in the `submitGfForm` mutation, and pass them to Gravity Forms for validation. H/t @ajoliveau
- fix: ignore the `entryMeta.ip` of `submitGfForm` if the form is set not to save IP addresses.
- fix: keep the `ip`, `sourceUrl` and `userAgent` saved to a draft when submitting it, instead of those of the GraphQL request. The `ip` isn't kept if the form is set not to save IP addresses.
- fix: save the `entryMeta.dateCreatedGmt` of `updateGfDraftEntry`.
- fix: ensure draft currency is a string.
- fix: clear the uploaded files and validation results of a mutation before the next mutation in the same request.
- fix: allow `updateGfEntry` to update only the entry meta.
- fix: change entry status in `updateGfEntry` through `GFAPI::update_entry_property()`
- fix: only update the post linked to an entry when `updateGfEntry` changes its post fields, and keep its status, date and other content. Entries without a post no longer get a new one.
- fix: validate `confirmationValue` on Email fields.
- fix: allow submitting US and Canadian Address fields without a `country` on Gravity Forms 3.x.
- fix: support the Address country codes stored by Gravity Forms 3.0.3+ when reading and submitting `addressValues`.
- fix: parse product and choice `price`s with the currency format, so decimal commas and negative prices are supported.
- fix: use the price of the selected choice when submitting Checkbox fields with prices.
- fix: accept blank values on optional Select and Radio fields with prices.
- fix: accept values in the number format of the field (e.g. `1.234,5`) when updating Number fields.
- fix: pass form and entry IDs to WPGatsby as integers to prevent form submission errors.

#### File uploads

- fix: allow `multipart/form-data` requests on WPGraphQL 2.5.4+ when WPGraphQL Upload is active.
- fix: accept an empty list of `fileUploadValues` on optional single File Upload fields.
- fix: return a readable error when an uploaded file is missing from the server. H/t @aku-benj, @mohanrajr18.
- fix: sanitize uploaded file names on Gravity Forms < 2.9.18.
- fix: preserve non-Latin characters in the names of uploaded files.
- fix: keep the existing signature file when `updateGfEntry` or `updateGfDraftEntry` fails validation.
- fix: delete the previous files when `updateGfEntry` replaces or removes the files of a Post Image or File Upload field, unless another entry uses them.

### Behind the Scenes

- dev: add `FormField::get_source_entry()` and `FormField::with_entry()` to get and set the entry a form field resolves its values from, and an `$entry` argument to `Factory::resolve_form_fields_connection()`.
- docs: fix invalid GraphQL examples and incorrect names, and document a workaround for empty `formFields` in Gatsby.
- docs: correct the default value in the `shouldValidate` description of `updateGfEntry` and `updateGfDraftEntry`.
- chore: align tooling configs with @axewp/plugin-infra.
- chore: update tested WordPress version to 7.2, and tested WPGraphQL version to 2.30.0.
- ci: adopt @axewp/plugin-infra GitHub workflow conventions.
- tests: migrate tests from Codeception to PHPUnit.

## [v0.13.4]

This _minor_ release adds support for filtering entries by `isRead` and `isStarred` statuses, improves handling of `AddressField` default values, and deprecates the `PhoneField.phoneFormat` field in favor of `PhoneField.phoneFormatType` (with a new `GfPhoneFormat` type incoming).

> [!IMPORTANT]
> `GfFieldWithAddressSetting.defaultState` and changed type from `AddressFieldProvinceEnum` to `AddressFieldStateEnum`.
> While this is technically a breaking schema change, we're treating it as a bugfix, since trying to get US State values coerced into a Canadian Province would have caused users any users who had adopted this approach fatal errors.

- feat: Deprecate `PhoneField.phoneFormat` in favor of `PhoneField.phoneFormatType`, and add new `GfPhoneFormat` type.  Props @chetanupare, @justlevine.
- feat: Add support for filtering entries by `isRead` and `isStarred` statuses.
- fix: Correctly resolve `AddressField.defaultState`, `AddressField.defaultProvince` based on the `addressType`. H/t @byanko-bot
- fix: Set the default `AddressField.inputs.label` for the State/Province and Zip/Postal inputs based on the `addressType`. H/t @byanko-bot
- chore: Update Composer and NPM deps.
- tests: Improve cleanup and factory instantiation for better local isolation.
- tests: Backfill tests for Entry connection args.

## [v0.13.3]

This _minor_ release improves compatibility with WPGraphQL v2.6.0, Gravity Forms v2.9.x, WordPress 6.9, and PHP 8.4. Additionally, we've migrated our development and testing environment to use `@wordpress/env` (`wp-env`), integrated Prettier and `@wordpress/scripts` for codebase management, and made some bug fixes and performance improvements.

- feat: Refactor File Upload handling for Gravity Forms 2.8.6+ compatibility.
- perf: Add support for AppContext::get() and ::set() in WPGraphQL v2.3.8+.
- perf: migrate DataLoader registration to use lazy-loaded `graphql_data_loader_classes` filter. H/t @bpkennedy
- fix: cleanup activation lifecycle.
- fix: Prevent duplicate file counts for Single File Upload fields. Props @Gytjarek
- chore: Update Composer dependencies.
- dev: Integrated Prettier and `@wordpress/scripts` for standardized codebase management.
- dev: Migrate development and testing environment to `@wordpress/env` (`wp-env`), and update scaffolding for best practices.
- ci: Cleanup and optimize GitHub workflows.
- ci: Test compatibility against PHP 8.4.
- ci: Test compatibility against WPGraphQL v2.6.0 and WordPress 6.9.

## [v0.13.2]

This _minor_ release adds support for WPGraphQL v2.3.3, including lazy-loaded descriptions for GraphQL types which should result in significant performance improvements when querying the schema, especially for i18n users.

- dev: Add support for lazy-loaded descriptions.
- ci: Test compatibility against WPGraphQL v2.3.3.
- chore: Update Composer dependencies, and remediate PHPCS/PHPStan issues.

## [v0.13.1]

This _minor_ release tests compatibility against WordPress 6.8.x and WPGraphQL 1.31.x.

> **NOTE**:
> Technically, this release is compatible with WPGraphQL v2.x except for a regression when Type Tracking is enabled. Once https://github.com/wp-graphql/wp-graphql/issues/3341 is resolved, we will bump the WPGraphQL tested headers to v2.x

- ci: Test compatibility against WP 6.8.x and WPGraphQL 1.31.x
- chore: Update Composer dependencies, and remediate PHPCS/PHPStan issues.
- tests: Fix Composer-dev namespace for tests.

## [v0.13.0.1]

This _patch_ release fixes compatibility with Composer-based WordPress installations, and a few minor issues introduced in the previous release.

- fix: Check if classes are loaded by a different autoloader before attempting to autoload them. H/t @cvanh
- fix: Return `wp_max_upload_size()` instead of `null` if `GfFieldWithFileSizeSetting.maxFileSize` is `null`. H/t @Gytjarek
- fix: Fix typo in Autoloader release URL.
- fix: Ensure a valid source ID exists before attempting to resolve a `connectedFormField`.
- ci: Test compatibility against WP 6.6.
- ci: Replace calls to `docker-compose` with `docker compose`.

## v0.13.0

**:warning: This release contains multiple breaking changes.**

This _major_ release leverages new WPGraphQL v1.26 features to enhance our schema and resolvers. The `FormsConnectionResolver` and `EntriesConnectionResolver` have been refactored to take advantage of upstream API changes, and a new `FormField` model, `Dataloader`, and `ConnectionResolver` is used to boost performance and flexibility. The schema DX by narrowing down types from their interfaces, we've adding other new features, bug fixes, and code quality improvements.

In this release, we've also removed the `vendor` directory from the GitHub repository. If you have been downloading the plugin's source code instead of the release zip, you will need to run `composer install` to install the required dependencies.

**Note:** As a result of these changes, the following minimum versions have been bumped:
- WPGraphQL: v1.26.0
- WordPress: v6.0.0
- Gravity Forms: v2.7.0

### What's New:

- We've added support for the Gravity Forms Block when using WPGraphQL Content Blocks, by exposing the `GfForm` on the `GravityformsFormAttributes.form` field.

- We've implemented a complete `Model`->`Dataloader`->`ConnectionResolver` pattern for Form Fields. As a result resolving form field data is significantly more performant and flexible, and our FormField connections are fully Relay compliant.
  - **🚨 Breaking**: The deprecated (int) `FormField.id` has been reinstated as a relay-compliant `ID`. If you are still using `id` as the integer database ID, you will need to update your queries to use `FormField.databaseId`.
  - **🚨 Breaking**: Form Field resolvers now return a `FormField` model instead of the underlying form. While you can update your custom resolvers to access the underlying form via `$source->gfForm`, it's recommended to rely on the `Model`'s fields for better performance and reliability.
  - Thanks to the new dataloader, we can now more easily and scalably resolve `FormField`s in more places in the schema. In this release we have:
    - Added the `FieldError.connectedFormField` field.
    - Deprecated (int) `GfFieldWithProductFieldSetting.productField` in favor of `.connectedProductField`.
    - Updated our existing `.connectedFormField`s across the schema to use the new Dataloader.
    - Exposed `SubmitGfFormPayload.targetPageFormFields` to help with multi-page form support. See notes below for more information.

- **🚨 Breaking**: We've improved the DX for `FormField.choices` and `.inputs` by narrowing down the field definitions on the implementing Types. For example, instead of `CheckboxField.choices` resolving to a generic `GfFieldChoice` interface, it now resolves directly to `CheckboxFieldChoice.

   **Note**: If your queries are checking for "impossible" interfaces, (e.g. `... on ListFieldChoice` on a `CheckboxField.choices` query), you will need to update your queries. A full list of breaking schema changes can be found below.


- We've improved the DX and handling of multi-page forms:
  - **🚨 Breaking**: `PageField`s are now paginated to be at the _bottom of the previous page_, instead of at the top of the following page. H/t @SamuelHadsall.

     **Note**: If you are currently working around the old pagination on your frontend (e.g. over-fetching and post-processing your `formFields`), you may need to update your code.

  - We've added `targetPageNumber` and `targetPageFormFields` to the `SubmitGfFormPayload` to help with multi-page form support, allowing you to fetch, submit, and validate a single page at a time before navigating to the next page. Check out the updated docs for more information and usage.

-  **🚨 Breaking**: We've refactored the `EntriesConnectionResolver` and `FormsConnectionResolver` classes to use the new API methods available as of WPGraphQL v1.26.0, leading to improved performance and reliability.

   **Note**: If you are extending these classes in your custom code, you will need to update your code to match the new method signatures.

- **🚨 Breaking**: We've removed the following _deprecated_ code. If you are still referencing these in your GraphQL queries or custom PHP, you will need to update your code:
  - Deprecated GraphQL fields: `FormsConnectionOrderbyInput.field`, `GfFieldWithDisableQuantitySetting.isQuantityDisabled`. `GfSubmittedEntry.entryId`. `GfForm.button`, `gfForm.entryId`, `gfForm.lastPageButton`.
  - Deprecated hooks: `graphql_gf_form_modeled_data_experimental`, `graphql_gf_form_field_setting_properties`, `graphql_gf_form_field_value_properties`.
  - Deprecated helper methods: `GFUtils::handle_file_upload()`.

### Breaking Schema Changes
- Field `FormField.id` changed type from `Int!` to `ID!`
- Field `{$TYPE}Field.inputs` changed type from `[GfFieldInput]` to `[{$TYPE}InputProperty]`
- Field `{$TYPE}Field.choices` changed type from `[GfFieldChoice]` to `[{$TYPE}FieldChoice]`
- Field `values` (deprecated) was removed from object type `FileUploadField`
- Input field `field` (deprecated) was removed from input object type `FormsConnectionOrderbyInput`
- Field `isQuantityDisabled` (deprecated) was removed from interface `GfFieldWithDisableQuantitySetting`
- Field `button` (deprecated) was removed from object type `GfForm`
- Field `formId` (deprecated) was removed from object type `GfForm`
- Field `lastPageButton` (deprecated) was removed from object type `GfForm`
- Field `entryId` (deprecated) was removed from object type `GfSubmittedEntry`

### Fixes
- fix: Add missing descriptions to various GraphQL types.
- fix: Check for Submission Confirmation url before attempting to get the associated post ID.
- fix: Flush static Gravity Forms state between multiple calls to `GFUtils::submit_form()`.
- fix: Handle `RadioField` submission values when using a custom "other" choice. H/t @Gytjarek .

### Behind the Scenes
- dev: Add new `graphql_gf_activate` and `graphql_gf_deactivate` actions.
- dev: Deprecate `FieldValues::is_field_and_entry()` and remove internal usage.
- dev: Remove `vendor` directory from the GitHub repository, and improve plugin initialization and autoload handling.
- dev: use `WP_Filesystem` to handle Signature field uploads.
- chore: Declare `strict_types` in all PHP files, add type hints to all iterable types. and fix exposed type errors.
- chore: Update Composer dev-dependencies and fix test compatibility with `wp-graphql-test-case` v3.0.x.
- chore: Update PHP interfaces and Abstract classes with better type hints.
- chore!: Bump minimum Gravity Forms version to v2.7.0.
- chore!: Bump minimum WordPress version to v6.0.0.
- chore!: Bump minimum WPGraphQL version to v1.26.0.
- tests: Add test for `GFUtils::get_last_form_page()`.


## v0.12.6.1

This _patch_ release fixes the version number in the plugin header, which was incorrectly set to `0.12.5` instead of `0.12.6`.

- fix: Correct version number in plugin header.

## v0.12.6

This _minor_ release adds explicit support for PHP 8.2 and WordPress 6.5 - including the new Plugin Dependency header. Additionally, we've updated the Composer dependencies, and improved code quality and type safety.

- feat: Add plugin dependency header.
- chore: Update Composer deps and lint.
- chore: Lock WPBrowser to <3.5.0 to prevent conflicts with Codeception.
- chore: Implement strict PHPStan rules and fix resulting issues.
- chore: Add traversable type hints throughout the codebase.
- tests: Lint tests.
- ci: Update GitHub Actions to latest versions.
- ci: Test plugin compatibility with WordPress 6.5.0.
- ci: Test plugin compatibility with PHP 8.2.

## v0.12.5

This _minor_ release fixes a bug where `EmailField.inputs` were returning `null` when Email Confirmation is disabled and an issue where `formFields` were not being correctly filtered by their `where` args. We've also updated the Composer dependencies, did some code linting, and tested compatibility against WordPress 6.4.x.

- fix: Ensure `EmailField` inputs are hydrated when Email Confirmation is disabled. H/t @gytjarek.
- fix: Correctly use filtered form fields when preparing the connection data. H/t @samuelhadsall.
- chore: Update `yahnis-elsts/plugin-update-checker` to v5.3.
- chore: Update `axepress/wp-graphql-cs` to v2.0.0-beta.2 and fix resulting issues.
- chore: Update Composer dev deps.
- ci: Test compatibility with WordPress 6.4.x
- docs: Add docs on troubleshooting i18n issues. H/t @dev-ditrict-web.

## v0.12.4

This _minor_ release fixes a bug where updating the plugin via the WordPress backend would fail due to changes to GitHub's API.

**Note**: Users relying on WordPress's built-in plugin update mechanism will need to update manually to this version by downloading the release zip.

- fix: Fix installation errors when upgrading plugin via the WordPress backend. H/t @shaderpixel.
- chore: Update `yahnis-elsts/plugin-update-checker` to v5.2.
- ci: Include top-level plugin folder in release zip.

## v0.12.3

This _minor_ release fixes a few bugs when resolving `GfEntry` data, and addresses some code smells from the updated WPGraphQL Coding Standards. We're also now testing the plugin against WordPress 6.3 and PHP 8.1.

- fix: Check if entries exist before resolving the connection `count`.
- fix: Improve type checks when calculating the `QuizResults` data.
- fix: Pass the entry array to the `QuizResults` resolver.
- chore: Fix Composer PHP version constraints and rebuild lockfile. Thanks @szepeviktor!
- chore: Update WPGraphQL Coding Standards to 2.0.0-beta.1 and fix resulting issues.
- chore: Update Composer dev-deps.
- chore: Update links to repo and README.
- tests: Set `WPLoader.loadOnly` to true for acceptance suite. Thanks @lucatume!
- ci: Fix GitHub Action workflows by locking MariaDB version to v10.
- ci: Test against WordPress 6.3 and PHP 8.1

## v0.12.2

This _minor_ release expands the ability to use database and global IDs interchangeably in more connections. We also now prime the `GFFormsLoader` dataloader, reducing the number of database queries and improving performance.

We've also implemented the new WPGraphQL Coding Standards ruleset for `PHP_CodeSniffer`. While many of the (over 1000+) addressed sniffs are cosmetic, numerous smells regarding performance, type safety, sanitization, and 3rd-party interoperability have been fixed as well.

- dev: Refactor database ID resolution when the GraphQL `ID` type is indeterminate. Note: The following input args now work with both database and global IDs: `GfEntriesConnectionWhereArgs.formIds`, `GfFormsConnectionWhereArgs.formIds`.
- dev: Remove usage of deprecated `WPGraphQL\Data\DataSource::resolve_post_object()` method.
- dev: Prime the GfForm dataloader when querying form connections, to prevent unnecessary database queries.
- chore: Implement `axepress/wp-graphql-cs` PHP_Codesniffer ruleset, and fix all resulting issues.
- docs: Add missing documentation regarding using `productValues` input when submitting forms.

## v0.12.1 - Bug fix

This _minor_ release fixes an issue where certain complex Field Input and Field Choice types would try to implement a non-existent parent interface, causing GraphQL debug messages to be returned in the response.

- fix: Use local store for `FieldInputRegistry` and `FieldChoiceRegistry` to prevent the registration of duplicate/nonexistent types.
- chore: Update Composer dev deps.
- test: Ensure no `extensions['debug']` messages are returned when querying FormFields.
- ci: Test against WordPress 6.2
- ci: Ignore `graphql-schema-linter` error for `FormFieldConnection.pageInfo` missing a description. This will be reverted once FormFieldConnection is refactored to be a Relay-compatible.

## v0.12.0 - Form Field Interfaces and Pricing Fields

**:warning: This release contains multiple breaking changes.**

This _major_ release refactors the way Gravity Forms fields are registered in GraphQL, by using GraphQL interfaces derived from the Forms Field Settings to register the fields, choices, and inputs tp the type. This allows for more flexibility in how fields are registered and consumed, and for DRYer GraphQL queries and frontend components.

This release also adds explicit support for Pricing Fields. Specifically, we've added support for the `Option`, `Product`, `Quantity`, `Shipping`, and `Total` fields, and the `orderSummary` field on `GfEntry`.

Lastly, we've exposed the `connectedChoice` and `connectedInput` fields on `CheckboxFieldValue` objects, added some additional test coverage, and squashed a few bugs along the way.

**Note**: The minimum version of WPGraphQL has been bumped to v1.9.0.

### What's New

* **🚨 Breaking**: We've refactored the way Gravity Forms fields are registered in GraphQL, by using GraphQL interfaces derived from the Gravity Forms Field Settings. **Note**: This is a breaking change, and will require you to update your GraphQL queries for `formField.choices` and `formField.inputs` to use the new `FormFieldChoice` and `FormFieldInput` interfaces, respectively.
* We've added explicit support for the `Option`, `Product`, `Quantity`, `Shipping`, and `Total` Gravity Forms fields.
* We've added the new `orderSummary` field to `GfEntry` objects, which contains all the order details for the form submission.
* We've exposed the `connectedChoice` and `connectedInput` fields to `CheckboxFieldValue` objects, to make it easier to access specific values of the selected choices and inputs without hacky workarounds.
* We've _deprecated_ the `FormField.id` field in favor of `FormField.databaseId`, which is more consistent with WPGraphQL's naming conventions. **Note**: `FormField.id` will change its type to a global (Relay) ID in an upcoming release.

### **🚨 Breaking** Schema Changes

* Field `AddressField.defaultProvince` changed type from String to `AddressFieldProvinceEnum`.
* Field `AddressField.defaultState` changed type from String to `AddressFieldProvinceEnum`.
* All `{FieldType}.inputs` fields changed type from `[AddressInputProperty]` to `[GfFieldInput]`.
* Field `{FieldType}.choices` changed type from `[ChainedSelectFieldChoice]` to `[GfFieldChoice]`.
* Enum value `SUBMIT` was removed from enum `FormFieldTypeEnum`.
* **🚨 Breaking**: `PostCategoryFieldChoice` kind changed from `ObjectTypeDefinition` to `InterfaceTypeDefinition`.
* Type `PostCategoryInputProperty` was removed.
* Type `PostCustomInputProperty` was removed.
* Type `PostTagsInputProperty` was removed.
* `QuizFieldChoice` kind changed from `ObjectTypeDefinition` to InterfaceTypeDefinition.
* Type `QuizInputProperty` was removed.
* Type `SubmitField` was removed.

### Fixes

- fix: Ensure latest mutation input data is used to prepare the field values on update mutations.
- fix: Check for falsy `personalData` when resolving the form model.

### Misc

- feat: Deprecate `FormsConnectionOrderbyInput.field` in favor of `FormsConnectionOrderbyInput.column`

### Behind the Scenes

- feat!: Update minimum required WPGraphQL version to v1.9.0.
- dev!: Move `TypeRegistry` classes to `WPGraphQL\GF\Registry` namespace.
- dev!: Register each GraphQL type on its own `add_action()` call.
- dev!: Remove nullable `$type_registry` param from `Registrable::register()` interface method.
- dev!: Remove the `$type_registry` param from the `graphql_gf_after_register_types` and `graphql_gf_before_register_types` actions.
- dev!: Remove the `PropertyMapper`, `ChoiceMapper`, `InputMapper`, and `FieldProperties` PHP classes in favor of the `FormFieldRegistry`, `FieldInputRegistry` and `FieldChoiceRegistry` classes.
- dev!: Check if plugin dependencies meet the minimum version requirements.
- dev: Add following actions: `graphql_gf_after_register_form_field`, `graphql_gf_after_register_form_field_object`.
- dev: Add the following filters: 
`graphql_gf_form_field_settings_with_inputs`
`graphql_gf_form_field_settings_with_choices`
`graphql_gf_form_field_setting_choice_fields`, `graphql_gf_form_field_setting_input_fields`, `graphql_gf_registered_form_field_setting_classes`, `graphql_gf_registered_form_field_setting_choice_classes`, `graphql_gf_registered_form_field_setting_input_classes`.
- dev: Deprecate the `graphql_gf_form_field_setting_properties` filter in favor of `graphql_gf_form_field_setting_fields`.
- dev: Deprecate the `graphql_gf_form_field_value_properties` filter in favor of `graphql_gf_form_field_value_fields`.
- chore: Refactor `FormsConnectionResolver` to use new `AbstractConnectionResolver` methods.
- chore: Add `automattic/vipcs` Code Standard ruleset.
- ci: Update GitHub Action versions used in workflows to latest.
- ci: Update Node version to 16+.
- ci: Run actions on organization repository.
- ci: Add coverage to Code Climate.
- ci: Set config to skip GF Setup screen.
- tests: Rename FormFieldTestCase test methods for specificity.
- tests: Format and harden.
- tests: Add tests for `submitGfForm` mutation.
- docs: replace `formId` with `id` in `submitGfForm` examples. Props: @mosesintech

## v0.11.11 - Bugfix

This _minor_ release fixes a bug where the `ip` field on `GfEntry` was not being properly stored when submitting a form.

- fix: Properly store provided IP when submitting an entry. Thanks @marcusforsberg !
- chore: Update composer deps.

## v0.11.10 - Gravity Forms v2.6.8+ Compatibility

This _minor_ release adds compatibility for Gravity Forms v2.6.8+ by refactoring the internal logic used for uploading files to use native Gravity Forms methods whenever possible.

- fix: Refactor File Upload logic for compatibility with Gravity Forms 2.6.8+.
- chore: Update composer deps.

## v0.11.9 - WPGraphQL v1.13.x Compatibility

This _minor_ release adds compatibility for WPGraphQL v1.13.x, by removing the new `Connection`, `Edge`, and `OneToOneConnection` interfaces from the `FormField` connections. This is a temporary fix, and will be reverted in a future release.

- fix: remove incompatible interfaces from `FormField` connections.
- fix: remove redundant `There was an error while processing the form.` prologue from submission `UserError`s.
- chore: update Composer deps.
- chore: fix PHPStan issues surfaced by new Composer deps.

## v0.11.8 - Bugfix

This _minor_ release fixes an issue where querying for `NumberField.calculationRounding` would sometimes throw an error when `Rounding` is set to `Do not round`.
- fix: explicitly set `calculationRounding` to `null` when rounding is disabled.
- chore: update Composer deps.

## v0.11.7 - Bugfix

This _minor_ release fixes an issue with the GraphQL dataloader storing the GF form, instead of the 'prerendered' version used by many 3rd-party plugins. It also fixes `FormQuiz` GraphQL fields from resolving if they are not associated with the current `gradingType` (e.g. `passPercent` on a `LETTER` grade ).

- fix: Run `gform_pre_render` on Form objects before they are stored in the DataLoader.
- fix: FormQuiz fields should return null is not associated with current `gradingType`.
- chore: Update Composer deps.

## v0.11.6 - Bugfix

This _minor_ release fixes a bug where the resolver for `FormField.choices` wasn't always correctly parsing and passing the data, causing GraphQL fields on Quiz and Chained Select choices to return incorrect values.

- fix: `FormField.choices` doesn't always resolve values correctly.
- chore: replace abandoned `poolshark/wp-graphql-stubs` Composer dependency with `axewp/wp-graphql-stubs`.

## v0.11.5 - Quiz Setting Bugfixes

This _minor_ release fixes a bug where `gfForm.quiz` data was not resolving, as well as GraphQL types for `FormQuizConfirmation` fields.

**Note**: This release is _technically_ a breaking schema change, however since those fields are entirely unusable with their current type definitions, we don't expect this have any negative impact on users when upgrading.

- (#314) fix!: Change GraphQL field `FormQuizConfirmation.isAutoformatted` from type `String` to type `Boolean`.
- (#314) fix!: Change GraphQL field `FormQuizConfirmation.message` from type `Int` to type `String`.
- (#314) fix: Fix resolver for `GfForm.quiz` returning empty data.
- (#314) test: Add basic WPUnit tests for `GfForm.quiz` data.
- (#315) test: Fix `FormConnectionQueriesTest` classname corrupted after backporting from v0.11.4

## v0.11.4

This _minor_ release fixes a bug where `gfForm.entries` would return entries from _all_ forms, among other things.

- (#291) feat: Update `plugin-update-checker` to `v4.13` and enable use of local assets on Dashboard screen.
- (#307) fix: ensure form->entry connections only return entries on that form.
- (#307) fix: change `formIds` input description to clarify that it (currently) only accepts database IDs.
- (#304) chore: update Composer deps.
- (#307) test: ensure `$_gf_state` is reset between tests.
- (#307) test: add some extra WPUnit tests for form/entry connection where args.

## v0.11.3 - WPGraphQL v1.9.0 Compatibility

This _minor_ release fixes a bug where `gfEntries.pageInfo` fields would have incorrect data after upgrading to WPGraphQL v1.9.0.

**Note:** As a result of [WPGraphQL v1.9.0](https://github.com/wp-graphql/wp-graphql/releases/tag/v1.9.0), the *order* of items returned when using backwards pagination (e.g. `last:5`) is now reversed and identical to the order of items returned when using forward pagination, as per the [GraphQL Relay spec](https://relay.dev/graphql/connections.htm#sec-Edge-order).

- fix: Refactor `EntriesConnectionResolver` to support WPGraphQL v1.9.0.
- test: refactor `gfForms` and `gfEntries` pagination tests.

## v0.11.2 - Build Scripts, Confirmations, & DataLoaders

This _minor_ release fixes a bug where querying for a non-existent Form/Entry id would throw an error instead of returning `null`.

We also added some new GraphQL fields and connections to the `FormConfirmation` and `SubmissionConfirmation` types, and made some under-the-hood improvements to both the code and our build scripts.

- feat: Add `isAutoformatted` to the `FormConfirmation` object.
- feat: Add `Page` connection to the `FormConfirmation` object. (h/t @robmarshall )
- feat: Add `pageId` and `queryString` fields and `Page` connection to the `SubmissionConfirmation` object.
- fix: Ensure DataLoader keys return null on non-existent objects, instead of throwing errors. (h/t 6x x6 and Jonathan Ng )
- dev: Fix return type for `Utils::get_possible_form_field_child_types()`.
- dev: Refactor ignored Gravity Forms settings to `FormFields::ignored_gf_settings()`.
- dev: Ensure composer deps are built for PHP 7.4.
- chore: Update Composer deps.
- docs: Add usage example for file uploads.
- ci: Various improvements to workflows.

## v0.11.1.1 - Hotfix
This _hotfix_ release fixes issues with the Github Updater attempting to install plugin updates from the wrong release asset.

- fix: ensure results of graphql_gf_update_repo_url are always trailing-slashed.
- chore: add Composer command for generating plugin .zip
- chore: add Github Action for adding plugin .zip to release.

## v0.11.1 - reCAPTCHA Settings & Submission Confirmations

This _minor_ release adds the reCaptcha V2 `type` and `publicKey` to `gfSettings.recaptcha`, the validated `confirmation` response to form submission mutation payloads, and fixes a handful of bugs.

- feat: Add `recaptcha` settings to `GFSettings` GraphQL object.
- feat: Add `SubmissionConfirmation` object to `submitGfForm` and `submitGfDraftEntry` mutation responses. Props: @KoduVaal
- fix: `isActive` should default to true for new Confirmations / Notifications.
- fix: Correctly resolve the `rangeMin` and `rangeMax` GraphQL fields on `NumberField`. (h/t @natac13 )
- fix: Ensure GF Action Monitor setting keys are populated.
- fix: Ensure `checkboxValues` load the Post Category choices before attempting to process.
- fix: Prevent reprocessing the `imageValueInput.url` when updating `PostImage` field values.
- tests: Fix broken test asserts exposed by PHPUnit v9 + WPGraphQL Test Case v2.3
- tests: Use `gravityformscli` for installing GF plugins in test envs.
- chore: Upgrade composer deps

## v0.11.0 - reCAPTCHA Validation, Plugin Updates, and GF 2.6 Support

**:warning: This release contains breaking changes.**

This _major_ release adds support for server-side captcha validation, plugin updates from the WordPress backend, and new features from Gravity Forms v2.6. We've also refactored the internal file upload mechanism to better integrate with GF's form submission lifecycle, leading to more reliable (and in some cases, more performant) results.

Lastly, we fixed the GraphQL type names on some of the Product and Shipping fields, so we can hopefully add mutation support in future minor releases (and not break back-compat).

**Note**: The minimum version of WPGraphQL has been bumped to v1.7.0.

### What's new
* **🚨 Breaking**: We've added support for server-side captcha validation with reCAPTCHA. **Note**: If you are already using captcha fields in your form, you will need to modify your code to to pass the validation token to `fieldValues`.
* **🚨 Breaking**: The `button` field on `GfForm` has been _deprecated_ in favor of `form.submitButton`. Both now use the new `FormSubmitButton` GraphQL type (instead of the old `FormButton`), which adds support for `layoutGridColumnSpan`, `location` and `width` properties added in GF v2.6.
* We've added support for plugin updates on the WordPress backend. A warning is displayed along with the update notice when upgrading to a version with possible breaking changes (e.g. v0.**X**.y ).
* We've added a new `FileUploadValues` GraphQL type to the `FileUploadField` which includes the `basePath`, `baseUrl`, and `filename` fields in addition to the existing `url`. These fields have also been added to `ImageFieldValues`.

### Behind the scenes
* Added the `graphql_gf_update_repo_url` filter to control the source of the Update Checker.
* Reworked the logic handling file uploads to use the native GF form submission lifecycle whenever possible.

### Misc
* chore!: The minimum version of WPGraphQL is now v1.7.0.
* fix!: The `ProductHiddenProductField`, `ProductSingleProductField`, and `ShippingSingleShippingField` have been renamed to `ProductHiddenField`, `ProductSingleField`, and `ShippingSingleField`, respectively, in line with other child fields.
* fix: Don't hide the `CALCULATION`, `HIDDENPRODUCT`, `SINGLEPRODUCT` and `SINGLESHIPPING` values from the `FormFieldTypeEnum`.
* fix: Resolve `FormQuiz` data using the unmodeled `form` data instead of the `FormObject` model.
* dev: The `lastPageButton` field on `GFForm` has been _deprecated_ in favor of `form.pagination.lastPageButton`, where the other pagination fields live.
* dev: The `values` field on `FileUploadField` has been _deprecated_ in favor of `fileUploadValues`.
* dev: The `GFUtils::handle_file_upload()` method has been _deprecated_.
* dev: The `graphql_gf_form_modeled_data_experimental` filter has been _deprecated_ in favor of WPGraphQL's native `graphql_model_prepare_fields`.

## v0.10.5 - Bugfix

This _minor_ release fixes a few bugs in the `FormsConnectionResolver`. We've also added GitHub Actions for PHPStan and GraphQL schema linting.

- fix: Prevent `gfForms` queries with the `last` argument from truncating the final node.
- fix: Correctly return `hasNextPage` and `hasPreviousPage` values on `gfForms` connections.
- dev: Refactor `bin/install-test-env` into reusable functions.
- chore: Update Composer dependencies.
- chore: Add GH action to save GraphQL artifact to release.
- tests: Add GH Action for GraphQL schema linting.
- tests: Add GH Action for PHPStan

## v0.10.4 - Entry Counts and Quiz Results

This _minor_ release adds the a form's total entries `count` and its `quizResults` to the `GfFormToGfEntryConnection` connection.

E.g.: 
```graphql
query {
  gfForm(id: $id, idType: $idType) {
    entries {
      count # the number of entries submitted
      quizResults { # The quiz results summary
        averagePercentage
          passRate
          gradeCounts { # the frequency of each grade
            count
            grade
          }
          fieldCounts { ## the individual field breakdown
            correctCount
            formField {
              node {
                label
              }
            }
            choiceCounts { ## the frequency of each answer
              count
              text
            }
          }
      }
    }
  }
}
```

- feat: Add `count` to `GfFormToGfEntryConnection`.
- feat: Add `quizResults` to `GfFormToGfEntryConnection`.
- dev: Make original form data available via the Form model.
- chore: Update Composer deps.
- chore: Fix a few GraphQL descriptions that were missing a closing `.`.

## v0.10.3 - WP Jamstack Deployments Support

This _minor_ release adds support for [WP Jamstack Deployments](https://github.com/crgeary/wp-jamstack-deployments). We also fixed a bug where non-authenticated users could not access their own `entry` on the `submitGfForm` payload.

- feat: Add support for WP Jamstack Deployments. 
- fix: Use `graphql_gf_can_view_entries` filter to expose `submitGfFormMutation.entry` to non-authenticated users. (h/t @robmarshall and @IlirBajrami )
- fix: Change WPGatsby Trigger from deprecated `gform_after_duplicate_form` action to `gform_post_form_duplicated`.
- dev: add `$resume_token` and `$draft_entry arguments` to `graphql_gf_can_view_draft_entries`.
- dev: add `$entry_id` and `$entry arguments` to `graphql_gf_can_view_entries`.
- tests: use `databaseId` instead of deprecated `formId` when testing `FormQueriesTest`
- chore: Add new plugin logo and banner ✨

## v0.10.2 - PHP 8 Support

This _minor_ release adds official support for PHP v8.0. We also added Gravity Forms Settings to the schema.

- feat: Add support for PHP v8.0.
- feat: Add `gfSettings` to GraphQL schema.
- dev: Restore `env.dist` to the repo, and add `.devcontainer` to `.gitignore`.
- chore: Update composer deps.

## v0.10.1 - Personal Data Settings

This _minor_ release adds query support for Gravity Forms Personal Data settings and the `isActive` field to `FormConfirmation` objects, and fixes a couple of bugs.

- feat: Add `personalData` settings to `GfForm` and relevant `FormField` objects.
- feat: Add field `isActive` to the `FormConfirmation` object (h/t @natac13).
- fix: Prevent PHP notice caused by the `PostFormatTypeEnum` enum on sites without `post-formats` support (h/t @noshoesplease ).
- fix: Ensure `timeValues.minutes` returns the 2-digit (`mm`) string.
- tests: Fix tests incorrectly passing when a node index isn't explicitly set.
- dev: Update composer dependencies.
- docs: Fix missing/broken links and wording regarding custom mutation support.

## v0.10.0.1 - Hotfix

This _hotfix_ release fixes compatibility issues with `gatsby-source-wordpress`  introduced in the previous release and `WPGraphQL v1.6.11`.

- fix: don't reregister duplicate generated `{type}FieldChoice` and `{type}InputProperty` object types.
- dev: Field `type` on interface `FormField` was changed from `FormFieldTypeEnum!` to `FormFieldTypeEnum`, since `gatsby-source-wordpress` doesn't support non-nullable Enums (h/t @sarah-wfaa).

## v0.10.0 - Major Plugin & Schema Refactor

**:warning: This release contains multiple breaking changes.**

This _major_ release is a refactor the entire plugin in preparation for v1.0. GraphQL fields and types have been renamed and reorganized, the codebase is following ecosystem best practices, WP Actions and Filters have been changed to make it easier than ever, and dozens of performance enhancements have been made under the hood.

We expect this release to be the **last major breaking release** before v1.0. While we can't make any promises, we don't expect to make any more breaking changes to the GraphQL schema beyond those necessary for bug fixes.

### What's new

* **🚨 Breaking**: Gravity Forms form fields are now autoregistered to the GraphQL schema using their registered GF field settings. That means all form fields (including custom fields) are implicitly supported. For development purposes, certain core fields are hidden behind the `WPGRAPHQL_GF_EXPERIMENTAL_FIELDS` PHP constant. [Learn more](/docs/form-field-support.md).
**Note**: As a result of this change, the available fields on by the `FormField` interface and on individual Form field objects have changed.
* **🚨 Breaking**: Complex Gravity Forms form fields now inherit the properties of their parent `$inputType`s. Form fields that can resolve to multiple types are now registered as GraphQL Interfaces (e.g. `PostCategoryField`), with their child types as GraphQL objects ( e.g. `PostCategoryCheckboxField` ).
* **🚨 Breaking**: GraphQL objects and fields have been renamed to be self documenting and prevent naming conflicts. Many fields have also been grouped into new GraphQL objects to improve DX and harden against future breaking schema changes. This is equally true for mutation inputs and payloads. 
* **🚨 Breaking**: We've replaced the use of `gravityForms` in the schema with the `gf` shorthand for improved dx. `gravityFormsForms` are now `gfForms`,  `updateGravityFormsEntry` is now `updateGfEntry`, etc. 
* **🚨 Breaking**: Gravity Forms entries and draft entries now inherit the `gfEntry` interface, and use the `GfSubmittedEntry` and `GfDraftEntry` object types.
* **🚨 Breaking**: We've renamed and audited the use of [all WordPress filter hooks](/docs/actions-and-filters.md) to ensure they're actually helpful. We're using them internally to support plugin extensions, and have provided several docs on how to use them.
* We've added support for WPGatsby Action Monitors.

### Behind the scenes

 - **🚨 Breaking**: The entire PHP codebase has been refactored to follow WPGraphQL ecosystem best practices. The namespaces, folder structure, and many file names have changed.
 - **🚨 Breaking**: We've removed all previously deprecated code. This includes the DraftEntryUpdater mutations, numerous GraphQL fields, and several PHP classes and interfaces.
 - **🚨 Breaking**: We're now properly using GraphQL data loaders, models, and connection loaders, bringing with them significant performance boosts. As a result Global Ids are now prefixed with the data loader name, instead of the GraphQL object type.
 - We've stopped unnecessarily double-sanitizing and validating input values that are sanitized/validated by Gravity Forms.

### Misc

* feat: add connection from Entries to their generated `Post` object.
* feat: FormField connections can now be filtered by the form `pageNumber`.
* feat!: change `dateCreated` and `dateUpdated` to be in the site's timezone, and added the `dateCreatedGmt` and `dateUpdatedGmt` for GMT time.
* fix: correctly fallback to default upload directory wen using `GFUtils::handle_file_upload()`.
* fix: don't double sanitize/validate input values that are handled natively by GF.
* fix: prevent existing draft entry properties from being overwritten unnecessarily on update mutations.
* fix!: The default `orderby` (formerly `sort`) direction for Forms is now `DESC` to match expected behavior.
* dev!: change arguments for `GFUtils::get_resume_url()` to allow for empty sourceUrls.
* chore: move functionality for GF Signature, Quiz, and Chained Selects to the `WPGraphQL/GF/Extensions` namespace.
* chore: Update Composer deps.
* chore: Update PHPStan to v1.x and lint.
* docs: Updated existing docs to reflect schema changes, and added `Recipes` that explain in detail how to extend the plugin.
* tests: Refactored FormField tests to use GF field settings to derive the expected GraphQL response.
* tests: Add tests for `FileUpload`,   `PostCategory`,   `PostImage`,   `PostTags`, and `Signature` fields, as well as for `updateGfEntry` and `updateGfDraftEntry` mutations. 

### Important Schema Changes:

#### Renamed

* Field `allowsPrepopulate` was renamed to `canPrepopulate`.
* Field `chainedSelectsHideInactive` was renamed to `shouldHideInactiveChoices`.
* Field `copyValuesOptionField` was renamed to `copyValuesOptionFieldId`.
* Field `disableAutoformat` was renamed to `isAutoformatted`.
* Field `disableMargins` was renamed to `hasMargins`.
* Field `displayAlt` was renamed to `hasAlt`.
* Field `displayCaption` was renamed to `hasCaption`.
* Field `displayDescription` was renamed to `hasDescription`.
* Field `displayProgressbarOnConfirmation` was renamed to `hasProgressbarOnConfirmation`.
* Field `displayTitle` was renamed to `hasTitle`.
* Field `emailConfirmEnabled` was renamed to `hasEmailConfirmation`.
* Field `enableAttachments` was renamed to `shouldSendAttachments`.
* Field `enableAutocomplete` was renamed to `hasAutocomplete`.
* Field `enableCalculation` was renamed to `isCalculation`.
* Field `enableChoiceValue` was renamed to `hasChoiceValue`.
* Field `enableColumns` was renamed to `hasColumns`.
* Field `enableCopyValuesOption` was renamed to `shouldCopyValuesOption`.
* Field `enableEnhancedUI` was renamed to `hasEnhancedUI`.
* Field `enableOtherChoice` was renamed to `hasOtherChoice`.
* Field `enablePasswordInput` was renamed to `isPasswordInput`.
* Field `enablePrice` was renamed to `hasPrice`.
* Field `enableSelectAll` was renamed to `hasSelectAll`.
* Field `FormPagination.pages` was renamed to `pageNames`.
* Field `gravityFormsEntries` was renamed to `gfEntries`. It now returns the `gfEntry` interface.
* Field `gravityFormsEntry` was removed in favor of the `gfEntry` Interface.
* Field `isPass` was renamed to `isPassingScore`.
* Field `multipleFiles` was renamed to `canAcceptMultipleFiles`.
* Field `noDuplicates` was renamed to `shouldAllowDuplicates`.
* Field `passwordStrengthEnabled` was renamed to `hasPasswordStrengthIndicator`.
* Field `postFeaturedImage` was renamed to `isFeaturedImage`.
* Field `useRichTextEditor` was renamed to `hasRichTextEditor`.
* Fields `gravityFormsForm` was renamed to `gfForm`.
* Fields `gravityFormsForms` was renamed to `gfForms`.
* Mutation `deleteGravityFormsDraftEntry` and its associated `Input` and `Payload` objects were renamed to `deleteGfDraftEntry`.
* Mutation `deleteGravityFormsEntry` and its associated `Input` and `Payload` objects were renamed to `deleteGfEntry` and their fields changed.
* Mutation `submitGravityFormsDraftEntry` and its associated `Input` and `Payload` objects were renamed to `submitGfDraftEntry`.
* Mutation `submitGravityFormsForm` and its associated `Input` and `Payload` objects were renamed to `submitGfForm` and their fields changed.
* Mutation `updateGravityFormsDraftEntry` and its associated `Input` and `Payload` objects were renamed to `updateGfDraftEntry`.
* Mutation `updateGravityFormsEntry` and its associated `Input` and `Payload` objects were renamed to `updateGfEntry`.
* Object `AddressInput` was renamed to `AddressFieldInput`.
* Object `AddressTypeEnum` was renamed to `AddressFieldTypeEnum`.
* Object `Button` was renamed to `FormButton`.
* Object `ButtonType` was renamed to `Enum`.
* Object `CalendarIconTypeEnum` was renamed to `FormFieldCalendarIconTypeEnum`.
* Object `CalendarIconTypeEnum` was renamed to `FormFieldCalendarIconTypeEnum`.
* Object `CaptchaThemeEnum` was renamed to `CaptchaFieldThemeEnum`.
* Object `CaptchaTypeEnum` was renamed to `CaptchaFieldTypeEnum`.
* Object `ChainedSelectInput` was renamed to `ChainedSelectFieldInput`.
* Object `ChainedSelectsAlignmentEnum` was renamed to `ChainedSelectFieldAlignmentEnum`.
* Object `CheckboxInput` was renamed to `CheckboxFieldInput`.
* Object `ChoiceProperty` was replaced with form-field specific `{FieldType}FieldChoice` objects.
* Object `ConfirmationTypeEnum` was renamed to `FormConfirmationTypeEnum`.
* Object `ConfirmationTypeEnum` was renamed to `FormConfirmationTypeEnum`.
* Object `DateTypeEnum` was renamed to `DateFieldTypeEnum`.
* Object `DescriptionPlacementPropertyEnum` was renamed to `FormFieldDescriptionPlacementEnum`.
* Object `EmailInput` was renamed to `EmailFieldInput`.
* Object `FieldFiltersOperatorInputEnum` was renamed to `FieldFiltersOperatorEnum`.
* Object `FieldValuesInput` was renamed to `FormFieldValuesInput`.
* Object `FormFieldsEnum` was renamed to `FormFieldTypeEnum`.
* Object `GravityFormsForm` and its associated connection object Types were renamed to `GfForm`.
* Object `LabelPlacementPropertyEnum` was renamed to `FormFieldLabelPlacementEnum` and `FormLabelPlacementEnum`, depending on the context.
* Object `LastPageButton` was renamed to `FormLastPageButton`.
* Object `MinPasswordStrengthEnum` was renamed to `PasswordFieldMinStrengthEnum`.
* Object `NameInput` was renamed to `NameFieldInput`.
* Object `NotificationToTypeEnum` was renamed to `FormNotificationToTypeEnum`.
* Object `PageProgressStyleEnum` was renamed to `FormPageProgressStyleEnum`.
* Object `PageProgressTypeEnum` was renamed to `FormPageProgressTypeEnum`.
* Object `PostImageValueProperty` was renamed to `ImageFieldValue`.
* Object `QuizGrades` was renamed to `FormQuizGrades`.
* Object `QuizGradingTypeEnum` was renamed to `QuizFieldGradingTypeEnum`.
* Object `QuizSettings` was renamed to `FormQuiz`.
* Object `RequiredIndicatorEnum` was renamed to `FormFieldRequiredIndicatorEnum`.
* Object `RuleOperatorEnum` was renamed to `FormRuleOperatorEnum`.
* Object `SaveAndContinue` was renamed to `FormSaveAndContinue`.
* Object `SignatureBorderStyleEnum` was renamed to `SignatureFieldBorderStyleEnum`.
* Object `SignatureBorderWidthEnum` was renamed to `SignatureFieldBorderWidthEnum`.
* Object `SizePropertyEnum` was renamed to `FormFieldSizeEnum`.
* Object `VisibilityPropertyEnum` was renamed to `FormFieldVisibilityEnum`.

#### Removed

* Field `adminLabel` was removed from object types: `CaptchaField`,     `HiddenField`,     `HtmlField`,     `PageField`,     `sectionField`.
* Field `adminOnly` was removed from all FormFields in favor of `visibility`.
* Field `autocompleteAttribute` was removed from object type `EmailField`
* Field `conditionalLogic` was removed from object type `HiddenField`
* Field `copyValuesOptionDefault` was removed from object type AddressField, in favor of `shouldCopyValuesOption`
* Field `cssClass` was removed from object type `HiddenField`
* Field `cssClassList` (deprecated) was removed from all `FormField` objects.
* Field `defaultValue` was removed from object type `EmailField`
* Field `formId` was removed from individual `FormField` objects.
* Field `inputName` was removed from object types: `ConsentField`,  `EmailField`,     `TimeField`,     `FileUploadField`,     `HtmlField`,    `PostImageField`.
* Field `isHidden` (deprecated) was removed from object type `ChainedSelectInputProperty`,     `DateInputProperty`,     `EmailInputProperty`, 
* Field `isRequired` was removed from object type `HiddenField`
* Field `key` (deprecated) was removed from object type `DateInputProperty`,     `EmailInputProperty`
* Field `label` (deprecated) was removed from object type `PageField`
* Field `name` (deprecated) was removed from object type `DateInputProperty`
* Field `nameFormat` was removed from object type `NameField`
* Field `placeholder` was removed from object type `PasswordField`
* Field `quizType` was removed from interface `QuizField`, in favor of `inputType`.
* Field `size` was removed from object types: `AddressField`,  `CaptchaField`,     `ChainedSelectField`,     `CheckboxField`,     `DateField`,     `FileUploadField`,     `HiddenField`,     `HtmlField`,     `ListField`,  `NameField`,     `PageField`,     `RadioField`,     `SectionField`,     `SignatureField`,     `TimeField`, PostImageField
* Field `value` (deprecated) was removed from object type `ListFieldValue`
* Object `EntriesSortingInput` was removed, in favor of `EntriesConnectionOrderbyInput`.
* Object `FormsSortingInput` was removed, in favor of `FormsConnectionOrderbyInput`.
* The following items associated with the deprecated method of form submissions have been removed, including `RootQuery.createGravityFormsDraftEntry`,   `RootQuery.updateDraftEntry{FieldType}FieldValue`, and their related `Input` and `Payload` objects. Most `{FieldType}FieldValue` types were removed, but `AddressFieldValue`,    `CheckboxFieldValue`,  `ListFieldValue`,    `NameFieldValue`,  `TimeFieldValue` have been repurposed.
* Type `CheckboxInputValue`  was removed, in favor of `CheckboxFieldInput`
* Type `EntryForm`  was removed, in favor of returning the `GfForm` directly.
* Type `EntryUser`  was removed, in favor of returning the `User` directly.
* Type `GravityFormsEntry` was removed, in favor of the `GfEntry` interface and `GfSubmittedEntry` object type. The associated Connection object types have been renamed as well.
* Type `ListInputValue`  was removed, in favor of `ListFieldValue`
* Type `SortingInputEnum` was removed, in favor of the `OrderEnum`.

#### Changed Type

* Field `AddressField.country` changed type from `String` to `AddressFieldCountryEnum`
* Field `AddressField.defaultCountry` changed type from `String` to `AddressFieldCountryEnum`
* Field `allowedExtensions` changed type from `String` to `[String]`
* Field `subLabelPlacement` changed type from `String` to `FormFieldSubLabelPlacement` on all `FormField` objects.
* Field `TimeFieldValue.amPm` changed type from `String` to `AmPmEnum`
* Field `type` changed type from `String!` to `FormFieldTypeEnum!` on all `FormField` objects.
* Input field `idType` changed type from `IdTypeEnum` to the Enum relevant to the object type (e.g. `FormIdTypeEnum` ).
* Objects `PostCategoryField`,     `PostCustomField`,     `PostTagsField`,  `QuizField` were changed to a GraphQL `Interface`, and their possible Form field types added as objects.
* The generic `ChoiceProperty` object was replaced with form-field-specific objects `{FieldType}ChoiceProperty`
* The generic `InputProperty` object was replaced with form-field-specific objects `{FieldType}InputProperty`

#### Additions

* Field `captchaBadgePosition` was added to object type `CaptchaField`
* Field `consentValue` was added to object type `ConsentField`
* Field `displayOnly` was added to interface `FormField`.
* Field `hasInputMask` was added to object type `TextField`.
* Field `hasPasswordVisibilityToggle` was added to object type PasswordField
* Field `inputMaskValue` was added to object type TextField
* Field `isOtherChoice` was added to object type QuizChoiceProperty
* Field `isSelected` was added to object type QuizChoiceProperty
* Field `labelPlacement` was added to the relevant `FormField` object types.
* Field `text` was added to object type `CheckboxFieldValue`
* Field `value` was added to every relevant `FormField` object type, in addition to their special `{FieldType}Value`.
* Field `visibility` was moved to interface `FormField`
* The following fields are no longer deprecated: `AddressField.inputName`,     `CaptchaField.visibility`,     `DateInputProperty.autocompleteAttribute`,     `HiddenField.visibility`,     `HtmlField.visibility`,     `NameField.inputName`,     `PageField.visibility`,     `PasswordField.visibility`.
* Type `ListFieldInput` was added
* Type `NodeWithForm` was added
* Type `PostFormatTypeEnum`.
* Types `FormEntryLimits`,     `FormLogin`,     `FormPostCreation`,  `FormSchedule` were added to `GfForm`. Relevant fields from `gfForm` have been moved.

## v0.9.2 - Bugfix and Test

This minor release addresses an issue where `PostImageInput` would be registered to the schema even if WPGraphQL Upload wasn't enabled, breaking gqty and Gatsby schema generation. We also fixed a few other bugs and some overlooked items in the docs, and added some more WPUnit tests.

* chore: define WPGraphQL types with `Int` instead of `Integer` for code consistency.
* docs: Add `TimeField` to list of formFields that take a value input.
* docs: add expected object values for `FileUploadValues`.
* fix: add missing `allowsPrepopulate` property to `PostContentField`.
* fix: `Utils::maybe_decode_json()` support for multidimensional arrays.
* fix: Check for WPGraphQL Upload before registering `PostImageInput` to the schema.
* tests: add WPUnit tests for `ListField`,      `MultiSelectField`,  `NameField`,     `TimeField`,  `PostContentField`,      `PostTitleField`,      `PostExcerptField`,      `GFUtils::get_forms()`,      `Utils::maybe_decode_json()`, and `WPGraphQLGravityForms::instances()`
* tests: remove tests for `{fieldType}FieldValue` edges since they're deprecated anyway.

**Note** As part of the road to v1.0, [the next release will](https://github.com/axewp/wp-graphql-gravity-forms/issues?q=is%3Aopen+is%3Aissue+milestone%3Av0.10) contain numerous breaking changes to the codebase AND schema, including the removal of deprecated code (such as FieldValue edges). Please prepare accordingly.

## v0.9.1 - Gravity Forms Quiz Support

This minor release adds support for Gravity Forms Quiz fields.

* feat: Add support for GF Quiz fields.
* fix: Fixed the type descriptions for `NoDuplicatesProperty` and `RadioChoiceProperty`.
* dev: Use `GF_Field::get_input_type()` when choosing how to handle input values. This will allow for better support of composite type fields in the future.
* docs: Update language regarding `UpdateDraftEntryFieldValue`'s upcoming deprecation.
* docs: Fix link to Deleting Entries doc.
* tests: Add WPUnit tests for `EmailField`.

## v0.9.0 - Conditional Logic Support on Confirmations

This minor release adds the `conditionalLogic` GraphQL field to `gravityFormsForm.confirmations` . We also squashed a few bugs and implemented some more WPUnit tests.

*Note*: This release technically contains breaking changes for developers making use of `DataManipulator` class methods in their own code.

* fix: consistently apply Gravity Forms filters and WPGraphQL error checking to `GFUtils::get_forms()`.
* feat: add `conditionalLogic` GraphQL field to `gravityFormsForm.confirmations`.
* dev!: makes `DataManipulator` methods static. If you are using any DataManipulator methods in your custom code, please update accordingly.
* tests: Refactor formField tests to extend `FormFieldTestCase`.
* tests: add WPUnit tests for `HtmlField`,     `PageField`,      `PhoneField`,     `SectionField`,      `SelectField`,     `RadioField`, and `WebsiteField`.
* chore: update Composer deps.

## v0.8.2 - Bugfix

This minor release fixes `hasNextPage` and `hasPreviousPage` checks on Entry connections.

* fix: use `entryIds` in cursor for `hasNextPage` and `havePreviousPage` checks in the Entries resolver.
* tests: add tests for `has{Next|Previous}Page` on Form and Entry Connections.
* tests: add tests for `HiddenField`, and `NumberField`.
* dev: update Composer dependencies.

## v0.8.1 - `gform_pre_render` Support.

This minor release applies the [ `gform_pre_render` ](https://docs.gravityforms.com/gform_pre_render/) filter to `GFUtils::get_form()` .

* feat: filter `GFUtils::get_form()` by `gform_pre_render` (h/t @travislopes ).
* dev: add `wp-graphql-stubs` to composer `devDependencies`.

## v0.8.0 - Revamped GraphQL Connections

** :warning: This release requires Gravity Forms v2.5.0 or higher. **

This release reworks all GraphQL connections, implementing data loaders, optimizing database queries, and adding support for more where args in more situations.

### New Features

* `gravityFormsForms` can now be filtered by a list of form IDs.
* `FormEntry` connections now have access to the following `where` args: `status`,      `dateFilters`,      `fieldFilters`,      `fieldFiltersMode`.
* `formField` can now be filtered by a list of field IDs,      `adminLabels`, and the field type.
* [Breaking] Full pagination support has been added to `Forms` and `Entries`. **Note**: cursor generation has changed, so if you are manually generating form or entry cursors, you will need to update your code.
* [Breaking] `FieldFiltersOperatorInputEnum` now supports all remaining Gravity Forms entry search operators, such as `LIKE`,      `IS`,      `IS_NOT`. The `GREATER_THAN` and `LESS_THAN` operators have been removed, as they are not supported by Gravity Forms.

### Bugfixes

* Correctly handle `sourceUrl` changes in `submitGravityFormsForm` and `updateGravityFormsDraftEntry` mutations.
* `wp_graphql_gf_can_view_entries` filter now correctly passes `$form_ids` instead of non-existent `$entry_ids`.
* `fieldFilters` now correctly search through `array` entry values.
* `EntriesFieldFiltersInput.key` is now optional.

### Under the Hood

* [Breaking] Bumped minimum GF version to v2.5.x.
* [Breaking] Connections have been completely refactored. The new classes are `EntryConnections`,  `FieldConnections` and `FormConnections`.
* [Breaking] `RootQueryEntriesConnectionResolver` and `RootQueryFormsConnectionResolver` classes were renamed to `EntriesConnectionsResolver` and `FormConnectionResolver`. They now properly extend `AbstractConnectionResolver`.
* Form connections now implement a `DataLoader`.
* Added `GFUtils::get_forms()` for speedy requests from $wpdb.
* Fixed various code smells.
* docs: Updated information about queries to reflect pagination and new `where` args.
* tests: WPUnit tests now extend `GFGraphQLTestCase`.
* tests: [Breaking] `WPGraphQLGravityForms\Tests` namespace has been renamed to `Tests\WPGraphQL\GravityForms`.

## v0.7.3 - WPGraphQL v1.6.x Compatibility

This release adds compatibility with WPGraphQL v1.6.x, [and its new lazy/eager type loading](https://github.com/wp-graphql/wp-graphql/releases/tag/v1.6.0).

* fix: Add `eagerlyLoadType` property to WPGraphQL type registration.
* fix: Hook type registration using `get_graphql_register_action()`.
* fix: Fix typo in `addressField.copyValueOptionsLabel` type definition.
* fix: Check entry values before (unnecessarily) updating them in SubmitGravityFormsForm mutation.
* dev: Update composer dependencies.
* tests: Clear WPGraphQL schema before/after each test.

## v0.7.2.1 - Bugfix

* (Re-released, as the last one incorrectly contained the old version.)

* Fixes bug where unset `formFields` properties would cause a type error for `Enums`. (h/t @natac13)

## v0.7.1 - Bugfix

* Fixes error when filtering `gravityFormsEntries` by a value in any field (i.e. when `fieldFilters.key` is `"0"` ).

## v0.7.0 - File Uploads 🚀🚀🚀

** :warning: This release contains multiple breaking changes. **

The big highlight in this release is _experimental<sup>[\*\*\*](#uploadWarning)</sup>_ support for File Upload / Post Image submissions. We also added a feature that updates WordPress post meta when the corresponding Gravity Forms entry is updated.

We added some new WordPress filters, and changed the way some of our PHP classes work, to make it easier for people to add support for their own custom Gravity Forms fields.
We even gave the docs some love. We've added info about filters and using specific form field value inputs, and updated many of the example snippets. You can find the new documentation in the repo's [/docs folder](/docs).

Note: These changes did necessitate refactoring many of the plugin classes, so if you're extending any of them in your own projects, make sure to update your class methods!

<a name="uploadWarning">\*\*\*</a>: File Uploads and Post Image submissions currently require [WPGraphQL Upload](https://github.com/dre1080/wp-graphql-upload) to be installed and activated. [Once WPGraphQL adds native support for multipart form requests](https://github.com/wp-graphql/wp-graphql/issues/311), it is likely that these GraphQL input values will change.

### New Features

* Added support for `FileUpload` and `PostImage` field value submissions. Ple
* Updating Post field values in a Gravity Forms entry, now also updates the corresponding WordPress post. Not even native GF lets you do that!
* New WordPress filters: `wp_graphql_gf_type_config`,      `wp_graphql_gf_connection_config`.

### Bugfixes

* `chainedSelectValues` input is now only visible if the Chained Selects plugin is active.
* The `Entry` GraphQL type now implements the `wp_graphql_gf_can_view_entries` filter.

### Under the Hood

* feat: add `altText` to `PostImage` field values.
* feat: The `pageNumber` field is now available on _all_ `formFields`.
* dev: `AbstractEnum::set_values()` has been deprecated in favor of `AbstractEnum::get_values()`.
* dev: `Button`,      `LastPageButton`,      `ConditionalLogic`,      `ConditionalLogicRule`,      `Entry`,      `EntryForm`,      `EntryUser`,      `FieldError`,      `Form`,      `FormConfirmation`,      `FormNotification`,      `FormNotificationRouting`,      `FormPagination`,      `SaveAndContinue`, now extend AbstractObject`. Their functions have changed accordingly.
* dev: Added `GFUtils::get_gravity_forms_upload_dir()` and `GUtils::handle_file_upload()`.
* dev: Added `Utils::maybe_decode_json()` and `Utils::apply_filters`.
* dev: deprecated `wp_graphql_{$enumType}_values` filter, in favor of `wp_graphql_gf_{$enumType}_values`.
* dev: deprecated `wp_graphql_gf_field_types` filter, as it no longer necessary to manually map GraphQL fields to GF `formFields`.
* dev: deprecated `wp_graphql_gf_form_field_instances` and `wp_graphql_gf_field_value_instances` filters in favor of `wp_graphql_gf_instances`.
* dev: Deprecated the `adminOnly`,  `allowsPrepopulated` and `inputName` fields on `PostImageField`.
* dev: Updated composer dependencies.
* dev!: `scr/connections` now extend `AbstractConnection`
* dev!: `src\Types\Input` now extend `AbstractInput`. Their functions have changed accordingly.
* dev!: Class `AbstractField` has been deprecated in favor of `AbstractFormField`. Its functions have changed accordingly.
* dev!: Classes `AbstractProperty`,  `AbstractFieldValue` have been deprecated in favor of `AbstractObject`. Their functions have changed accordingly.
* dev!: make plugin `$instances` static for easier access and extension.
* dev!: The `Enum`,    `InputType`,  `ValueProperty` PHP interface has been deprecated. Please update your code.
* dev!: The methods required by the `FieldValue`,  `Type` PHP interface have changed. Please update your code.
* tests: Removed `testGetEnabledFieldTypes` now that we are using `static $instances`.

## v0.6.3 - Unit Tests

* Adds support for missing date formats (dmy_dash, dmy_dot, ymd_slash, ymd_dash, ymd_dot).
* Fix: EmailInputProperty description updated.
* Dev: autocompleteAttribute has been deprecated on EmailInputProperty.
* Tests: Added `updateEntry` and `updateDraftEntry` mutations to existing `formField` tests.
* Tests: Add tests for CheckboxField, ConsentField, and DateField.

## v0.6.2.2 - Hotfix

* Fixes `submitGravityFormsForm` not saving signature field value after v0.6.2.1.

## v0.6.2.1 - Hotfix

* Fixes `updateGravityFormsEntry` not saving signature field value.

## v0.6.2 - Bugfixes

* Fixes `updateGravityFormsEntry` mutation not properly saving complex field values (h/t @natac13 )
* Fixes mutations not correctly deleting old `SignatureField` files from the server (h/t @natac13 )
* Fixes `SignatureFieldValue`s failing Gravity Forms `isRequired` validation (h/t/ @natac13).
* Fixes empty `formFields.layoutGridColumnSpan` values not returning as `null`.
* Removes deprecation from `ChainedSelectInput.name`.
* Correctly sets `graphql_connection_max_query_amount` to a minimum of `600`.
* `AbstractMutation::prepare_field_value_by_type()` no longer tries processing unrecognized fields.
* Dev: Added filter `wp_graphql_gf_prepare_field_value` for processing custom field values.
* Dev: Added filter `wp_graphql_gf_field_value_type` for adding custom field value input types.
* Dev: The arguments for AbstractMutation::validate_field_value() have changed to no longer require passing the `$form`. Passing the old set of arguments may stop working in future versions of the plugin.
* Tests: Added unit tests for `ChainedSelect` fields and values.

## v0.6.1 - Bugfix

* Fixes a fatal error when adding support for new fields with the `wp_graphql_gf_field_types` filter.

## v0.6.0 - Gravity Forms v2.5 Support

This release adds support for all the new goodies in Gravity Forms v2.5, squashes a few bugs related to Captcha fields, and refactors the `InputProperty` on various form fields.

### New Features

* Added `customRequiredIndicator`,      `markupVersion`,      `requiredIndicator`,  `validationSummary` and `version` to `GravityFormsForm` object.
* Added `layoutGridColumnSpan` and `layoutSpacerGridColumnSpan` to `formFields` interface.
* Added `enableAutocomplete` and `autocompleteAttribute` to `AddressField`,  `EmailField` ,  `NameField`,  `NumberField`,      `PhoneField`,      `SelectField`, and `TextField`.
* Added `displayOnly` property to `CaptchaField`.
* Added `allowedExtensions` and `displayAlt` property to `PostImageField`.
* Added `sort` argument for filtering `RootQueryToGravityFormsFormConnection`. _Note_: Attempting to sort on GF < v2.5.0.0 will throw a `UserError`.

### Bugfixes

* [Breaking]: Fixed the `captchaTheme` enum to use the correct possible values: `light` and `dark`.
* `captchaTheme` and `captchaType` now correctly return `null` when not set by the field.
* The `captchaType` enum now has a default value of `RECAPTCHA`.

### Under the hood

* Refactor various `InputProperty` classes. `InputDefaultValueProperty`,      `InputLabelProperty`, and `InputPlaceholderProperty` have been removed for their `FieldProperty` cousins, and `EmailInputProperty` is now being used for `EmailField`.
* Tests: Clear `GFFormDisplay::$submission` between individual tests.
* Tests: Allow overriding the default field factories.
* Tests: Adds tests for `CaptchaField`.

## v0.5.0 - Add Gatsby Support, Email Confirmation, and more!

** :warning: This release contains multiple breaking changes. **

This release moves `entry.formField` values from `edges` to `nodes` , slimming down the query boilerplate and making the plugin compatible with `gatsby-source-wordpress` . We also added support for submitting an email `confirmationValue` and retrieving `PostImage` values, squashed a few bugs, and made the `wp_graphql_gf_can_view_entries` filter more useful.

We also complete removed the form/entry `fields` property. All usage should be replaced with `formFields` .

### New features

* [**Breaking**] Removed `fields` from `entry` and `form`. Please update your code to use `formFields` instead.
* [**Breaking**] Added support for submitting email confirmation values by using a new input type `FieldValuesInput.emailValues`.

```diff
{
  submitGravityFormsForm(
    input: {
      formId: 1
      clientMutationId: "123abcc"
      fieldValues: [
        {
          id: 1
-         value: "myemail@email.test"
+         emailValues: {
+           value: "myemail@email.test"
+           confirmationValue: "myemail@email.test" # Only necessary if Email confirmation is enabled.
         }
        }
      ]
    }
  )
}
```

* [**Breaking**] The `wp_graphql_gf_can_view_entries` filter now passes `entry_ids` instead of `field_ids`. This lets you do cool things like allowing authenticated users to edit _only their own_ entries:

```php
add_filter(
  'wp_graphql_gf_can_view_entries',
  function( bool $can_view_entries, array $entry_ids ) {
    if ( ! $can_view_entries ) {
      $current_user_id = get_current_user_id();

      // Grab each queried entry and check if the `created_by` id matches the current user id.
      foreach ( $entry_ids as $id ) {
        $entry = GFAPI::get_entry( $id );

        if ( $current_user_id !== (int) $entry['created_by'] ) {
          return false;
        }
      }
    }

    return true;
  },
  10,
  2
);
```

* Deprecated `formFields.edges.fieldValue` in favor of `formFields.nodes.{value|typeValues}`. Not just does this dramatically slim down the boilerplate needed for your queries, but it also works with `gatsby-source-wordpress`.

```diff
{
  gravityFormsEntry(id: 2977, idType: DATABASE_ID) {
    formFields{
-     edges {
-       fieldValue {
-         ... on TextFieldValue {
-           value
-         }
-         ... on CheckboxFieldValue {
-           checkboxValues {
-             inputId
-             value
-           }
-         }
-         ... on AddressFieldValue {
-           addressValues {
-             street
-             lineTwo
-             city
-             state
-             zip
-             country
-           }
-         }
-       }
-     }
      nodes {
        ... on TextField {
          # Other field properties
+         value
        }
        ... on CheckboxField {
          # Other field properties
+         checkboxValues {
+           inputId
+           value
+         }
        }
        ... on AddressField {
          # Other field properties
+         addressValues {
+           street
+           lineTwo
+           city
+           state
+           zip
+           country
+         }
        }
      }
    }
  }
}
```

* Added support for retrieving `PostImage` field values.

### Bugfixes

* Fixed field `id`s missing from `UpdateDraftEntry{Type}FieldValue` `errors`.
* Prevented PHP notices about missing `entry_id` when `submitGravityFormsDraftEntry fails.
* Prevented `UpdateDraftEntry{Type}FieldValue` from deleting the previously stored `ip`.
* Entry queries now correctly check for `gform_full_access` permission when `gravityforms_edit_entries` doesn't exist.
* Undeprecate `InputKeyProperty` on `name` and `address` fields. Although this is not part of the GF api, it is helpful to associate the `inputs` with their entry `values`.

### Under the hood

* Added more unit tests for `TextField`,      `TextAreaField`, and `AddressField`.
* Refactored `FieldProperty` classes to use `AbstractProperty`.

## v0.4.1 - Bugfix

* Uses `sanitize_text_field` to sanitize email values, so failing values can be validated by Gravity Forms. ( h/t @PudparK )

## v0.4.0 - A Simpler Form Submission Flow!

** :warning: This release contains multiple breaking changes. **

This release adds the `submitGravityFormsForm` mutation that submit forms without needing to use the existing `createGravityFormsDraftEntry` -> `updateDraftEntry{fieldType}Value` -> `submitGravityFormsDraftEntry` flow.

Similarly, we've added support for updating entries and draft entries with a single mutation each, and added support for using form and entry IDs in queries - without needing to convert them to a global ID first. We also deprecated `fields` in favor of `formFields` , so there's less confusion between GF fields and GraphQL fields.

Also, we made several (breaking) changes to streamline queries and mutations: many GraphQL properties have been changed to `Enum` types, and `formFields` (and the now-deprecated `fields` ) are now an interface. This should make your queries and mutations less error-prone and (a bit) more concise. We're also now using native Gravity Forms functions wherever possible, which should help ensure consistency going forward.

Beyond that, we've squashed some bugs, deprecated some confusing and unnecessary fields, and refactored a huge portion of the codebase that should speed up development and improve code quality in the long term.

### New features

* Added `submitGravityFormsForm` mutation to bypass the existing draft entry flow. See [README. MD](https://github.com/axewp/wp-graphql-gravity-forms/README.md#documentation-submit-form-mutation) for usage.
* Added `updateGravityFormsEntry` and `updateGravityFormsDraftEntry` mutations that follow the same pattern.
* Added `idType` to `GravityFormsForm` and `GravityFormsEntry`, so you can now query them using the database ID, instead of generating a global id first.
* Added `id` property to `FieldErrors`, so you know which failed validation.
* Deprecated the `fields` property on `GravityFormsForm` and `GravityFormsEntry` in favor of `formFields`.
* Support cloning an existing entry when using `createGravityFormsDraftEntry` using the `fromEntryId` input property.
* Converted all Gravity Forms `formFields` (and the now-deprecated `fields`) to a GraphQL Interface type. That means your queries can now look like this:

```graphql
query {
  gravityFormsForms {
    nodes {
      formFields {
        nodes {
          formId
          type
          id
          ... on AddressField {
            inputs {
              defaultValue
            }
          }
          ... on TextField {
            defaultValue
          }
        }
      }
    }
  }
}
```

* Switched many field types from `String` to `Enum`:
* `AddressField.addressType`
* `Button.type`
* `CaptchaField.captchaTheme`
* `CaptchaField.captchaType`
* `CaptchaField.simpleCaptchaSize`
* `ChainedSelectField.chainedSelectsAlignment`
* `ConditionalLogic.actionType`
* `ConditionalLogic.logicType`
* `ConditionalLogicRule.operator`
* `DateField.calendarIconType`
* `DateField.dateFormat`
* `DateField.dateType`
* `EntriesFieldFilterInput.operator`
* `EntriesSortingInput.direction`
* `Form.descriptionPlacement`
* `Form.labelPlacement`
* `Form.limitEntriesPeriod`
* `Form.subLabelPlacement`
* `FormConfirmation.type`
* `FormNotification.toType`
* `FormNotificationRouting.operator`
* `FormPagination.style`
* `FormPagination.type`
* `GravityFormsEntry.fieldFiltersNode`
* `GravityFormsEntry.status`
* `NumberField.numberFormat`
* `PasswordField.minPasswordStrength`
* `PhoneField.phoneFormat`
* `RootQueryToGravityFormsFormConnection.status`
* `SignatureField.borderStyle`
* `SignatureField.borderWidth`
* `TimeField.timeFormat`
* `visibilityProperty`
* FieldProperty: `descriptionPlacement`
* FieldProperty: `labelPlacement`
* FieldProperty: `sizeProperty`

### Bugfixes

* `SaveAndContinue` now uses `buttonText` instead of the `Button` type.
* `lastPageButton` now uses its own GraphQL type with the relevant fields.
* The `resumeToken` input field on the `deleteGravityFormsDraftEntry`,      `SubmitGravityFormsDraftEntry`, and all the `updateDraftEntry{fieldType}Value` mutations is now a non-nullable `String!`.
* When querying entries, we check that `createdByID` is set before trying to fetch the userdata.
* Where possible, mutations and queries now try to return an `errors` object instead of throwing an Exception.
* We've added more descriptive `Exception` messages across the plugin, to help you figure out what went wrong.
* We fixed a type conflict with `ConsentFieldValue`. `value` now returns a `String` with the consent message, or `null` if false.
* Deprecated `url` in favor of `value` on `FileUploadFieldValue` and `SignatureFieldValue`.
* Deprecated `cssClassList` in favor of `cssClass`.
* The `resumeToken` input field on the `deleteGravityFormsDraftEntry`,      `SubmitGravityFormsDraftEntry`, and all the `updateDraftEntry{fieldType}Value` mutations is now a non-nullable `String!`.

### Under the hood

* Refactored Fields, FieldValues, and Mutations, removing over 500 lines of code and improving consistency across classes.
* Switch to using `GFAPI::submit_form()` instead of local implementations for submitting forms and draft entries.
* Implemented phpstan linting.
* Migrated unit tests to Codeception, and started backfilling missing tests.
* Updated composer dependencies.

## v0.3.1 - Bugfixes

* Removes `abstract` class definition from FieldProperty classes. (#79)
* `ConsentFieldValue`: The `value` field was a conflicting type `Boolean`. Now it correctly returns a `String` with the consent message. ( #80 )
* `FormNotificationRouting`: The `fieldId` now correctly returns an `Int` instead of a `String`. (#81)
* When checking for missing `GravityFormsForm` values,      `limitEntriesCount`,  `scheduleEndHour` and `scheduleEndMinute` now correctly return as type `Int` (#83)

## v0.3.0 - Add Missing Mutations, the Consent Field, and more!

This release focuses on adding in missing mutations for existing form field - including those needed for Post Creation. We also added support for the Consent field, and squashed some bugs.

### New Field Support: Consent

* Added `consentField` and `updateDraftEntryConsentFieldValue`.

### New Field Mutations

* Added `updateDraftEntryChainedSelectFieldValue` mutation.
* Added `updateDraftEntryHiddenFieldValue` mutation.
* Added `updateDraftEntryPostCategoryFieldValue` mutation.
* Added `updateDraftEntryPostContentFieldValue` mutation.
* Added `updateDraftEntryPostCustomFieldValue` mutation.
* Added `updateDraftEntryPostTagsFieldValue` mutation.
* Added `updateDraftEntryPostTitleFieldValue` mutation.

### Added Field Properties

* Added the `isHidden` property to `PasswordInput`.

### Bugfixes

* Changed the way we were saving the `listField` values for both single- and multi-column setups, so GF can read them correctly.
* Fix a bug where a PHP Notice would be thrown when no `listField` value was submitted - even if the field was not required.
* Fixed a bug that was preventing unused draft signature images from getting deleted.
* Updated how we retrieve the signature url so we're no longer using deprecated functions.

### Misc.

* Renamed `ListInput` and `ListFieldValue` properties to something more sensical. `input.value.values` is now `input.value.rowValues`, and `fieldValue.listValues.value` is now `fieldValue.listValues.values`. The old property names will continue to work until further notice.
* Updated composer dependencies.

## v0.2.0 - Add / Deprecate Field Properties

This release focuses on adding in missing properties on the existing form fields, and deprecating any properties that aren't used by Gravity Forms.

### Added field properties:

* Adds following properties to the Address field: `descriptionPlacement`,      `subLabelPlacement`,      `copyValuesOptionDefault`,      `copyValuesOptionField`,      `copyValuesOptionLabel`,      `enableCopyValuesOption`.
* Adds following subproperties to the Address `inputs` property: `customLabel`,      `defaultValue`,      `placeholder`.
* Adds following properties to the Captcha field: `descriptionPlacement`,      `description`,      `size`,      `captchaType`.
* Adds following properties to the ChainedSelect field: `descriptionPlacement`,      `description`,      `noDuplicates`,      `subLabel`.
* Adds following properties to the Checkbox field: `descriptionPlacement`,      `enablePrice`.
* Adds following properties to the Date field: `descriptionPlacement`,      `inputs`,      `subLabel`,      `dateType`.
* Adds following properties to the Email field: `descriptionPlacement`,      `inputs`,      `subLabel`,      `emailConfirmEnabled`.
* Adds following properties to the File Upload field: `descriptionPlacement`.
* Adds following properties to the Hidden field: `allowsPrepopulate`.
* Adds following properties to the HTML field: `displayOnly`,      `disableMargins`.
* Adds following properties to the Name field: `descriptionPlacement`,      `subLabelPlacement`.
* Adds following subproperties to the Name field `inputs` property: `customLabel`,      `defaultValue`,      `placeholder`,      `choices`,      `enableChoiceValue`.
* Adds following properties to the Number field: `descriptionPlacement`,      `calculationFormula`,      `calculationRounding`,      `enableCalculation`.
* Adds following properties to the Page field: `displayOnly`,      `size`.
* Adds following properties to the Password field: `subLabelPlacement`.
* Adds following properties to the Phone field: `descriptionPlacement`.
* Adds following properties to the Post Category field: `descriptionPlacement`,      `noDuplicates`,      `placeholder`.
* Adds following properties to the Post Content: `descriptionPlacement`,      `maxLength`.
* Adds following properties to the Post Custom field: `descriptionPlacement`,      `maxLength`.
* Adds following properties to the Post Excerpt field: `descriptionPlacement`,      `maxLength`.
* Adds following properties to the Post Image field: `descriptionPlacement`.
* Adds following properties to the Post Tags field: `descriptionPlacement`,      `enableSelectAll`,      `maxLength`.
* Adds following properties to the Post Title field: `descriptionPlacement`.
* Adds following properties to the Radio field: `descriptionPlacement`,      `enablePrice`.
* Adds following properties to the Section field: `descriptionPlacement`,  `displayOnly`.
* Adds following properties to the Select field: `defaultValue`,  `descriptionPlacement`,      `enablePrice`.
* Adds following properties to the Signature field: `descriptionPlacement`.
* Adds following properties to the TextArea field: `descriptionPlacement`,      `useRichTextEditor`.
* Adds following properties to the Text field: `descriptionPlacement`.
* Adds following properties to the Time field: `descriptionPlacement`,      `inputs`,      `subLabelPlacement`.
* Adds following properties to the Time field: `descriptionPlacement`.

### Deprecated Field Properties

These properties will be removed in v1.0.

* Deprecate the following properties from the Address field: `inputName`.
* Deprecate the following properties from the Captcha field: `adminLabel`,  `adminOnly`,  `allowsPrepopulate`,  `visibility`.
* Deprecate the following properties from the File Upload field: `allowsPrepopulate`,  `inputName`.
* Deprecate the following properties from the Hidden field: `adminLabel`,  `adminOnly`,      `isRequired`,      `noDuplicates`,  `visibility`.
* Deprecate the following properties from the HTML field: `adminLabel`,  `adminOnly`,  `allowsPrepopulate`,  `inputName`,  `visibility`.
* Deprecate the following properties from the Name field: `inputName`.
* Deprecate the following properties from the Page field: `adminLabel`,  `adminOnly`,  `allowsPrepopulate`,      `label`,  `visibility`.
* Deprecate the following properties from the Password field: `allowsPrepopulate`,  `visibility`.
* Deprecate the following properties from the Section field: `adminLabel`,  `adminOnly`,  `allowsPrepopulate`.
* Deprecate the `key` property on all field `inputs` properties.
* Deprecate the following properties from the Chained Select field `inputs` property: `isHidden`,      `name`.

### Misc.

* [Bugfix] Fix saving draft submission with wrong `gform_unique_id` when none is set.
* [PHPCS] Various docblock and comment fixes.

## v0.1.0 - Initial Public Release

This release takes the last year and a half of work on this plugin, and makes it ready for public consumption and contribution, by adopting SemVer, WordPress Coding Standards, etc.

Please see [README.md](https://github.com/axewp/wp-graphql-gravity-forms/blob/main/README.md) for a list of all functionality.
