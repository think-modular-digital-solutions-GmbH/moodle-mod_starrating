@mod @mod_starrating
Feature: Colour the stars site wide
  In order to match the stars to the look of the site
  As an admin
  I need to set the colour of the stars, of the empty stars and of the activity icon

  Background:
    Given the following "courses" exist:
      | fullname | shortname | format |
      | Course 1 | C1        | topics |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | student1 | Sam       | Student  | student1@example.com |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |
    And the following "activities" exist:
      | activity   | course | name             | section |
      | starrating | C1     | Teaching quality | 1       |

  Scenario: Without a colour the stars and the icon keep their own colours
    When I am on the "Course 1" course page logged in as "student1"
    Then ".starrating-widget.starrating-coloured" "css_element" should not exist
    And "img.activityicon[src*='/mod/starrating/icon.php']" "css_element" should not exist

  Scenario: An admin sets the colour in the plugin settings
    Given I log in as "admin"
    And I navigate to "Plugins > Activity modules > Star rating" in site administration
    When I set the field "Star colour" to "#0f6cbf"
    And I press "Save changes"
    And I am on the "Course 1" course page
    Then ".starrating-widget.starrating-coloured[style*='--starrating-colour: #0f6cbf']" "css_element" should exist
    And ".starrating-widget.starrating-coloured-outline" "css_element" should not exist
    And "img.activityicon[src*='/mod/starrating/icon.php']" "css_element" should not exist

  Scenario: The empty stars and the activity icon take the colour when asked to
    Given the following config values are set as admin:
      | starcolour    | #0f6cbf | mod_starrating |
      | colouroutline | 1       | mod_starrating |
      | colouricon    | 1       | mod_starrating |
    When I am on the "Course 1" course page logged in as "student1"
    Then ".starrating-widget.starrating-coloured.starrating-coloured-outline" "css_element" should exist
    And "img.activityicon[src*='/mod/starrating/icon.php']" "css_element" should exist
