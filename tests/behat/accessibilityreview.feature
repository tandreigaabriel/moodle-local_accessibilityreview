@local @local_accessibilityreview
Feature: Access accessibility review reports
  In order to review course accessibility
  As an authorised user
  I need access to the reports when the site is licensed

  Background:
    Given the following "courses" exist:
      | fullname    | shortname |
      | Test course | C1        |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | student1 | Student   | One      | student@example.com  |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |

  Scenario: An administrator sees the licence notice when unlicensed
    Given I log in as "admin"
    When I visit the accessibility review for "C1"
    Then I should see "A valid licence is required to use this plugin."
    And I should see "Manage licence"

  Scenario: An administrator opens course and site reports
    Given a synthetic accessibility review licence exists
    And I log in as "admin"
    When I visit the accessibility review for "C1"
    Then I should see "Accessibility review"
    And I should see "Queue scan"
    When I visit the accessibility review site report
    Then I should see "Accessibility review"
    And I should see "Test course"

  Scenario: A student cannot view the course report
    Given a synthetic accessibility review licence exists
    And I log in as "student1"
    Then visiting the accessibility review for "C1" reports a permission error
