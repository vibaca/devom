# DEVOM API
#
Devotional manager microservice


### Requirements
- Docker

### Install

1. [Install Infrastructure](https://gitlab.com/appto/infrastructure/-/tree/master)

2. [Download repository](https://bitbucket.org/appto/devom/src/master)
```
git clone [repository]
```

3. Build or Up container
First build: `make build`
Up service: `make start`

4. Create Database
```
make sh
bin/console d:d:c
bin/console d:m:m --no-interaction
```

5. Load fixtures

```
bin/console d:f:l -n
```


### HOW TO RUN 
*Docker:*

Unit Tests
```
make sh
composer phpunit
```

Acceptance Tests
```
composer behat
```

Test Coverage
1. run coverage
```
make coverage
```
2. Open report
```
./var/test_results/phpunit/coverage/index.html
```


### API DOC

http://localhost:8030/doc/index.html


