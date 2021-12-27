@plan @list-summary-plan
Feature: List Summary Plan
  In order to list summary Plans on the platform
  As a reader
  I want to list summary Plans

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
      ],
      "createdAt": "2021-03-10T17:01:46+00:00"
    }
    """
    # Then the response status code should be 201
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "d80ee3c1-1ea8-48c7-a835-081704729498",
      "title": "Devotional d8",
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
      ],
      "createdAt": "2021-03-10T17:01:46+00:00"
    }
    """
    Given I send a POST request to "/yearly-plans/821665f1-ab0e-419c-9037-eb73bd4823cc/devotionals" with body:
    """
    {
      "devotionalId": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "day": 1
    }
    """
    Given I send a POST request to "/yearly-plans/821665f1-ab0e-419c-9037-eb73bd4823cc/devotionals" with body:
    """
    {
      "devotionalId": "d80ee3c1-1ea8-48c7-a835-081704729498",
      "day": 2
    }
    """
    Given I send a POST request to "/yearly-plans/7f30ed42-367b-46eb-acfd-bee455ad8cfc/devotionals" with body:
    """
    {
      "devotionalId": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "day": 1
    }
    """


  Scenario: A Summary Plan list
    When I send a GET request to "/yearly-plans/summary"
    Then the response status code should be 200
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
        "status": 201,
        "numDevotionals": 2
      },
      {
        "id": "7f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2071",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2071f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 201,
        "numDevotionals": 1
      },
      {
        "id": "8f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2072",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2072f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a50616e6-cae3-42d1-aa43-d3606b70d9a5",
        "publisherId": "b80616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 202,
        "numDevotionals": 0
      }
    ]
    """
