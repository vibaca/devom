Feature: Get  Categories
  In order to get categories
  as a reader
  I need to be able to get categories

  Scenario: I try to get Categories
    Given I go to "/categories"
    Then the response status code should be 200