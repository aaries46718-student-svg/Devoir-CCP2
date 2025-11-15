DROP DATABASE IF EXISTS films_ratings;

CREATE DATABASE films_ratings
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE films_ratings;

CREATE TABLE Internautes (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL
);

CREATE TABLE Film (
    id_film INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL
);

CREATE TABLE Notation (
    id_notation INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_film INT NOT NULL,
    note FLOAT CHECK(note >= 0 AND note <= 10),
    FOREIGN KEY (id_user) REFERENCES Internautes(id_user) ,
    FOREIGN KEY (id_film) REFERENCES Film(id_film)
);
