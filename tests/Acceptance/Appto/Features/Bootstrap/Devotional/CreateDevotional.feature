Feature: Create a new Devotional
  In order to have devotionals on the platform
  As a Publisher
  I want to create a new devotional

  Scenario: A valid non existing devotional
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "07735589-e799-458c-af99-27b38d97b458",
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
      "status": 0
    }
    """
    Then the response status code should be 200
    And the response should be empty
    When I send a "GET" request to "/devotionals/07735589-e799-458c-af99-27b38d97b458"
    Then the response status code should be 200
    And the response content should be:
    """
    {
      "id": "07735589-e799-458c-af99-27b38d97b458",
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

  Scenario: A invalid Devotional, Conflict with duplicated id
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "07735589-e799-458c-af99-27b38d97b458",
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
    Then the response status code should be 409

  Scenario: An invalid Devotional with invalid title
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "066f437f-d56e-4a00-9412-011cfbc35a5b",
      "title": "",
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
    Then the response status code should be 400

  Scenario: An invalid Devotional with invalid content
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "3a45b30e-5e4d-4243-a54a-6eaf2194199d",
      "title": "string",
      "passage": {
          "text": "string",
          "reference": "string"
      },
      "content": "",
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
    Then the response status code should be 400

  Scenario: An invalid Devotional with invalid audioUrl
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "baea9317-bdac-42fd-bfc3-d8cb9e83b5b0",
      "title": "string",
      "passage": {
          "text": "string",
          "reference": "string"
      },
      "content": "string",
      "bibleReading": "string",
      "audioUrl": "www.yahoo.com",
      "authorId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "publisherId": "3fa85f64-5717-4562-b3fc-2c963f66afa6",
      "topics": [
          "3fa85f64-5717-4562-b3fc-2c963f66afa6"
      ],
      "status": 100
    }
    """
    Then the response status code should be 400

  Scenario: An invalid Devotional with invalid topics
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "1ddda12c-132e-4190-8a61-caef7341b73d",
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
          ""
      ],
      "status": 100
    }
    """
    Then the response status code should be 400

  Scenario: A valid Devotional with empty topics
    Given I send a POST request to "/devotionals" with body:
    """
    {
      "id": "5a1a5fef-1cde-4601-b986-0a934c63add7",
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
      "status": 100
    }
    """
    Then the response status code should be 200