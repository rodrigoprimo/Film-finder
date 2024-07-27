#!/bin/bash
echo Importing test data sample in local test db ...
docker exec -i film-finder-database-1 mariadb -uroot -ppassword analog_finder_test < ./dump/dump-analog_finder_test-202406241731.sql
echo Test db is ready !