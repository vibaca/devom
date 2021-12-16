@devotional @update-devotional
Feature: Update Devotional
  In order to update devotionals on the platform
  As a Publisher
  I want to update devotionals


  Background:
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string d9",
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
      "createdAt": "2021-03-10T17:01:46+00:00"
    }
    """

    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "d80ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string d8",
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
      "createdAt": "2021-03-10T17:01:46+00:00"
    }
    """


  Scenario: Change title, passage, content and bibleReading
    When I send a PUT request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498" with body:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "title",
      "passage": {
        "text": "passage text",
        "reference": "reference"
      },
      "content": "content",
      "bibleReading": "Mateo 6:33",
      "audioUrl": "http://google.com",
      "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "topics": []
    }
    """
    Then the response status code should be 204
    And the response should be empty
    When I send a "GET" request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498"
    Then the response status code should be 200
    And the response content contains:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "title",
      "passage": {
        "text": "passage text",
        "reference": "reference"
      },
      "content": "content",
      "bibleReading": "Mateo 6:33",
      "audioUrl": "http://google.com",
      "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "topics": [],
      "status": 100,
      "createdAt": "2021-03-10T17:01:46+00:00"
    }
    """


  Scenario: Change topics
    When I send a PUT request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498" with body:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "title",
      "passage": {
        "text": "passage text",
        "reference": "reference"
      },
      "content": "content",
      "bibleReading": "Mateo 6:33",
      "audioUrl": "http://google.com",
      "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "topics": [
        "3fa85f64-5717-4562-b3fc-2c963f66afa6",
        "4fa85f64-5717-4562-b3fc-2c963f66afa6"
      ]
    }
    """
    Then the response status code should be 204
    And the response should be empty
    When I send a "GET" request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498"
    Then the response status code should be 200
    And the response content contains:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "title",
      "passage": {
        "text": "passage text",
        "reference": "reference"
      },
      "content": "content",
      "bibleReading": "Mateo 6:33",
      "audioUrl": "http://google.com",
      "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "topics": [
        "3fa85f64-5717-4562-b3fc-2c963f66afa6",
        "4fa85f64-5717-4562-b3fc-2c963f66afa6"
      ],
      "status": 100,
      "createdAt": "2021-03-10T17:01:46+00:00"
    }
    """


  Scenario: An existing title
    When I send a PUT request to "/devotionals/d90ee3c1-1ea8-48c7-a835-081704729498" with body:
    """
    {
      "id": "d90ee3c1-1ea8-48c7-a835-081704729498",
      "title": "string d8",
      "passage": {
        "text": "passage text",
        "reference": "reference"
      },
      "content": "content",
      "bibleReading": "string",
      "audioUrl": "http://google.com",
      "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "topics": [
        "3fa85f64-5717-4562-b3fc-2c963f66afa6"
      ]
    }
    """
    Then the response status code should be 409



  Scenario Outline: With invalid values
    When I send a PUT request to "/devotionals/<id>" with body:
    """
    {
      "id": "<id>",
      "title": <title>,
      "passage": {
          "text": <passage_text>,
          "reference": <passage_reference>
      },
      "content": <content>,
      "bibleReading": <bible_reading>,
      "audioUrl": <audio_url>,
      "authorId": <author_id>,
      "publisherId": <publisher_id>,
      "topics": <topics>
    }
    """
    Then the response status code should be 400
    Examples:
      | id                                    | title   | passage_text | passage_reference | content | bible_reading | audio_url | topics  | author_id                              | publisher_id                           |
      | 0                                     | "title" | "passage"    | "reference"       | "...."  | null          | null      | []      | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | true                                  | "title" | "passage"    | "reference"       | "...."  | null          | null      | []      | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | null                                  | "title" | "passage"    | "reference"       | "...."  | null          | null      | []      | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | 01ee1f66-a940-4ff6-ad54-45cf09fe6a2b  | null    | "passage"    | "reference"       | "...."  | null          | null      | []      | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | 02ee1f66-a940-4ff6-ad54-45cf09fe6a2b  | 2.79    | "passage"    | "reference"       | "...."  | null          | null      | []      | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | 03ee1f66-a940-4ff6-ad54-45cf09fe6a2b  | false   | "passage"    | "reference"       | "...."  | null          | null      | []      | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | 04ee1f66-a940-4ff6-ad54-45cf09fe6a2b  | true    | "passage"    | "reference"       | "...."  | null          | null      | []      | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | 05ee1f66-a940-4ff6-ad54-45cf09fe6a2b  |         | "passage"    | "reference"       | "...."  | null          | null      | []      | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | 06ee1f66-a940-4ff6-ad54-45cf09fe6a2b  | "title" | "passage"    | "reference"       | "...."  | null          | null      |         | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | 07ee1f66-a940-4ff6-ad54-45cf09fe6a2b  | "title" | "passage"    | "reference"       | "...."  | null          | null      | true    | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | 08ee1f66-a940-4ff6-ad54-45cf09fe6a2b  | "title" | "passage"    | "reference"       | "...."  | null          | null      | 10      | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
      | 09ee1f66-a940-4ff6-ad54-45cf09fe6a2b  | "title" | "passage"    | "reference"       | "...."  | null          | null      |         | "bd1a1c79-1cb4-47fd-8909-f94f4a48965f" | "cd31d6e5-4b7d-4051-8e9a-1ef9e56e32c6" |
