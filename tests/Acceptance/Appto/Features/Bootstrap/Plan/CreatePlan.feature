@plan @create-plan
Feature: Create a new yearly plan
  In order to have plans on the platform
  As a Publisher
  I want to create a new plan

  Scenario: A valid non existing plan
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "4c0616e6-cae3-42d1-aa43-d3606b70d9b8",
        "title": "plan 2025",
        "description": "plan description",
        "coverPhotoUrl": null,
        "topicId": "2025f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"
     }
    """
    Then the response status code should be 201
    And the response should be empty
    When I send a "GET" request to "/yearly-plans/4c0616e6-cae3-42d1-aa43-d3606b70d9b8"
    Then the response status code should be 200
    And the response content should be:
    """
    {
        "id": "4c0616e6-cae3-42d1-aa43-d3606b70d9b8",
        "title": "plan 2025",
        "description": "plan description",
        "coverPhotoUrl": null,
        "topicId": "2025f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8",
        "status": 201
    }
    """



  Scenario: A valid existing Yearly Plan, Conflict with duplicated id
    When I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "4c0616e6-cae3-42d1-aa43-d3606b70d9b8",
        "title": "plan 2025",
        "description": "plan description",
        "coverPhotoUrl": null,
        "topicId": "2025f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"
    }
    """
    Then the response status code should be 409



  Scenario: A valid existing Yearly Plan, Conflict with duplicated title
    When I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "3c0616e6-cae3-42d1-aa43-d3606b70d9b8",
        "title": "plan 2025",
        "description": "plan description",
        "coverPhotoUrl": null,
        "topicId": "2025f630-f0f2-460e-9090-c8850f63be45",
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"
    }
    """
    Then the response status code should be 409


  Scenario Outline: With invalid values
    When I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": <id>,
        "title": <title>,
        "description": <description>,
        "authorId": <authorId>,
        "publisherId": <publisherId>,
        "topicId": <topicId>,
        "coverPhotoUrl": <cover_photo_url>
     }
    """
    Then the response status code should be 400
    Examples:
      | id                                    | title        | description   | cover_photo_url     | authorId                              | publisherId                           | topicId                               |
      | 0                                     | "plan title" | "Description" | "http://domain.com" | "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | true                                  | "plan title" | "Description" | "http://domain.com" | "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | null                                  | "plan title" | "Description" | "http://domain.com" | "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | ""                                    | "plan title" | "Description" | "http://domain.com" | "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      |                                       | "plan title" | "Description" | "http://domain.com" | "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "01ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|              | "Description" | "http://domain.com" | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| ""           | "Description" | "http://domain.com" | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| null         | "Description" | "http://domain.com" | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| 0            | "Description" | "http://domain.com" | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| 9.99         | "Description" | "http://domain.com" | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| false        | "Description" | "http://domain.com" | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "plan title" | "Description" |                     | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "plan title" | "Description" | 0                   | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "plan title" | "Description" | false               | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "plan title" | "Description" | "text"              | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
#      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "plan title" | "Description" | "http://domain"     | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
#      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "plan title" | "Description" | "http://.com"       | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|
      | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "plan title" | "Description" | "domain.com"        | "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"| "06ee1f66-a940-4ff6-ad54-45cf09fe6a2b"|