-- Création Users et droits
CREATE USER 'admin'@'localhost' IDENTIFIED BY 'admin_password123';
GRANT ALL PRIVILEGES ON notation_films.* TO 'admin'@'localhost';

CREATE USER 'user'@'localhost' IDENTIFIED BY 'user_password123';
GRANT SELECT ON notation_films.* TO 'user'@'localhost';

-- Vérifier les privilèges créés
SHOW GRANTS FOR 'admin'@'localhost';
SHOW GRANTS FOR 'user'@'localhost';
