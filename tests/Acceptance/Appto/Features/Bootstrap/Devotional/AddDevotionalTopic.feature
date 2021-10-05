@devotional @add-devotional-topic
Feature: Add Topic
  In order to add a topic to devotional
  As an author
  I want to see Devotional with added topics

  Background:
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string",
      "passage": {
        "text": "string",
        "reference": "string"
      },
      "content": "string",
      "bibleReading": "string",
      "audioUrl": "http://google.com",
      "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "topics": [],
      "createdAt": "2021-03-10T17:01:46+00:00",
      "updatedAt": "2021-03-10T17:01:46+00:00"
    }
    """



  Scenario: To Devotional without topic
    When I send a POST request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498/topics/add" with body:
    """
    {
      "topicId": "3fa85f64-5717-4562-b3fc-2c963f66afa6"
    }
    """
    Then the response status code should be 201
    When I send a GET request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498"
    Then the response content should be:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string",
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
      "status": 100,
      "createdAt": "2021-03-10T17:01:46+00:00",
      "updatedAt": "2021-03-10T17:01:46+00:00"
    }
    """


  Scenario: To Devotional with same topic
    When I send a POST request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498/topics/add" with body:
    """
    {
      "topicId": "3fa85f64-5717-4562-b3fc-2c963f66afa6"
    }
    """
    Then the response status code should be 201
    When I send a GET request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498"
    Then the response content should be:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string",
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
      "status": 100,
      "createdAt": "2021-03-10T17:01:46+00:00",
      "updatedAt": "2021-03-10T17:01:46+00:00"
    }
    """

  Scenario: Adding Other topic
    When I send a POST request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498/topics/add" with body:
    """
    {
      "topicId": "4fa85f64-5717-4562-b3fc-2c963f66afa6"
    }
    """
    Then the response status code should be 201
    When I send a GET request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498"
    Then the response content should be:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string",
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
        "3fa85f64-5717-4562-b3fc-2c963f66afa6",
        "4fa85f64-5717-4562-b3fc-2c963f66afa6"
      ],
      "status": 100,
      "createdAt": "2021-03-10T17:01:46+00:00",
      "updatedAt": "2021-03-10T17:01:46+00:00"
    }
    """


  Scenario: A non existing devotional
    When I send a POST request to "/devotionals/e2aba724-ab76-4cc1-ae9b-71ca39abb27f/topics/add" with body:
    """
    {
      "topicId": "3fa85f64-5717-4562-b3fc-2c963f66afa6"
    }
    """
    Then the response status code should be 404


  Scenario Outline: With invalid values
    When I send a POST request to "/devotionals/<devotionalId>/topics/add" with body:
    """
    {
      "topicId": <topicId>
    }
    """
    Then the response status code should be 400
    Examples:
      | topicId                                | devotionalId                         |
      | ""                                     | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | 1                                      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | false                                  | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | null                                   | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | "invalid-uuid"                         | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | "a50616e6-cae3-42d1-aa43-d3606b70d9a5" | 1                                    |
      | "a50616e6-cae3-42d1-aa43-d3606b70d9a5" | true                                 |
      | "a50616e6-cae3-42d1-aa43-d3606b70d9a5" | invalid-uuid                         |
