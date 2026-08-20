CREATE DATABASE IF NOT EXISTS bd_usuarios;

USE bd_usuarios;

CREATE TABLE IF NOT EXISTS usuarios (
    id_users INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NULL,
    apellidos VARCHAR(100) NULL
);


-- ==========================================
-- INSERTAR USUARIO
-- ==========================================

DROP PROCEDURE IF EXISTS InsertarUsuario;

DELIMITER //

CREATE PROCEDURE InsertarUsuario (
    IN p_nombre VARCHAR(100),
    IN p_apellidos VARCHAR(100)
)
BEGIN
    INSERT INTO usuarios (nombre, apellidos)
    VALUES (p_nombre, p_apellidos);
END //

DELIMITER ;


-- ==========================================
-- ELIMINAR USUARIO
-- ==========================================

DROP PROCEDURE IF EXISTS EliminarUsuario;

DELIMITER //

CREATE PROCEDURE EliminarUsuario (
    IN p_id INT
)
BEGIN
    DELETE FROM usuarios
    WHERE id_users = p_id;
END //

DELIMITER ;


-- ==========================================
-- OBTENER TODOS LOS USUARIOS
-- ==========================================

DROP PROCEDURE IF EXISTS ObtenerUsuarios;

DELIMITER //

CREATE PROCEDURE ObtenerUsuarios()
BEGIN
    SELECT id_users, nombre, apellidos
    FROM usuarios;
END //

DELIMITER ;


-- ==========================================
-- ACTUALIZAR USUARIO
-- ==========================================

DROP PROCEDURE IF EXISTS ActualizarUsuario;

DELIMITER //

CREATE PROCEDURE ActualizarUsuario (
    IN p_id INT,
    IN p_nombre VARCHAR(100),
    IN p_apellidos VARCHAR(100)
)
BEGIN
    UPDATE usuarios
    SET nombre = p_nombre,
        apellidos = p_apellidos
    WHERE id_users = p_id;
END //

DELIMITER ;


-- ==========================================
-- BUSCAR USUARIOS POR NOMBRE
-- ==========================================

DROP PROCEDURE IF EXISTS ObtenerUsuariosLike;

DELIMITER //

CREATE PROCEDURE ObtenerUsuariosLike (
    IN p_nombre VARCHAR(100)
)
BEGIN
    SELECT id_users, nombre, apellidos
    FROM usuarios
    WHERE nombre LIKE CONCAT('%', p_nombre, '%');
END //

DELIMITER ;
