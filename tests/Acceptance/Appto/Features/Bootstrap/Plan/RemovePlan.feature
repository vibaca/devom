Feature: Remove a yearly plan
  In order to remove a yearlyplan on the platform
  As a Publisher
  I want to remove a yearly plan

  Background:
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "bac62f38-46b8-43f2-9526-f0a757275488",
        "year": 2080,
        "title": "plan 2080",
        "coverPhotoUrl": null
     }
    """
    Given I send a DELETE request to "/yearly-plans/bac62f38-46b8-43f2-9526-f0a757275488"

  Scenario: An empty List YearlyPlans
    When I send a GET request to "/yearly-plans"
    Then the response status code should be 200
    And the response content should be:
    """
    {}
    """