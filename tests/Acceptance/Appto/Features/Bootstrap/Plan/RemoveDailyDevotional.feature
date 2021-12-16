@plan @remove-daily-devotional
Feature: Remove Daily Devotional
  In order to remove Daily Devotionals on the platform
  As a reader
  I want to remove a daily devotional

  Background:
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "d01ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string d01",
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
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "d02ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string d02",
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
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "d03ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string d03",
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
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "1048c3cf-d72a-40c5-afd4-7e250b5368f8",
        "title": "plan 2060",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "topicId": "2060f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"   
     }
    """
    Given I send a POST request to "/yearly-plans/1048c3cf-d72a-40c5-afd4-7e250b5368f8/devotionals" with body:
    """
    {
      "devotionalId": "d01ee3c1-1ea8-48c7-a835-081704729498",
      "day": 1
    }
    """
    Given I send a POST request to "/yearly-plans/1048c3cf-d72a-40c5-afd4-7e250b5368f8/devotionals" with body:
    """
    {
      "devotionalId": "d02ee3c1-1ea8-48c7-a835-081704729498",
      "day": 2
    }
    """
    Given I send a POST request to "/yearly-plans/1048c3cf-d72a-40c5-afd4-7e250b5368f8/devotionals" with body:
    """
    {
      "devotionalId": "d03ee3c1-1ea8-48c7-a835-081704729498"
    }
    """


  Scenario: A non last Daily Devotional
    When I send a DELETE request to "/yearly-plans/1048c3cf-d72a-40c5-afd4-7e250b5368f8/devotionals/d01ee3c1-1ea8-48c7-a835-081704729498"
    Then the response status code should be 204
    When I send a GET request to "/yearly-plans/1048c3cf-d72a-40c5-afd4-7e250b5368f8/devotionals"
    Then the response content should be:
    """
    [
        {
            "devotional": {
                "id": "d03ee3c1-1ea8-48c7-a835-081704729498",
                "title": "string d03",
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
            },
            "day": 2
        },
        {
            "devotional": {
                "id": "d02ee3c1-1ea8-48c7-a835-081704729498",
                "title": "string d02",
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
            },
            "day": 1
        }
    ]
    """


  Scenario: A last Daily Devotional
    When I send a DELETE request to "/yearly-plans/1048c3cf-d72a-40c5-afd4-7e250b5368f8/devotionals/d03ee3c1-1ea8-48c7-a835-081704729498"
    Then the response status code should be 204
    When I send a GET request to "/yearly-plans/1048c3cf-d72a-40c5-afd4-7e250b5368f8/devotionals/d03ee3c1-1ea8-48c7-a835-081704729498"
    Then the response status code should be 404


  Scenario: A non existing Daily Devotional
    When I send a DELETE request to "/yearly-plans/1048c3cf-d72a-40c5-afd4-7e250b5368f8/devotionals/0e0ee3c1-1ea8-48c7-a835-081704729498"
    Then the response status code should be 404


  Scenario: A non existing plan
    When I send a DELETE request to "/yearly-plans/0d48c3cf-d72a-40c5-afd4-7e250b5368f8/devotionals/d01ee3c1-1ea8-48c7-a835-081704729498"
    Then the response status code should be 404