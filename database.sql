CREATE DATABASE digital_address_book;

USE digital_address_book;

CREATE TABLE contacts (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(30) NOT NULL,
    telephone VARCHAR(15) NOT NULL,
    email VARCHAR(50) NOT NULL,
    picture VARCHAR(100) NOT NULL DEFAULT 'no-picture.jpg',
    PRIMARY KEY(id),
    UNIQUE(email)
);

CREATE TABLE notes (
    id INT NOT NULL AUTO_INCREMENT,
    annotations VARCHAR(150) NOT NULL,
    PRIMARY KEY(id)
);