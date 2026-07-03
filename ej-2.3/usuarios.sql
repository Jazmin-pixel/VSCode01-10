USE indel_inventario;

CREATE TABLE usuarios (
    id INT IDENTITY(1,1) PRIMARY KEY, -- Reemplaza AUTO_INCREMENT de MySQL
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    ultimo_login DATETIME NULL,
    creado_en DATETIME DEFAULT GETDATE() -- Reemplaza TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);