@plan @list-plans
Feature: List YearlyPlan
  In order to list YearlyPlans on the platform
  As a reader
  I want to list YearlyPlans

  Background:
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "821665f1-ab0e-419c-9037-eb73bd4823cc",
        "title": "plan 2070",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "year": 2070,
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"        
     }
    """
    Given I send a POST request to "/yearly-plans" with body:
    """
    {
        "id": "7f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2071",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "year": 2071,
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"  
     }
    """
  Scenario: A valid List YearlyPlans
    When I send a GET request to "/yearly-plans"
    Then the response status code should be 200
    And the response content should be:
    """
    [
      {
        "id": "7f30ed42-367b-46eb-acfd-bee455ad8cfc",
        "title": "plan 2071",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "year": 2071,
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"  
      },
      {
        "id": "821665f1-ab0e-419c-9037-eb73bd4823cc",
        "title": "plan 2070",
        "description": "plan description...",
        "coverPhotoUrl": null,
        "year": 2070,
        "authorId": "a40616e6-cae3-42d1-aa43-d3606b70d9b8",
        "publisherId": "b70616e6-cae3-42d1-aa43-d3606b70d9b8"        
      }
    ]
    """