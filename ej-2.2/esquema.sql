CREATE DATABASE indel_inventario;

USE indel_inventario;
GO

-- tabla productos
CREATE TABLE productos (
    id INT IDENTITY(1,1) PRIMARY KEY, -- IDENTITY reemplaza a AUTO_INCREMENT
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL CHECK (precio >= 0),
    stock INT NOT NULL DEFAULT 0,
    creado_en DATETIME DEFAULT GETDATE() -- DATETIME y GETDATE() reemplazan la sintaxis de MySQL
);

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Cuaderno espiral', '100 hojas, rayado', 2.50, 120),
('Lapicero azul', 'Tinta gel, punta fina', 0.75, 340),
('Calculadora científica', 'Casio fx-82', 18.00, 15);