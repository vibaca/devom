@plan @create-plan
Feature: Create a new yearly plan
  In order to have yearlyplans on the platform
  As a Publisher
  I want to create a new yearly plan

  Scenario: A valid non existing yearly plan
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "4c0616e6-cae3-42d1-aa43-d3606b70d9b8",
        "year": 2025,
        "title": "plan 2025",
        "coverPhotoUrl": null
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
        "year": 2025,
        "title": "plan 2025",
        "coverPhotoUrl": null
    }
    """
    
  Scenario: A valid existing Yearly Plan, Conflict with duplicated id
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "4c0616e6-cae3-42d1-aa43-d3606b70d9b8",
        "year": 2025,
        "title": "plan 2025",
        "coverPhotoUrl": null
     }
    """
    Then the response status code should be 409

  Scenario: A valid Yearly Plan with invalid year
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "1a9e7993-df97-4de4-a240-cf76e31f2cc3",
        "year": -2000,
        "title": "plan -2000",
        "coverPhotoUrl": null
     }
    """
    Then the response status code should be 400