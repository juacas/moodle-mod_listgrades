# Manual test guide: grade reviews

This guide covers the review workflow in **List Grades**, both with direct requests and with reservations using a **Choice** activity (`mod_choice`). The results stated are expected results; creating this document does not mean the tests have been executed.

## Preparation

Use a test course, not a live course: the tests create requests, comments and persistent records, and some cases involve deleting activities or data. The interface may vary slightly depending on the Moodle version, theme and language. Dates and times are displayed in the user's time zone.

1. Use an administrator account, a teacher with permission to manage reviews, and two students, **Ana** and **Bruno**, enrolled in the same course. It is advisable to assign them to separate groups to check isolation and management across groups.
2. In the gradebook, create a numeric item **Exam**, with a maximum of 100, and assign, for example, 13 to Ana and 75 to Bruno. Add different feedback for each. To test missing grades, also create an ungraded item.
3. In the List Grades administration settings, enable **Enable the grade review process**. Note the original value of **Review response options** before changing it and restore it afterwards. Options are configured one per line.
4. Create an individual-mode activity named **Exam grades**. Select the grade and feedback for **Exam**, keep its publication period open and set a future **Review date**. Enable **Enable the review process for this activity**, leaving Choice-based reservations disabled initially.
5. To test multilingual text, enable the filter compatible with the tags used, for example Multilanguage Content (v2) for `{mlang ...}`, and configure English and Spanish.

To simulate the passage of time, a teacher can edit the review date and set it in the past. Do not change the server clock. Existing records retain their dates and late status; changing the review date afterwards must not rewrite them. To repeat a case from scratch, create another test activity or course.

## 1. Enabling the process and setting the date

### R01. Global setting disabled

1. Disable the global review-process setting and edit a List Grades activity.
2. Check that the **Review date** can be configured, but the process cannot be enabled for the activity.
3. Open the activity as a student while publication is open.

**Expected result:** the date appears before the footer and no review requests, comments or response form are displayed. Re-enable the global setting for the remaining cases.

### R02. Activity setting and required date

1. With the global setting enabled, try to enable the review process in the activity without setting a review date.
2. Save and check the validation message. Enter a future date and save again.
3. Create or edit another activity with a review date but with its review process disabled.

**Expected result:** the first activity requires a date when its review process is enabled. The second can display the date without offering the review process.

## 2. Direct requests and teacher management

### R03. Request and cancel before the review

1. Log in as Ana, open **Exam grades** and check her grade and feedback.
2. Press **Request a review**.
3. Check the request confirmation with its date and time, the notice that the review date has not yet arrived, and the **Cancel review request** button.
4. Cancel the request and request a review again.

**Expected result:** cancellation changes the status but does not erase the history. The new request becomes active, and the earlier request, cancellation and new request remain in chronological order in the history.

### R04. Multiple students and the teacher's table

1. Request a review as Bruno too. If separate groups were created, ensure Ana and Bruno belong to different groups.
2. Open the activity as the teacher and check the count before **Manage reviews**. It must count active requests, not every historical event.
3. Open **Manage reviews**. Check that the teacher can manage both groups' sessions.
4. Check the user picture, profile link, separate first-name and last-name columns, status with date and time, and sorting by first name, last name and status. Check the link back to the activity and the **Review** breadcrumb.
5. Expand and collapse each student's history.

**Expected result:** each student has a separate row; histories are independent and can be expanded and collapsed. A cancelled request remains in the table with its status and history, but does not increase the active-request count.

### R05. Teacher comments and privacy between students

1. Add the comment “Private comment for Ana” to Ana's row and “Private comment for Bruno” to Bruno's row.
2. Expand both histories and check the author and date/time of each comment.
3. Log in separately as Ana and Bruno and open the activity.
4. As a student, try to open the teacher's review-management URL directly.

**Expected result:** each student sees only the messages in their own session; the teacher can see both histories. A student cannot access the management page or add comments to another user's session. An empty teacher comment must be rejected.

### R06. Late direct request

1. In an activity without a linked Choice, set the review date in the past.
2. Log in as a student without an active request and check the notice that the review has started.
3. Press **Request a review** and inspect the status and history.

**Expected result:** the button remains available and the request is recorded as **Late**. Once the review has started, direct cancellation is no longer offered for an active request; the response form becomes available.

## 3. Outcome, evidence and another response

### R07. Response form validation

1. With an active request for Ana and a past review date, log in as Ana. Check that the form appears after the history.
2. Enter a comment and press **Record completion of the review** without selecting an option.
3. Select one or more options, for example “I have seen my assessment work and received explanations”, and submit the form.

**Expected result:** step 2 shows **Select at least one option**, without a technical exception, and retains the entered comment. Step 3 records one response with the selected options preceded by ✓, the comment and the date/time. The form disappears and another response cannot be submitted until the teacher permits it. Repeat with another student without a comment: they must also be able to record the outcome by selecting at least one option.

### R08. Snapshot of published grades

1. Before Ana submits her response, check the content visible in her report: item name, `13/100` and her feedback. If applicable, include an ungraded item and another selected only for feedback.
2. Record the review outcome and check for **Published grade:** in the same conversation entry as the options and comment. It must reflect the items, grades and feedback actually published for Ana, including empty values where applicable.
3. Change Ana's grade or feedback in the gradebook and check the history again as the student and as the teacher.

**Expected result:** the current report may reflect the new grade, but the evidence recorded when she responded retains the previous value and does not add a separate date inside the grade text. The response time appears on the history entry.

### R09. Publication closed when responding

1. Create an active request, set the review date in the past and close the grade-publication period before the student responds.
2. As the student, record the outcome by selecting an option.

**Expected result:** the review process remains accessible and the response is recorded, but grades the student could not see at the time are not included in the evidence.

### R10. Allow another response

1. On the management page, find a recorded response and press **Allow another student response** in its row.
2. Log in as that student, check that the earlier history is still visible and submit a second response with different options and comment.
3. Return to the teacher's management page and expand the history.

**Expected result:** the student gets a new opportunity; both responses and their respective evidence remain in the conversation with their dates. The form disappears again after the second response. No opportunity is opened for another student.

### R11. Configurable options and filters

1. Configure two review options, one per line, with translations, for example `{mlang es}Opción de prueba{mlang}{mlang other}Test option{mlang}`.
2. With the appropriate filter enabled, check the form and history in English and Spanish; record a response.
3. Change or remove that option in the administration settings. If necessary, use **Allow another student response** and submit a response with a new option.

**Expected result:** text is displayed according to the active language and filter. The earlier record retains the text and tags selected at the time, even if the configuration subsequently changes; the new response uses the current options.

## 4. Reservations with Choice

### R12. Create and link a Choice

1. Check that **Manage reservations with a choice activity** is available even when no Choice activities exist in the course.
2. In an unsaved List Grades activity, enable the review process and Choice reservations and try to use **Create a review booking choice**.
3. First save the activity with a future review date, edit it again and press the creation button. Check the proposed title and confirm.
4. Check that the changes are saved and you return to the course. Open the new **Review booking for [List Grades name]** activity.

**Expected result:** before the activity is saved, a notice asks the user to save it; afterwards, the Choice is created and linked in the same section. Its description explains the booking and links to List Grades and the gradebook. There are four consecutive half-hour slots starting at the review date, limited to 3 responses each, and a fifth “From …” option whose limit is the number of actively enrolled students. The response deadline initially matches the review date. Results are always displayed anonymously and available places are shown.

### R13. Duplicate name and form link

1. With a Choice already using the proposed title, press the creation button again in the List Grades settings.
2. Check the duplicate-name warning and cancel; verify that no additional activity was created.
3. Select an existing Choice and check that **Create a review booking choice** disappears and **Open choice activity in a new tab** appears. Open it and verify the activity in the new tab; change the selection and check that the button points to the newly selected activity. Clear the selection and verify that the create button returns.

**Expected result:** the warning lets the teacher continue or cancel. The link matches the selected Choice, and the selector excludes activities that have been deleted or are being deleted.

### R14. Request, change slot and cancellation

1. With an open Choice linked, log in as Ana, open List Grades and follow the link to the Choice.
2. Choose a slot, return to List Grades and check that a request is active.
3. If Choice allows changes, select a different slot and check that no duplicate request is created and the existing request is not cancelled.
4. Remove the Choice response and return to List Grades. If Choice allows multiple responses, first check that removing only one does not cancel the request while another remains.

**Expected result:** selecting a slot requests a review, and removing all pending responses cancels it. The history retains both actions and identifies the related student, the person who performed the action, and the source Choice when it is visible to the viewer. The teacher can see the trace in the corresponding session.

### R15. Synchronise existing responses

1. Create a Choice and respond as Ana before linking it to List Grades. Note the response modification date available in Moodle.
2. Link the Choice in the settings of an activity with reviews enabled and save.
3. Check Ana's status and history; save the settings again without changing her response.

**Expected result:** the existing response is synchronised as a request without duplication when saved again. The synchronised request uses the response modification date available in Choice, which is not necessarily the date of the first response. Completed reviews and their evidence are retained.

### R16. Availability, late actions and deletion

1. Configure a linked Choice with a future opening time and then with a past closing time. In each case, open List Grades as a student and follow the link.
2. To test late actions, configure a Choice that accepts changes after the List Grades review date. Select and then remove a response, as allowed by Choice.
3. Hide the Choice from the student and check how its link and name are handled in the history. Finally, delete the Choice in the test course and return to List Grades.

**Expected result:** before a visible Choice opens, List Grades reports its opening time and retains the link. Once the response deadline has passed, students use the direct List Grades request flow; their direct actions remain intact after synchronisation. Requests or cancellations accepted after the review date are recorded as **Late**. A hidden Choice is not treated as deleted: the student sees an unavailable notice and its name is not exposed if they cannot view it. If it is deleted or being deleted, students can request a review directly in List Grades.

## 5. Audit trail and administration

### R17. Event logging

1. In a test course, make a request, cancel it, make a new request and submit a student response; also add a teacher comment and allow another response.
2. Open Moodle's logs, filtering by activity, users and time range.

**Expected result:** actions generate review events identifying the person who performed them and the related student where applicable. Compare dates and action types with the history. A Choice response also records its source in the List Grades history.

### R18. Personal data export and deletion — optional

1. Only in a disposable environment and with an account authorised for data requests, export Ana's data after completing a review with a comment and grade evidence.
2. Check that the export includes her history and does not contain private content from Bruno's session. Also check that Ana is not shown the name of a Choice she cannot view.
3. Process deletion of Ana's data using Moodle's privacy tools and check that her history is removed without deleting Bruno's. If the teacher's data is deleted, verify that their identity is anonymised in retained student messages in accordance with Moodle's privacy API.

**Expected result:** export respects the user and context, and deletion affects only the authorised data. **This test deletes data and must not be run with real users or courses.**

### R19. Backup, restore and reset — optional

1. In a test course, create a backup including users, List Grades and the linked Choice. Restore it to another course with users included.
2. Check each student's history, evidence and link to the restored Choice. If restoring without one of the components or without users, inspect the backup options and do not assume their data was included.
3. Only if cleanup needs to be tested, reset the course with **Delete grade review process history** selected.

**Expected result:** when both modules and user data are restored, sessions and the corresponding link are retained. Reset with that option deletes review histories from the test course. **Do not reset a live course.**

## Execution record

For each run, record the Moodle and plugin versions, PHP version, browser, language, time zone, date, test users and relevant settings. Mark each case **Passed**, **Failed** or **Not run**, together with the steps, screenshots without real data and any difference between expected and observed results. Restore global settings and remove test resources only when authorised.
