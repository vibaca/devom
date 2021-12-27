@plan @publish-plan
Feature: Publish plan
  In order to publish a plan on the platform
  As a Publisher
  I want to publish and see it as published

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


  Scenario: A created plan
    When I send a POST request to "/yearly-plans/aac62f38-46b8-43f2-9526-f0a757275488/publish"
    Then the response status code should be 201
    When I send a GET request to "/yearly-plans/aac62f38-46b8-43f2-9526-f0a757275488"
    Then the response status code should be 200
    And the response content should be:
    """
    {
        "id": "aac62f38-46b8-43f2-9526-f0a757275488",
        "title": "plan 2080",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2080f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 202
     }
    """


  Scenario: A published Plan
    When I send a POST request to "/yearly-plans/aac62f38-46b8-43f2-9526-f0a757275488/publish"
    Then the response status code should be 409


  Scenario: A non existing plan
    When I send a POST request to "/yearly-plans/bbc62f38-46b8-43f2-9526-f0a757275488/publish"
    Then the response status code should be 404