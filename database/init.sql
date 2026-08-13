USE crud;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    edad INT NOT NULL
);

INSERT INTO usuarios (nombre, correo, edad)
VALUES
('Javier', 'javier@example.com', 37),
('Juan', 'juan@example.com', 25),
('María', 'maria@example.com', 30);