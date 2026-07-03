USE indel_inventario;

ALTER TABLE usuarios 
ADD rol VARCHAR(20) NOT NULL DEFAULT 'user' CHECK (rol IN ('admin', 'user'));

-- usuario específico sea Administrador 
UPDATE usuarios SET rol = 'admin' WHERE email = 'admin@indel.com';