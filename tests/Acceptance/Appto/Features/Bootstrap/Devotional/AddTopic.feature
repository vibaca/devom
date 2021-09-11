@devotional @add-topic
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
      "topics": [
      ],
      "status": 0
    }
    """



  Scenario: An existing Devotional without topic
    When I send a POST request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498/topics/add" with body:
    """
    {
      "devotionalId": "d90ee3c1-1ea8-48c7-a835-081704729498",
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
      "status": 100
    }
    """    


  Scenario: An existing Devotional with existing topic
    When I send a POST request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498/topics/add" with body:
    """
    {
      "devotionalId": "d90ee3c1-1ea8-48c7-a835-081704729498",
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
      "status": 100
    }
    """

  Scenario: An existing Devotional with other topic
    When I send a POST request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498/topics/add" with body:
    """
    {
      "devotionalId": "d90ee3c1-1ea8-48c7-a835-081704729498",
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
      "status": 100
    }
    """


  Scenario: A non existing devotional
    When I send a POST request to "/devotionals/e2aba724-ab76-4cc1-ae9b-71ca39abb27f/topic/add" with body:
    """
    {
      "devotionalId": "65b6bb4f-856b-42d9-8cf1-c9d27c5d6961",
      "topicId": "3fa85f64-5717-4562-b3fc-2c963f66afa6"
    }
    """
    Then the response status code should be 404