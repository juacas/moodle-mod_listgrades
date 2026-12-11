# Moodle Privacy-Friendly Grade Publishing Plugin

## Overview

The **Moodle Privacy-Friendly Grade Publishing Plugin** allows teachers to publish selected grade items either as a privacy-aware class listing or as a personalised report for the current user. Institutions can control which publication formats are available, while each activity can optionally include visual statistics about the published grades.

## Features

### 1. Selective Grade Publishing

- **Granular Control:** Teachers can choose which grades to publish, offering fine-grained control over the information shared with students.

- **Feedback-Only Rows:** Selecting feedback without its corresponding grade displays only the feedback in the individual report and does not include that grade in the statistics.

- **Group Support:** Students can always see their own published grades, even when separate groups are enabled and they do not belong to a group. With separate course groups, statistics use the selected group; with visible groups or no groups, statistics use all graded students. Listings continue to respect group access restrictions.

### 2. Publication Modes

- **Listing:** Displays the traditional table containing the selected grade items for the course or group. User names and identifiers can be hidden, conditionally displayed, or masked according to the site privacy settings.

- **Individual:** Displays only the current user's grades in a centred table. Each row contains the grade item name, grade and, when selected, feedback. A personalised sentence showing the user's full name appears before the table and the publication date appears below it.

- **Site Policy:** Administrators can allow Listing only, Individual only, or both formats. When both are enabled, administrators can select the default format for new activities. Listing-specific privacy settings are hidden when only Individual publishing is allowed.

### 3. Optional Grade Statistics

Statistics can be enabled independently of the publication mode and therefore displayed in both Listing and Individual views.

- **Overall Results:** Administrators can optionally show the number of assessed students and the number and percentage who achieved the passing grade.

- **Numeric Grades:** Each item can independently include a histogram and a boxplot, grouped in a shaded panel. The boxplot represents the observed distribution. The histogram uses the configured grade-item range, contains no more than 10 bins, favours round interval widths and attempts to place a bin boundary close to the configured passing grade.

- **Text Grade Statistics:** Administrators can add horizontal percentage bars based on Moodle's course grade-letter equivalences. This textual distribution can be displayed together with the numeric histogram and boxplot.

- **Text Scales:** Scale items use a horizontal stacked distribution with totals and percentages for each scale value.

- **Current User Marker:** The user's position is highlighted in the boxplot, histogram and scale distribution with a circular marker containing their profile picture. When a teacher without a grade previews the activity, an illustrative random marker is generated without storing or changing any grade.

- **Privacy Conditions:** Administrators can enforce the safeguards summarised in Spanish Royal Decree 855/2026. When enabled, aggregated statistics are hidden for grade items with five or fewer assessed students and whenever every grade is below the configured passing grade. Pass totals and percentages are not exposed for unanimous results, and distributions are hidden when every assessed student belongs to the same grade band.

- **Silent Student View:** Privacy-restricted statistical blocks are omitted without explanation for students. Teachers always retain the charts and see a prominent red warning explaining why the complete block is hidden from students.
- **Empty Grade Items:** Items without grades are identified for teachers, but their statistical blocks are completely omitted for students.

### 4. Privacy Masking

- **Automatic ID Masking:** The plugin automatically masks personal IDs, hiding some digits to safeguard student privacy.

- **Configurable Masking Options:** Customize the masking process based on institutional policies, ensuring compliance with privacy regulations.

### 5. Transparency and Collaboration

- **Viewing Options:** Listing mode supports transparent publication of peer grades, while Individual mode keeps each student's report private.

- **User-Friendly Interface:** A simple and intuitive interface allows both teachers and students to easily navigate and access the published grades.

### 6. Grade Reviews

Administrators can enable the review process and configure its response options, one option per line. The defaults contain Spanish and English text using the Multilanguage Content (v2) filter syntax, for example `{mlang es}Texto{mlang}{mlang other}Text{mlang}`. Enable the corresponding Moodle filter to display the appropriate language. Each review record retains the original selected option text and filter tags even if the administrator later changes the options.

Administrators can also set default rich-text review instructions for new activities. Teachers can edit these instructions independently for each activity; they appear in the review section and above the review-management page.

#### Review workflow

1. A site administrator enables the review process in the plugin settings. A teacher enables it in the activity, enters a review date and time, and can edit the review instructions.
2. The student requests a review on the activity page, or answers the linked Choice when one is available. A direct request remains possible after the review has started and is identified as late. Before the review starts, a direct request can also be cancelled.
3. Teachers with the review-management capability open **Manage reviews** to see requests and conversations across all groups, add comments and inspect the student's recorded responses. Students can see only their own review history.
4. From the review date onward, a student with an active request selects at least one configured statement, optionally adds a comment and registers the review. The entry includes a snapshot of the selected grade and feedback items if the publication is open to that student at that time. The student cannot submit another response until a teacher explicitly allows one.
5. A teacher may permit another student response; this adds an entry to the existing conversation. A cancellation or a subsequent request does not erase earlier entries. Each student has a separate history.

Teachers can optionally manage reservations through a Choice activity in the same course. A student's first answer creates a review request; removing all answers cancels it. Changing an option or removing only one of several answers does not cancel the request. When saving a linked choice, existing responses are synchronised; the earliest available modification time is used for each new request, because Choice stores modification times rather than original response times. Pending requests without an answer are cancelled, while completed reviews are preserved. Requests and cancellations made after the review date are recorded as late, provided the Choice activity accepts the change. The link is restored when both activities are included in a course backup.

After saving a List Grades activity with a review date, teachers can create and link a Choice from its settings. The confirmation describes the proposed activity. It is placed in the same course section with four half-hour slots for three students each and a later option limited to the number of enrolled students. Its response deadline is the review date; anonymous results and available spaces are visible to students. Teachers can change the options and availability in Choice and open the linked activity in a new tab from the settings form. Students see a link to the linked Choice and an availability notice when applicable. If the Choice is closed, deleted or being deleted, students can request a review directly in List Grades instead. Direct actions after Choice closes remain recorded when reservations are synchronised later.

When a teacher changes the List Grades name, the form offers to rename the linked Choice, including when it already has responses. If the review date or time changes and the Choice has no responses, the form separately offers to replace its options with the standard review slots. This resets the option limits; if the Choice deadline still matches the previous review date, it moves to the new date as well. If the Choice has responses, the form explains why its options cannot be regenerated. Close the Choice to responses while changing its slots: Moodle's Choice submission does not share a lock with this operation, so a concurrent submission cannot be excluded solely by the empty-response check.

When Activity Rescheduler (`local_reschedule`) is installed, teachers can edit the publication opening and closing dates and the independent review-date milestone in its course timeline. Publication date changes also update the activity's calendar events.

#### Security, retention and evidential limitations

- Review actions are appended to the activity's database history with the student, actor, action and server timestamp. The review form stores the actual selected statement texts, their filter tags, the comment and, when available, the published-grade snapshot. A teacher comment or permission for another response is also recorded. The displayed time uses Moodle's user time-zone settings.
- Requests and cancellations synchronised from Choice record the Choice name and, when an existing response is imported, the time of registration as well as the response's available modification time. The latter is not necessarily the original submission time. Moodle review-action events are emitted for recorded actions; whether and for how long they are retained depends on the site's logging configuration.
- Normal review actions do not edit or remove previous entries. Moodle privacy requests can delete a student's history or anonymise an author; activity deletion and an explicit course reset can delete the history. Backups include it only when user data is included. Restoring creates a separate copy; missing authors are anonymised and Choice references are remapped when possible. Protect backups and apply the institution's retention and access policies.
- The history and snapshots are application records, **not cryptographically signed, externally timestamped or tamper-proof**. A database or site administrator, a restored backup, a compromised account or server, and changes to Moodle filters or display settings can affect the records or their presentation. Stored statements retain their original filter tags, but their rendered language and formatting may change. The snapshot is a record generated at response time, not proof that the student actually read or understood the grades.
- These controls support accountability but do not by themselves establish legal validity, identity assurance or compliance. Institutions should assess their own legal and privacy requirements, restrict privileged access, secure and retain logs and backups, and use independent integrity protection or trusted timestamping where required.

## Installation

### Moodle plugin installation

1. Download the plugin ZIP file from the [Moodle Plugins Directory](https://moodle.org/plugins/) or GitHub repository.
2. Upload the ZIP file to the Moodle plugins directory.
3. Install the plugin via the Moodle administrator interface.
4. Configure the plugin settings to align with your institution's privacy and transparency requirements.

### Composer installation

For a Composer-managed Moodle site, install a release containing `composer.json` from the project root:

```bash
composer require juacas/moodle-mod_listgrades
```

The project must allow the `moodle/composer-installer` Composer plugin; it installs List Grades in Moodle's `mod/listgrades` directory. Complete the installation through Moodle's administration interface or upgrade CLI. Moodle 5.2 introduced native Composer-based plugin management; the manual installation method remains available for earlier Moodle versions. Composer obtains release versions from Git tags, while `version.php` remains the authoritative source for Moodle's plugin upgrade checks.

## Usage

1. Create an instance of the activity.
2. Select the grade items and optional feedback fields to publish.
3. Choose Listing or Individual format, subject to the formats enabled by the administrator.
4. Enable or disable grade statistics.
5. Select the publication time window.
6. Set the header, footer and group mode.
7. The grades are published according to the privacy policy configured by the institution.

For detailed review-workflow checks, see the [English](tests/MANUAL_REVIEW_TESTS_en.md) and [Spanish](tests/MANUAL_REVIEW_TESTS_es.md) manual test guides.

## Configuration

- Access the plugin settings in the Moodle administration panel.

- Choose whether Listing, Individual, or both publication formats are allowed.

- When both formats are allowed, choose the default format for new activities.

- Customize privacy masking options, such as ID replacement patterns and masking algorithms.

- Enable or disable the privacy conditions applied to aggregated grade statistics.

- Choose independently whether to show overall pass figures, boxplots, numeric histograms and textual grade distributions.

- Define default settings for new instances.

## Compatibility

The plugin requires Moodle 4.1 or later. The Moodle CI matrix covers Moodle 4.5 and 5.3.

## Support and Feedback

For any issues, questions, or feedback, please [open an issue on GitHub](https://github.com/juacas/moodle-mod_listgrades).

## License

This Moodle plugin is released under the [GNU General Public License](https://www.gnu.org/licenses/gpl-3.0.en.html).

See also
=========

 - [Moodle plugins entry page](http://moodle.org/plugins/view.php?plugin=mod_listgrades)
 - [Moodle.org forum discussion thread](Future)
 - [Tutorial and manuals in English and Spanish](https://juacas.github.io/moodle-mod_listgrades/)

Change log
==========
- v1.0.0 Initial release.
- v1.0.3 AEPD ofuscation method.
- v1.0.4 Show collapsed categories.
- v1.0.5 Show grade items feedback messages.
- v1.0.6 Custom fields suport fixed.
- v1.0.7 Fix error in settings when compact logo is not defined.
- v1.0.8 Fix bug #8. Error when deleting course.
- v1.0.9 Fix bug #9. Error when restoring a course with listgrades activities.
- v1.0.10 Fix bug #10. Error when restoring a course with listgrades activities in Moodle 4.5.
- v1.1.0 Add Individual publication, optional grade statistics, student selection, user markers, publication format controls and customisable course templates.
