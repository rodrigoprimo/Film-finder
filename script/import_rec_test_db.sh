#!/bin/bash
echo Creating and importing test data sample in rec test db ...

docker exec -i docker_compose-database-1 mariadb -uroot -ppassword -c 'DROP DATABASE analog_finder_rec_test;'
docker exec -i docker_compose-database-1 mariadb -uroot -ppassword -c 'CREATE DATABASE analog_finder_rec_test;'
# docker exec -i docker_compose-database-1 mariadb -uroot -ppassword analog_finder_rec_test < ../dump/dump-analog_finder-202406092017_base.sql 
docker exec -i docker_compose-database-1 mariadb -uroot -ppassword analog_finder_rec_test < ../dump/dump-product_202406161436_rec_test.sql
