@plan @list-plan
Feature: List Plan
  In order to list Plans on the platform
  As a reader
  I want to list Plans

  Background:
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "821665f1-ab0e-419c-9037-eb73bd4823cc",
        "title": "plan 2070",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2070f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9a4",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b7"        
     }
    """
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "7f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2071",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2071f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8"  
     }
    """
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "8f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2072",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2072f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8"  
     }
    """
    Given I send a POST request to "/yearly-plans/8f30ed42-367b-46eb-acfd-bee455ad8cfc/publish"


  Scenario: list plans
    When I send a GET request to "/yearly-plans"
    Then the response status code should be 200
#    And the response content should be:
    And the response content contains:
    """
    [
       {
        "id": "821665f1-ab0e-419c-9037-eb73bd4823cc",
        "title": "plan 2070",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2070f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9a4",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b7",
        "status": 201
      },
      {
        "id": "7f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2071",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2071f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 201
      },
      {
        "id": "8f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2072",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2072f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 202
      }
    ]
    """


  Scenario: filtered by author
    When I send a GET request to "/yearly-plans?authorId=a50616e6-cae3-42d1-aa43-d3606b70d9a5"
    Then the response status code should be 200
    And the response content should be:
    """
    [
      {
        "id": "7f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2071",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2071f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 201
      },
      {
        "id": "8f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2072",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2072f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 202
      }
    ]
    """    


  Scenario: filtered by topicId
    When I send a GET request to "/yearly-plans?topicId=2071f630-f0f2-460e-9090-c8850f63be45"
    Then the response status code should be 200
    And the response content should be:
    """
    [
      {
        "id": "7f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2071",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2071f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 201
      }
    ]
    """    


  Scenario: filtered by status
    When I send a GET request to "/yearly-plans?status=202"
    Then the response status code should be 200
    And the response content should be:
    """
    [
      {
        "id": "8f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2072",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2072f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 202
      }
    ]
    """


  Scenario: filtered by author and topicId
    When I send a GET request to "/yearly-plans?authorId=a50616e6-cae3-42d1-aa43-d3606b70d9a5&topicId=2071f630-f0f2-460e-9090-c8850f63be45"
    Then the response status code should be 200
    And the response content should be:
    """
    [
      {
        "id": "7f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2071",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2071f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 201
      }
    ]
    """    


  Scenario: filtered by Devotional
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "Devotional d9",
      "passage": {
        "text": "string",
        "reference": "string"
      },
      "content": "string",
      "bibleReading": "string",
      "audioUrl": "http://google.com",
      "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "topics": [
        "3fa85f64-5717-4562-b3fc-2c963f66afa6"
      ]
    }
    """
    Then the response status code should be 201

    Given I send a POST request to "/yearly-plans/821665f1-ab0e-419c-9037-eb73bd4823cc/devotionals" with body:
    """
    {
      "devotionalId": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "day": 1
    }
    """
    Then the response status code should be 201

    When I send a GET request to "/yearly-plans?devotionalId=d90ee3c1-1ea8-48c7-a835-081704729498"
    Then the response status code should be 200
    And the response content should be:
    """
    [
      {
        "id": "821665f1-ab0e-419c-9037-eb73bd4823cc",
        "title": "plan 2070",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2070f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9a4",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b7",
        "status": 201
      }
    ]
    """    


  Scenario Outline: With invalid filters
    When I send a GET request to "/yearly-plans?devotionalId=<devotionalId>&authorId=<authorId>&topicId=<topicId>&status=<status>"
    Then the response status code should be 400
    Examples:
      | devotionalId                         | status | authorId                             | topicId                              |
      |                                      | 100    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | 1                                    | 100    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | false                                | 100    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | invalid-uuid                         | 100    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |        | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | 0      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | true   | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | wip    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
