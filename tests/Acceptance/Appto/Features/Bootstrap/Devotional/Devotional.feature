Feature: Get  Devotionals
  In order to get devotionals
  as a reader
  I need to be able to get Devotionals

  Scenario: I try to get Devotionals
    Given I go to "/devotionals"
    Then the response status code should be 200