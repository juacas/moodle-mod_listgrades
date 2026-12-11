@mod @mod_listgrades
Feature: Review sessions are private to each student
  Teachers manage all review sessions on a separate page.

  Background:
    Given the following "courses" exist:
      | fullname | shortname | groupmode |
      | Course 1 | C1        | 1         |
    And the following "users" exist:
      | username | firstname | lastname |
      | student1 | Alice     | Student  |
      | student2 | Bob       | Student  |
      | teacher1 | Taylor    | Teacher  |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | student1 | C1     | student        |
      | student2 | C1     | student        |
      | teacher1 | C1     | editingteacher |
    And the following "groups" exist:
      | name    | course | idnumber |
      | Group A | C1     | GA       |
      | Group B | C1     | GB       |
    And the following "group members" exist:
      | user     | group |
      | student1 | GA    |
      | student2 | GB    |
    And the following config values are set as admin:
      | reviewprocess | 1 | listgrades |
    And the following config values are set as admin:
      | texteditors | textarea |
      | enableavailability | 0 |
    And the following config values are set as admin:
      | reviewresponseoptions | I have observations about the review process. | listgrades |
    And the following "activity" exists:
      | activity      | listgrades    |
      | course        | C1            |
      | name          | Grade review  |
      | reviewenabled | 1             |
      | reviewdate    | ##tomorrow##  |

  @javascript
  Scenario: Activity-specific review instructions appear for students and teachers
    Given the following config values are set as admin:
      | defaultreviewinstructions | Default instructions | listgrades |
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And the field "Review process instructions" matches value ""
    And I set the field "Review process instructions" to "Bring your <strong>examination paper</strong>."
    And I press "Save and display"
    Then I should see "Bring your examination paper."
    And ".listgrades-review-instructions strong" "css_element" should exist
    And I follow "Manage reviews"
    And I should see "Bring your examination paper."
    And ".listgrades-review-instructions strong" "css_element" should exist
    And "//div[contains(concat(' ', normalize-space(@class), ' '), ' listgrades-review-instructions ')]/following::h2[normalize-space(.)='Review request history']" "xpath_element" should exist
    And I log out
    When I am on the "Grade review" "listgrades activity" page logged in as student1
    Then I should see "Bring your examination paper."

  @javascript
  Scenario: New activities start with the configured default review instructions
    Given the following config values are set as admin:
      | defaultreviewinstructions | Default instructions | listgrades |
    And I am on the "Course 1" "course" page logged in as admin
    And I turn editing mode on
    When I add a "Grades publication" to section "1" using the activity chooser
    And I expand all fieldsets
    And I set the field "Enable the review process for this activity" to "1"
    Then the field "Review process instructions" matches value "Default instructions"

  @javascript
  Scenario: The teacher can open the currently selected choice
    Given the following "activities" exist:
      | activity | course | name                 |
      | choice   | C1     | First appointments   |
      | choice   | C1     | Second appointments  |
    When I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And "Create a review booking choice" "button" should be visible
    And I set the field "Choice activity for reservations" to "First appointments"
    And "Create a review booking choice" "button" should not be visible
    And "#listgrades-review-choice-link[target='_blank'][rel~='noopener']" "css_element" should be visible
    And I set the field "Choice activity for reservations" to "Second appointments"
    And "Open choice activity in a new tab" "link" should be visible
    And I set the field "Choice activity for reservations" to "Choose"
    Then "Create a review booking choice" "button" should be visible
    And "Open choice activity in a new tab" "link" should not be visible

  @javascript
  Scenario: Pressing Enter in the activity name saves and displays instead of creating a choice
    Given the following "activity" exists:
      | activity | choice              |
      | course   | C1                  |
      | name     | Review appointments |
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And I set the field "Choice activity for reservations" to "Review appointments"
    And I set the field "Name" to "Final exam"
    And I click on "Name" "field"
    When I press the enter key
    Then I should see "Rename the linked choice activity to"
    And I press "Yes"
    Then I should see "Final exam"

  @javascript
  Scenario: Creating a review choice still saves and returns to the course
    Given I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    When I press "Create a review booking choice"
    Then I should see "four half-hour review slots"
    And I should see "each limited to three students"
    And I should see "Anonymous results and available spaces"
    And I click on "Create" "button" in the "Create a review booking choice" "dialogue"
    Then I should see "Review booking for Grade review"

  @javascript
  Scenario: A teacher is warned before creating a choice with an existing title
    Given the following "activity" exists:
      | activity | choice                          |
      | course   | C1                              |
      | name     | Review booking for Grade review |
    When I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And I press "Create a review booking choice"
    Then I should see "A choice with this title already exists in the course"
    And I click on "Cancel" "button" in the "Create a review booking choice" "dialogue"

  @javascript
  Scenario: Offer to rename the linked choice after changing the activity name
    Given the following "activity" exists:
      | activity | choice              |
      | course   | C1                  |
      | name     | Review appointments |
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And I set the field "Choice activity for reservations" to "Review appointments"
    And I press "Save and return to course"
    And I am on the "Grade review" "listgrades activity editing" page
    And I set the field "Name" to "Final exam"
    When I press "Save and return to course"
    Then I should see "Rename the linked choice activity to"
    And I should see "Review booking for Final exam"
    And I press "Yes"
    And I should see "Review booking for Final exam"

  @javascript
  Scenario: Declining the rename saves the new List Grades name and keeps the choice name
    Given the following "activity" exists:
      | activity | choice              |
      | course   | C1                  |
      | name     | Review appointments |
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And I set the field "Choice activity for reservations" to "Review appointments"
    And I press "Save and return to course"
    And I am on the "Grade review" "listgrades activity editing" page
    And I set the field "Name" to "Final exam"
    When I press "Save and return to course"
    Then I should see "Rename the linked choice activity to"
    And I click on "[data-action='cancel']" "css_element" in the "Rename review booking" "dialogue"
    And I should see "Final exam"
    And I should see "Review appointments"
    And I should not see "Review booking for Final exam"

  @javascript
  Scenario: Offer to regenerate unanswered review slots after changing the review date
    Given the following "activity" exists:
      | activity | choice              |
      | course   | C1                  |
      | name     | Review appointments |
      | option   | Old slot, Other     |
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And I set the field "Choice activity for reservations" to "Review appointments"
    And I press "Save and return to course"
    And I am on the "Grade review" "listgrades activity editing" page
    And I set the field "id_reviewdate_year" to "2031"
    When I press "Save and return to course"
    Then I should see "Replace all options in the linked choice"
    And I press "Yes"
    And I am on the "Review appointments" "choice activity" page
    And I should not see "Old slot"

  @javascript
  Scenario: Changing the review time explains why an answered choice cannot be rescheduled
    Given the following "activity" exists:
      | activity | choice              |
      | course   | C1                  |
      | name     | Review appointments |
      | option   | Slot 1, Slot 2      |
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And I set the field "Choice activity for reservations" to "Review appointments"
    And I press "Save and return to course"
    And I am on the "Review appointments" "choice activity" page logged in as student1
    And I choose "Slot 1" from "Review appointments" choice activity
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I set the field "id_reviewdate_hour" to "12"
    And I set the field "id_reviewdate_year" to "2031"
    When I press "Save and return to course"
    Then I should see "The linked choice has responses, so its review slots cannot be regenerated."
    And I click on "OK" "button" in the "Update review time slots" "dialogue"
    And I am on the "Review appointments" "choice activity" page logged in as student1
    And I should see "Slot 1"

  @javascript
  Scenario: Late choice reservations and cancellations are recorded as late
    Given the following "activity" exists:
      | activity    | choice              |
      | course      | C1                  |
      | name        | Review appointments |
      | allowupdate | 1                   |
      | option      | Slot 1, Slot 2      |
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And I set the field "Choice activity for reservations" to "Review appointments"
    And I set the field "id_reviewdate_year" to "2020"
    And I press "Save and return to course"
    And I click on "No" "button" in the "Update review time slots" "dialogue"
    And I am on the "Review appointments" "choice activity" page logged in as student1
    When I choose "Slot 1" from "Review appointments" choice activity
    And I am on the "Grade review" "listgrades activity" page
    Then I should see "Your review request has been recorded." in the ".listgrades-review-student" "css_element"
    And I should see "(Late)" in the ".listgrades-review-student" "css_element"
    And I follow "Review appointments"
    And I follow "Remove my choice"
    And I am on the "Grade review" "listgrades activity" page
    And I should see "Request cancelled (Late)"

  @javascript
  Scenario: Students request reviews directly after the linked choice has closed
    Given the following "activity" exists:
      | activity  | choice              |
      | course    | C1                  |
      | name      | Review appointments |
      | timeclose | ##yesterday##       |
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And I set the field "Choice activity for reservations" to "Review appointments"
    And I press "Save and return to course"
    When I am on the "Grade review" "listgrades activity" page logged in as student1
    Then I should not see "Use the following choice activity to request or cancel"
    And ".listgrades-review-student a[href*='/mod/choice/view.php']" "css_element" should not exist
    And I press "Request a review"
    And I should see "Your review request has been recorded"
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I press "Save and return to course"
    And I am on the "Grade review" "listgrades activity" page logged in as student1
    And I should see "Your review request has been recorded"
    And I press "Cancel review request"
    And I should see "Your review request was cancelled"

  @javascript
  Scenario: Students can request and cancel directly after the linked choice is deleted
    Given the following "activity" exists:
      | activity | choice              |
      | course   | C1                  |
      | name     | Review appointments |
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "Manage reservations with a choice activity" to "1"
    And I set the field "Choice activity for reservations" to "Review appointments"
    And I press "Save and return to course"
    And I turn editing mode on
    And I delete "Review appointments" activity
    When I am on the "Grade review" "listgrades activity" page logged in as student1
    And I press "Request a review"
    Then I should see "Your review request has been recorded"
    And I press "Cancel review request"
    And I should see "Your review request was cancelled"

  Scenario: Students see only their own review comments
    Given I am on the "Grade review" "listgrades activity" page logged in as student1
    And I should not see "The review has already started. If you request a review now, your request will be late."
    And I press "Request a review"
    And I log out
    And I am on the "Grade review" "listgrades activity" page logged in as student2
    And I press "Request a review"
    And I log out
    When I am on the "Grade review" "listgrades activity" page logged in as teacher1
    Then I should not see "Alice Student"
    And I should see "2 review requests"
    And I follow "Manage reviews"
    And I should see "Review" in the ".breadcrumb" "css_element"
    And "Grade review" "link" should exist in the ".breadcrumb" "css_element"
    And ".breadcrumb a[href*='/mod/listgrades/view.php?id=']" "css_element" should exist
    And I should see "Alice"
    And I should see "Bob"
    And I should not see "Published grade:"
    And I set the field "comment" in the "Alice" "table_row" to "Alice private comment"
    And I click on "Add comment" "button" in the "Alice" "table_row"
    And I set the field "comment" in the "Bob" "table_row" to "Bob private comment"
    And I click on "Add comment" "button" in the "Bob" "table_row"
    And I log out
    And I am on the "Grade review" "listgrades activity" page logged in as student1
    Then I should see "Alice private comment"
    And I should not see "Bob private comment"
    And I should not see "Manage reviews"

  Scenario: A student can request a review after the scheduled date
    Given the following "activity" exists:
      | activity      | listgrades    |
      | course        | C1            |
      | name          | Past review   |
      | reviewenabled | 1             |
      | reviewdate    | ##yesterday## |
    When I am on the "Past review" "listgrades activity" page logged in as student1
    Then I should see "You have not requested a review."
    And I should not see "The review date has not yet arrived."
    And I should see "The review has already started. If you request a review now, your request will be late."
    And "Request a review" "button" should exist
    When I press "Request a review"
    Then I should see "Your review request has been recorded"
    And "Record completion of the review" "button" should exist
    And "Request a review" "button" should not exist

  @javascript
  Scenario: Cancellation and a new request preserve the review conversation
    Given I am on the "Grade review" "listgrades activity" page logged in as student1
    And I press "Request a review"
    And I log out
    And I am on the "Grade review" "listgrades activity" page logged in as teacher1
    And I follow "Manage reviews"
    And I set the field "comment" in the "Alice" "table_row" to "A retained comment"
    And I click on "Add comment" "button" in the "Alice" "table_row"
    And I log out
    And I am on the "Grade review" "listgrades activity" page logged in as student1
    When I press "Cancel review request"
    Then I should see "A retained comment"
    And I should see "Request cancelled" in the ".listgrades-review-chat" "css_element"
    And I press "Request a review"
    And I should see "A retained comment"
    And I should see "Request cancelled" in the ".listgrades-review-chat" "css_element"
    And I log out
    And I am on the "Grade review" "listgrades activity" page logged in as teacher1
    And I follow "Manage reviews"
    And ".listgrades-review-history:not([open])" "css_element" should exist in the "Alice" "table_row"
    And I should not see "A retained comment" in the "Alice" "table_row"
    And I click on ".listgrades-review-history summary" "css_element" in the "Alice" "table_row"
    And I should see "A retained comment" in the "Alice" "table_row"
    And I should see "Request cancelled" in the "Alice" "table_row"
    And I click on ".listgrades-review-history summary" "css_element" in the "Alice" "table_row"
    And I should not see "A retained comment" in the "Alice" "table_row"
    And "Add comment" "button" should exist in the "Alice" "table_row"

  Scenario: The review date can be displayed without enabling the review process
    Given the following config values are set as admin:
      | reviewprocess | 0 | listgrades |
    And the following "activity" exists:
      | activity   | listgrades       |
      | course     | C1               |
      | name       | Review date only |
      | reviewdate | ##tomorrow##     |
      | footer     | End of report    |
    When I am on the "Review date only" "listgrades activity" page logged in as student1
    Then I should see "Review date"
    And I should see "End of report"
    And I should not see "Grade review process"
    And "//*[contains(@class, 'generalbox') and contains(., 'Review date')]/following-sibling::*[contains(., 'End of report')]" "xpath_element" should exist
    And I log out
    And I am on the "Review date only" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I should see "Review date"

  Scenario: A review response does not reveal grades after publication closes
    Given I am on the "Grade review" "listgrades activity" page logged in as student1
    And I press "Request a review"
    And I log out
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "id_reviewdate_year" to "2020"
    And I set the field "id_closedate_enabled" to "1"
    And I set the field "id_closedate_year" to "2020"
    And I press "Save and display"
    And I log out
    When I am on the "Grade review" "listgrades activity" page logged in as student1
    And I set the field "I have observations about the review process." to "1"
    And I press "Record completion of the review"
    Then I should see "I have observations about the review process."
    And I should see "✓ I have observations about the review process."
    And I should not see "Published grade:"

  @javascript
  Scenario: An incomplete review response shows a friendly validation message
    Given I am on the "Grade review" "listgrades activity" page logged in as student1
    And I press "Request a review"
    And I log out
    And I am on the "Grade review" "listgrades activity editing" page logged in as admin
    And I expand all fieldsets
    And I set the field "id_reviewdate_year" to "2020"
    And I press "Save and display"
    And I log out
    And I am on the "Grade review" "listgrades activity" page logged in as student1
    And I set the field "Comments" to "My review comment"
    When I press "Record completion of the review"
    Then I should see "Select at least one option." in the ".alert-danger" "css_element"
    And the field "Comments" matches value "My review comment"
    And I set the field "I have observations about the review process." to "1"
    And I press "Record completion of the review"
    And I should see "My review comment"
    And I should see "I have observations about the review process."
    And I should see "Published grade:"
    And "Record completion of the review" "button" should not exist
    And I log out
    And I am on the "Grade review" "listgrades activity" page logged in as teacher1
    And I follow "Manage reviews"
    And I click on ".listgrades-review-history summary" "css_element" in the "Alice" "table_row"
    And I should see "My review comment"
    And I should see "I have observations about the review process."
    And I should see "Published grade:"
    And I click on "Allow another student response" "button" in the "Alice" "table_row"
    And the following config values are set as admin:
      | reviewresponseoptions | I have seen my assessment work and received explanations. | listgrades |
    And I log out
    And I am on the "Grade review" "listgrades activity" page logged in as student1
    And I should see "My review comment"
    And "My review comment" "text" should appear before "Record completion of the review" "button"
    And I set the field "I have seen my assessment work and received explanations." to "1"
    And I set the field "Comments" to "My second response"
    And I press "Record completion of the review"
    Then I should see "My review comment"
    And I should see "My second response"
    And I should see "I have observations about the review process."
    And I should see "I have seen my assessment work and received explanations."
    And "Record completion of the review" "button" should not exist
