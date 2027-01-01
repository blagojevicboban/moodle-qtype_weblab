@qtype @qtype_weblab
Feature: Preview a WebLab question
  As a teacher
  In order to verify my WebLab questions render cleanly for students
  I need to preview them

  Background:
    Given the following "users" exist:
      | username |
      | teacher  |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | teacher | C1     | editingteacher |
    And the following "question categories" exist:
      | contextlevel | reference | name           |
      | Course       | C1        | Test questions |
    And the following "questions" exist:
      | questioncategory | qtype  | name       | template |
      | Test questions   | weblab | weblab-001 | grid     |

  Scenario: Preview a WebLab question renders its container
    When I am on the "weblab-001" "core_question > preview" page logged in as teacher
    Then ".que.weblab" "css_element" should exist
