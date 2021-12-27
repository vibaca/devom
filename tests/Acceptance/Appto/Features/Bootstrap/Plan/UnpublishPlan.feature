@plan @unpublish-plan
Feature: unpublish plan
  In order to unpublish a plan on the platform
  As a Publisher
  I want to unpublish and see it as unpublished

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
    Given I send a POST request to "/yearly-plans/aac62f38-46b8-43f2-9526-f0a757275488/publish"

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


  Scenario: A published plan
    When I send a POST request to "/yearly-plans/aac62f38-46b8-43f2-9526-f0a757275488/unpublish"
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
        "status": 204
     }
    """


  Scenario: A non published Plan
    When I send a POST request to "/yearly-plans/bbc62f38-46b8-43f2-9526-f0a757275488/unpublish"
    Then the response status code should be 409


  Scenario: A non existing plan
    When I send a POST request to "/yearly-plans/eec62f38-46b8-43f2-9526-f0a757275488/unpublish"
    Then the response status code should be 404