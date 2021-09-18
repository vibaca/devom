@plan @remove-plan
Feature: Remove a yearly plan
  In order to remove a yearlyplan on the platform
  As a Publisher
  I want to remove a yearly plan

  Background:
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "aac62f38-46b8-43f2-9526-f0a757275488",
        "title": "plan 2080",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2080f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"
     }
    """
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "bbc62f38-46b8-43f2-9526-f0a757275488",
        "title": "plan 2081",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2081f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"
     }
    """

  Scenario: An existing empty YearlyPlan
    When I send a DELETE request to "/yearly-plans/aac62f38-46b8-43f2-9526-f0a757275488"
    Then the response status code should be 204
    When I send a GET request to "/yearly-plans/aac62f38-46b8-43f2-9526-f0a757275488"
    Then the response status code should be 404


  Scenario: An existing YearlyPlan with devotionals
    When I send a POST request to "/yearly-plans/bbc62f38-46b8-43f2-9526-f0a757275488/devotionals" with body:
    """
    {
      "devotionalId": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "day": 1
    }
    """
    When I send a DELETE request to "/yearly-plans/bbc62f38-46b8-43f2-9526-f0a757275488"
    Then the response status code should be 204
    When I send a GET request to "/yearly-plans/bbc62f38-46b8-43f2-9526-f0a757275488"
    Then the response status code should be 404