# Changelog

## v1.2.3 (2026-12-11)

Changes since [v1.2.2](https://github.com/juacas/moodle-mod_listgrades/compare/v1.2.2...v1.2.3).

### Added

- Rich-text review instructions with an administrator-defined default and an activity-specific editor.
- Composer package metadata and installation instructions for Composer-managed Moodle sites.
- English and Spanish manual test guides for the review workflow.

### Improved

- Offer to rename the linked Choice when the List Grades activity name changes, and to regenerate unanswered appointment slots when the review date changes.
- Describe the proposed booking slots and settings before creating a Choice, and provide a link to the selected activity from the settings form.
- Allow direct review requests after a linked Choice closes, preserving subsequent direct actions during synchronisation.
- Preserve the ordering of review history in backups, remap Choice references on restore, and retain records with an anonymised author when the original author cannot be restored.
- Document review-trace retention, privacy exceptions and evidential limitations.

### Fixed

- Avoid submitting the Choice creation action when Enter is pressed in the activity name field.
- Keep grade-item selector headings aligned with their controls.
- Scope direct-request synchronisation to the Choice that was closed, so a different linked Choice can be synchronised.

## v1.2.2 (2026-12-01)

Changes since [v1.2.1](https://github.com/juacas/moodle-mod_listgrades/compare/v1.2.1...v1.2.2).

### Added

- Create and link a Choice activity with preconfigured review slots directly from the activity settings, with duplicate-name confirmation.
- Show students the linked Choice and its availability, and record late requests and cancellations in the review history.

### Improved

- Allow direct review requests when a linked Choice has been deleted or is being deleted, and continue accepting direct requests after the review date with a late notice.
- Mark selected review response options in the conversation history.
- Calculate statistics for the selected group in separate-group courses and for all graded students in visible-group or no-group courses.

### Fixed

- Display a student's own published grades when separate groups are enabled and the student has no group.
- Avoid duplicate selected-item badges in the grade selector.
- Retain the appropriate review status when Choice answers change after the review date.

## v1.2.1 (2026-11-28)

Changes since [v1.2.0](https://github.com/juacas/moodle-mod_listgrades/tree/v1.2.0).

### Added

- Optional Choice integration for review reservations, including synchronisation of existing answers and Choice-sourced requests and cancellations.
- Activity Rescheduler integration for publication and review dates.
- A bilingual website explanation of review appointment booking with Choice.

### Improved

- Keep review requests, cancellations, comments and grade snapshots in a persistent student history, with the actor and Choice source recorded when available.
- Display the review date separately from the optional review workflow.
- Make review histories collapsible on the teacher management page and show the latest review date and status in a single sortable column.
- Use the installed Moodle version's generated PHPUnit configuration.

### Fixed

- Keep the review management table test compatible with the accessible sorting labels in Moodle 4.5.
- Prevent Choice names from being exposed in student histories and privacy exports when the activity is not visible to that student.

## v1.2.0 (2026-11-27)

Changes since [v1.1.3](https://github.com/juacas/moodle-mod_listgrades/tree/v1.1.3).

### Added

- Optional grade review workflow with a review date and student requests and cancellations.
- Private review histories with configurable, filterable response options, student and teacher comments, timestamps, and a snapshot of published grades when the student responds.
- A teacher management page for review requests, with the ability to allow another student response.
- Moodle logging, privacy export and deletion, backup and restore support for review records.
- A bilingual website section describing the review workflow.

### Security and privacy

- Review responses do not capture grades while the activity's publication window is closed to the student.
- Footer files and exported contents respect the activity's publication window.

### Fixed

- Load the gradebook components required to record a review response on Moodle 4.5.

## [v1.1.3](https://github.com/juacas/moodle-mod_listgrades/tree/v1.1.3) (2026-11-23)

[Full Changelog](https://github.com/juacas/moodle-mod_listgrades/compare/v1.1.2...v1.1.3)

### Added

- A gradebook tree selector for choosing grades and feedback independently, including category totals.
- Selected-item badges, category expand/collapse controls, and bulk grade/feedback selection.
- A dynamic activity icon that shows students when grades or feedback are available, with an administrator setting to disable it.

### Improved

- Grade selector alignment and usability on Moodle 4.5.

## [v1.0.5](https://github.com/juacas/moodle-mod_listgrades/tree/v1.0.5) (2024-01-31)

[Full Changelog](https://github.com/juacas/moodle-mod_listgrades/compare/v1.0.4...v1.0.5)

## [v1.0.4](https://github.com/juacas/moodle-mod_listgrades/tree/v1.0.4) (2024-01-12)

[Full Changelog](https://github.com/juacas/moodle-mod_listgrades/compare/v1.0.3...v1.0.4)

**Merged pull requests:**

- Show collapsed categories [\#3](https://github.com/juacas/moodle-mod_listgrades/pull/3) ([juacas](https://github.com/juacas))
- Category names and default intro text. [\#2](https://github.com/juacas/moodle-mod_listgrades/pull/2) ([juacas](https://github.com/juacas))
- Show category names. [\#1](https://github.com/juacas/moodle-mod_listgrades/pull/1) ([juacas](https://github.com/juacas))

## [v1.0.3](https://github.com/juacas/moodle-mod_listgrades/tree/v1.0.3) (2024-01-10)

[Full Changelog](https://github.com/juacas/moodle-mod_listgrades/compare/v1.0.2...v1.0.3)

## [v1.0.2](https://github.com/juacas/moodle-mod_listgrades/tree/v1.0.2) (2024-01-04)

[Full Changelog](https://github.com/juacas/moodle-mod_listgrades/compare/v1.0.1...v1.0.2)

## [v1.0.1](https://github.com/juacas/moodle-mod_listgrades/tree/v1.0.1) (2024-01-04)

[Full Changelog](https://github.com/juacas/moodle-mod_listgrades/compare/v1.0.0b...v1.0.1)

## [v1.0.0b](https://github.com/juacas/moodle-mod_listgrades/tree/v1.0.0b) (2024-01-04)

[Full Changelog](https://github.com/juacas/moodle-mod_listgrades/compare/v1.0.0a...v1.0.0b)

## [v1.0.0a](https://github.com/juacas/moodle-mod_listgrades/tree/v1.0.0a) (2024-01-04)

[Full Changelog](https://github.com/juacas/moodle-mod_listgrades/compare/v1.0.0...v1.0.0a)

## [v1.0.0](https://github.com/juacas/moodle-mod_listgrades/tree/v1.0.0) (2024-01-03)

[Full Changelog](https://github.com/juacas/moodle-mod_listgrades/compare/ab5dbee8164d4665b0590f85e2d5145cfa3e076b...v1.0.0)



\* *This Changelog was automatically generated by [github_changelog_generator](https://github.com/github-changelog-generator/github-changelog-generator)*
