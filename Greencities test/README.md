Step 1 : 

Create a database named greencities

create database greencities;

step 2 : 

select the database 

use greencities;

step 3: 

paste this 

SOURCE C:/wamp64/www/greencities/database.sql;

this is the source/file path of the database.sql file

step 4 :

confirm

Show tables

| if successful a table named reviews shall appear

step 5: 

if database.sql does not contain this : 
ALTER TABLE reviews ADD location VARCHAR(150) NULL;

then on sqlconsole add it: 

ALTER TABLE reviews ADD location VARCHAR(150) NULL;

step 6:

Confirm 
show tables
