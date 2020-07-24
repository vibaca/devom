Feature: Create a new yearly plan
  In order to have yearlyplans on the platform
  As a Publisher
  I want to create a new yearly plan

  Scenario: A valid non existing yearly plan
#    Given I have the payload:
#      """
#      {
#        "id": "5e0b15ed-b89a-47d5-8a06-9f39720fa71b",
#        "year": 2024
#      }
#      """
    Given I send a POST request to "http://localhost:8030/api/v1/yearly-plans" with body:
    """
    {
        "id": "4c0616e6-cae3-42d1-aa43-d3606b70d9b8",
        "year": 2025
     }
    """
    Then the response status code should be 200
    And the response should be empty