-- Active: 1784880473929@@127.0.0.1@3306@mysql
CREATE DATABASE colegio;

-- CUIDADO: Esto vaciará los 
DROP TABLE IF EXISTS colegio;


DROP TABLE IF EXISTS rgtro_estudiantes;

USE colegio;

CREATE TABLE rgtro_estudiantes (
    id_estudiante INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(50) NOT NULL,
    identificacion VARCHAR(50) NOT NULL UNIQUE,
    direccion VARCHAR(50) NOT NULL,    
    telefono VARCHAR(20) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    curso VARCHAR(30) NOT NULL   
);

CREATE TABLE rgtro_docentes (
    id_docente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(50) NOT NULL,
    identificacion VARCHAR(50) NOT NULL UNIQUE,
    direccion VARCHAR(50) NOT NULL,    
    telefono VARCHAR(20) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    curso VARCHAR(30) NOT NULL   
);

CREATE TABLE rgtro_horarios (
    id_horario INT AUTO_INCREMENT PRIMARY KEY,
    asignatura VARCHAR(100) NOT NULL,
    docente_identificacion VARCHAR(50) NOT NULL, 
    fecha_inicio DATE NOT NULL,
    fecha_final DATE NOT NULL,    
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    dias_semana VARCHAR(50) NOT NULL,
    comentarios VARCHAR(100),
    CONSTRAINT fk_docente_horario FOREIGN KEY (docente_identificacion) 
        REFERENCES rgtro_docentes(identificacion)
        ON UPDATE CASCADE 
        ON DELETE RESTRICT
);

CREATE TABLE rgtro_notas (
    id_nota INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_identificacion VARCHAR(50) NOT NULL, 
    curso VARCHAR(100) NOT NULL,
    nota1 DECIMAL(5,2) NOT NULL,
    nota2 DECIMAL(5,2) NOT NULL,
    nota3 DECIMAL(5,2) NOT NULL,
    promedio DECIMAL(5,2) NOT NULL,
    CONSTRAINT fk_estudiante_nota FOREIGN KEY (estudiante_identificacion) 
        REFERENCES rgtro_estudiantes(identificacion)
        ON UPDATE CASCADE 
        ON DELETE RESTRICT
);



