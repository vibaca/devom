@devotional @list-devotional
Feature: List devotionals
  In order to list devotionals on the platform
  As a reader
  I want to list devotionals

  Background:
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "01735589-e799-458c-af99-27b38d97b458",
      "title": "string 01",
      "passage": {
        "text": "string",
        "reference": "string"
      },
      "content": "string",
      "bibleReading": "string",
      "audioUrl": "http://apto.dev",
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
      "id": "02735589-e799-458c-af99-27b38d97b458",
      "title": "string 02",
      "passage": {
        "text": "string",
        "reference": "string"
      },
      "content": "string",
      "bibleReading": "string",
      "audioUrl": "http://apto.dev",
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
      "id": "03735589-e799-458c-af99-27b38d97b458",
      "title": "string 03",
      "passage": {
        "text": "string",
        "reference": "string"
      },
      "content": "string",
      "bibleReading": "string",
      "audioUrl": "http://apto.dev",
      "authorId": "7fa85f64-5717-4562-b3fc-2c963f66afa6",
      "publisherId": "7fa85f64-5717-4562-b3fc-2c963f66afa6",
      "topics": [
        "8fa85f64-5717-4562-b3fc-2c963f66afa6",
        "8da85f64-5717-4562-b3fc-2c963f66afa6"
      ],
      "createdAt": "2021-03-10T17:01:46+00:00"
    }
    """

  Scenario: Out offset Pagination
    When I send a GET request to "/devotionals?limit=2&offset=4"
    Then the response status code should be 200
    """
    {
      "meta": {
        "total": 3,
        "limit": 2,
        "offset": 4
      },
      "items": []
    }
    """

  Scenario: A valid pagination
    When I send a GET request to "/devotionals?limit=2&offset=0"
    Then the response status code should be 200
    And the response content should be:
    """
    {
      "meta": {
        "total": 3,
        "limit": 2,
        "offset": 0
      },
      "items": [
        {
          "id": "01735589-e799-458c-af99-27b38d97b458",
          "title": "string 01",
          "passage": {
            "text": "string",
            "reference": "string"
          },
          "content": "string",
          "bibleReading": "string",
          "audioUrl": "http://apto.dev",
          "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "topics": [
            "3fa85f64-5717-4562-b3fc-2c963f66afa6"
          ],
          "status": 100,
          "createdAt": "2021-03-10T17:01:46+00:00",
          "updatedAt": "2021-03-10T17:01:46+00:00"
        },
        {
          "id": "02735589-e799-458c-af99-27b38d97b458",
          "title": "string 02",
          "passage": {
            "text": "string",
            "reference": "string"
          },
          "content": "string",
          "bibleReading": "string",
          "audioUrl": "http://apto.dev",
          "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "topics": [
            "3fa85f64-5717-4562-b3fc-2c963f66afa6"
          ],
          "status": 100,
          "createdAt": "2021-03-10T17:01:46+00:00",
          "updatedAt": "2021-03-10T17:01:46+00:00"
        }
      ]
    }
    """

  Scenario: Without filter
    When I send a GET request to "/devotionals"
    Then the response status code should be 200
    And the response content should be:
    """
    {
      "meta": {
        "total": 3,
        "limit": 100,
        "offset": 0
      },
      "items": [
        {
          "id": "01735589-e799-458c-af99-27b38d97b458",
          "title": "string 01",
          "passage": {
            "text": "string",
            "reference": "string"
          },
          "content": "string",
          "bibleReading": "string",
          "audioUrl": "http://apto.dev",
          "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "topics": [
            "3fa85f64-5717-4562-b3fc-2c963f66afa6"
          ],
          "status": 100,
          "createdAt": "2021-03-10T17:01:46+00:00",
          "updatedAt": "2021-03-10T17:01:46+00:00"
        },
        {
          "id": "02735589-e799-458c-af99-27b38d97b458",
          "title": "string 02",
          "passage": {
            "text": "string",
            "reference": "string"
          },
          "content": "string",
          "bibleReading": "string",
          "audioUrl": "http://apto.dev",
          "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "topics": [
            "3fa85f64-5717-4562-b3fc-2c963f66afa6"
          ],
          "status": 100,
          "createdAt": "2021-03-10T17:01:46+00:00",
          "updatedAt": "2021-03-10T17:01:46+00:00"
        },
        {
          "id": "03735589-e799-458c-af99-27b38d97b458",
          "title": "string 03",
          "passage": {
            "text": "string",
            "reference": "string"
          },
          "content": "string",
          "bibleReading": "string",
          "audioUrl": "http://apto.dev",
          "authorId": "7fa85f64-5717-4562-b3fc-2c963f66afa6",
          "publisherId": "7fa85f64-5717-4562-b3fc-2c963f66afa6",
          "topics": [
            "8fa85f64-5717-4562-b3fc-2c963f66afa6",
            "8da85f64-5717-4562-b3fc-2c963f66afa6"
          ],
          "status": 100,
          "createdAt": "2021-03-10T17:01:46+00:00",
          "updatedAt": "2021-03-10T17:01:46+00:00"
        }
      ]
    }
    """


  Scenario: Filtered by author
    When I send a GET request to "/devotionals?authorId=3fa85f64-5717-4562-b3fc-2c963f66afa6"
    Then the response status code should be 200
    And the response content should be:
    """
    {
      "meta": {
        "total": 2,
        "limit": 100,
        "offset": 0
      },
      "items": [
        {
          "id": "01735589-e799-458c-af99-27b38d97b458",
          "title": "string 01",
          "passage": {
            "text": "string",
            "reference": "string"
          },
          "content": "string",
          "bibleReading": "string",
          "audioUrl": "http://apto.dev",
          "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "topics": [
            "3fa85f64-5717-4562-b3fc-2c963f66afa6"
          ],
          "status": 100,
          "createdAt": "2021-03-10T17:01:46+00:00",
          "updatedAt": "2021-03-10T17:01:46+00:00"
        },
        {
          "id": "02735589-e799-458c-af99-27b38d97b458",
          "title": "string 02",
          "passage": {
            "text": "string",
            "reference": "string"
          },
          "content": "string",
          "bibleReading": "string",
          "audioUrl": "http://apto.dev",
          "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
          "topics": [
            "3fa85f64-5717-4562-b3fc-2c963f66afa6"
          ],
          "status": 100,
          "createdAt": "2021-03-10T17:01:46+00:00",
          "updatedAt": "2021-03-10T17:01:46+00:00"
        }
      ]
    }
    """

  Scenario: Filtered by topic
    When I send a GET request to "/devotionals?topicId=8da85f64-5717-4562-b3fc-2c963f66afa6"
    Then the response status code should be 200
    And the response content should be:
    """
    {
      "meta": {
        "total": 1,
        "limit": 100,
        "offset": 0
      },
      "items": [
        {
          "id": "03735589-e799-458c-af99-27b38d97b458",
          "title": "string 03",
          "passage": {
            "text": "string",
            "reference": "string"
          },
          "content": "string",
          "bibleReading": "string",
          "audioUrl": "http://apto.dev",
          "authorId": "7fa85f64-5717-4562-b3fc-2c963f66afa6",
          "publisherId": "7fa85f64-5717-4562-b3fc-2c963f66afa6",
          "topics": [
            "8fa85f64-5717-4562-b3fc-2c963f66afa6",
            "8da85f64-5717-4562-b3fc-2c963f66afa6"
          ],
          "status": 100,
          "createdAt": "2021-03-10T17:01:46+00:00",
          "updatedAt": "2021-03-10T17:01:46+00:00"
        }
      ]
    }
    """


  Scenario Outline: With invalid pagination
    When I send a GET request to "/devotionals?limit=<limit>&offset=<offset>"
    Then the response status code should be 400
    Examples:
      | limit   | offset |
      |         | 100    |
      | one     | 100    |
      | true    | 100    |
      | 100+    | 100    |
      | 0       | 100    |
      | 10      |        |
      | 10      | -10    |
      | 10      | false  |
      | 10      | wip    |

  Scenario Outline: With invalid filters
    When I send a GET request to "/devotionals?authorId=<authorId>&topicId=<topicId>&status=<status>"
    Then the response status code should be 400
    Examples:
      | authorId                             | status | topicId                              |
      |                                      | 100    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | 1                                    | 100    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | false                                | 100    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | invalid-uuid                         | 100    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |        | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | 0      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | true   | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
      | a50616e6-cae3-42d1-aa43-d3606b70d9a5 | wip    | a50616e6-cae3-42d1-aa43-d3606b70d9a5 |
