DROP TABLE IF EXISTS articles;
CREATE TABLE articles
(
  id              smallint unsigned NOT NULL auto_increment,
  publicationDate date NOT NULL,   
  categoryId      smallint unsigned NOT NULL,
  title           varchar(255) NOT NULL,                     
  summary         text NOT NULL,                             
  content         mediumtext NOT NULL,
  active          tinyint(1) NOT NULL,                      
 
  PRIMARY KEY     (id)
);


DROP TABLE IF EXISTS categories;
CREATE TABLE categories
(
  id              smallint unsigned NOT NULL auto_increment,
  name            varchar(255) NOT NULL,
  description     text NOT NULL, 
  
  PRIMARY KEY     (id)
);

DROP TABLE IF EXISTS users;
CREATE TABLE users
(
  id              smallint unsigned NOT NULL auto_increment,
  username        varchar(255) NOT NULL,
  password        varchar(255) NOT NULL,
  active          tinyint(1) NOT NULL

  PRIMARY KEY     (id)
);
