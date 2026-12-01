CREATE DATABASE ImobWSBrasil;
use IMOBWSBrasil;

create table Usuario (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) not null,
    password VARCHAR(255) not null,
    registration_date TIMESTAMP not null
    DEFAULT CURRENT_TIMESTAMP,
    last_login_date TIMESTAMP not null
	DEFAULT CURRENT_TIMESTAMP);

create table RealtyType (
	id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL
    );
create table Amenity(
	id int primary key AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL);
create table State (
	id int primary key AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    acronym CHAR(2) NOT NULL);
create table City (
	id int primary key AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL);
create table Neighborhood (
    id int primary key AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL);
create table Realty (
    id INT PRIMARY KEY AUTO_INCREMENT,
    address VARCHAR(150) NOT NULL,
    offer_type ENUM('aluguel', 'venda') NOT NULL,
    rooms_qt INT NOT NULL,
    toilet_qt INT NOT NULL,
    suite_qt INT NOT NULL,
    parkingspace_qt INT NOT NULL,
    value DECIMAL(10,2),
    comments TEXT,
    stateId INT NOT NULL,
    neighborhoodId INT NOT NULL,
    realtyTypeId INT NOT NULL,
    area INT,
	FOREIGN KEY (stateId) REFERENCES State(id),
	FOREIGN KEY (neighborhoodId) REFERENCES Neighborhood(id),
	FOREIGN KEY (realtyTypeId) REFERENCES RealtyType(id));
create table Images (
	id int primary key AUTO_INCREMENT,
    filepath VARCHAR(50) NOT NULL,
    upload_date TIMESTAMP
    DEFAULT CURRENT_TIMESTAMP NOT NULL,
    isThumbnail BOOLEAN NOT NULL,
    realtyId INT NOT NULL,
	FOREIGN KEY (realtyId) REFERENCES Realty(id)); 