-- =====================================================================
--  BookManager · Base de datos "dblibreria" (versión ligera)
--  Tablas: publicadores, tiendas, titulos
--
--  LOCAL (XAMPP): importa este archivo tal cual en phpMyAdmin.
--  INFINITYFREE: NO se puede crear la BD con CREATE DATABASE.
--     1) Crea la BD desde el panel ("MySQL Databases").
--     2) Abre phpMyAdmin, selecciónala y borra/omite las 2 líneas
--        marcadas con [SOLO LOCAL] antes de importar.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS dblibreria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; -- [SOLO LOCAL]
USE dblibreria; -- [SOLO LOCAL]

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS titulos;
DROP TABLE IF EXISTS tiendas;
DROP TABLE IF EXISTS publicadores;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- Editoriales
-- ---------------------------------------------------------------------
CREATE TABLE publicadores (
    id_pub      CHAR(4)      NOT NULL,
    nombre_pub  VARCHAR(40)  NOT NULL,
    ciudad      VARCHAR(20)  NULL,
    estado      CHAR(2)      NULL,
    pais        VARCHAR(30)  NULL DEFAULT 'USA',
    PRIMARY KEY (id_pub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO publicadores (id_pub, nombre_pub, ciudad, estado, pais) VALUES
('0736', 'Ediciones Aurora',        'Boston',       'MA', 'USA'),
('0877', 'Grupo Editorial Ceiba',   'Washington',   'DC', 'USA'),
('1389', 'Libros del Algoritmo',    'Berkeley',     'CA', 'USA'),
('1622', 'Prensa Cinco Lagos',      'Chicago',      'IL', 'USA'),
('1756', 'Casa Ramona',             'Dallas',       'TX', 'USA'),
('9901', 'Editorial Montaña Azul',  'Tegucigalpa',  NULL, 'Honduras'),
('9952', 'Scootney Libros',         'Nueva York',   'NY', 'USA');

-- ---------------------------------------------------------------------
-- Tiendas
-- ---------------------------------------------------------------------
CREATE TABLE tiendas (
    id_tienda         CHAR(4)      NOT NULL,
    nombre_tienda     VARCHAR(40)  NOT NULL,
    direccion_tienda  VARCHAR(40)  NULL,
    ciudad            VARCHAR(20)  NULL,
    estado            CHAR(2)      NULL,
    cod_postal        CHAR(5)      NULL,
    PRIMARY KEY (id_tienda)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO tiendas (id_tienda, nombre_tienda, direccion_tienda, ciudad, estado, cod_postal) VALUES
('6380', 'Librería El Faro',          '788 Calle Catamaugus',  'Seattle',   'WA', '98056'),
('7066', 'Páginas y Café',            '567 Av. Pasadena',      'Tustin',    'CA', '92789'),
('7067', 'Noticias & Libros',         '577 Calle Primera',     'Los Gatos', 'CA', '96745'),
('7131', 'Doc-U-Mat: Calidad',        '24-A Avenida Rodeo',    'Remulade',  'WA', '98014'),
('7896', 'Distribuidora Fricativa',   '89 Calle Madison',      'Fremont',   'CA', '90019'),
('8042', 'Bookbeat',                  '679 Calle Carson',      'Portland',  'OR', '89076');

-- ---------------------------------------------------------------------
-- Títulos (libros)
-- ---------------------------------------------------------------------
CREATE TABLE titulos (
    id_titulo       VARCHAR(6)     NOT NULL,
    titulo          VARCHAR(80)    NOT NULL,
    tipo            VARCHAR(12)    NOT NULL DEFAULT 'sin_definir',
    id_pub          CHAR(4)        NULL,
    precio          DECIMAL(10,2)  NULL,
    avance          DECIMAL(10,2)  NULL,
    regalias        INT            NULL,
    ventas_anuales  INT            NULL,
    notas           VARCHAR(200)   NULL,
    fecha_pub       DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_titulo),
    KEY idx_titulos_pub (id_pub),
    CONSTRAINT fk_titulos_publicadores FOREIGN KEY (id_pub)
        REFERENCES publicadores (id_pub) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT chk_precio_positivo CHECK (precio IS NULL OR precio >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, regalias, ventas_anuales, notas, fecha_pub) VALUES
('BU1032', 'Guía del ejecutivo ocupado para bases de datos', 'negocios',    '1389', 19.99, 5000.00, 10, 4095,  'Una visión general de los sistemas de bases de datos disponibles.', '2021-06-12'),
('BU1111', 'Cocinando con computadoras',                     'negocios',    '1389', 11.95, 5000.00, 10, 3876,  'Consejos para aprovechar al máximo los recursos electrónicos.',     '2021-06-09'),
('BU2075', '¡No estés estresado!',                           'negocios',    '0736',  2.99,10125.00, 24, 18722, 'Técnicas para manejar el estrés en el trabajo.',                     '2022-06-30'),
('MC2222', 'Delicias de la cocina centroamericana',           'cocina',      '0877', 19.99,    0.00, 12, 2032,  'Recetas tradicionales de la región.',                               '2022-06-09'),
('MC3021', 'El microondas gourmet',                          'cocina',      '0877',  2.99,15000.00, 24, 22246, 'Recetas rápidas y sencillas para el día a día.',                     '2023-06-18'),
('PC1035', 'Pero, ¿es amigable para el usuario?',            'informatica', '1389', 22.95, 7000.00, 16, 8780,  'Diseño de interfaces centrado en las personas.',                    '2023-06-30'),
('PC8888', 'Secretos de Silicon Valley',                     'informatica', '1389', 20.00, 8000.00, 10, 4095,  'Historias detrás de las empresas tecnológicas.',                    '2024-06-12'),
('PS2091', '¿Es la ira el enemigo?',                         'psicologia',  '0736', 10.95, 2275.00, 12, 2045,  'Estudio sobre los efectos de la ira en la vida cotidiana.',         '2024-06-15'),
('PS7777', 'Equilibrio emocional',                           'psicologia',  '0736',  7.99, 4000.00, 10, 3336,  'Herramientas para el manejo de emociones.',                         '2025-06-12'),
('NV0001', 'La ciudad de los pinos',                         'novela',      '9901', 14.50, 3000.00, 12, 1580,  'Novela ambientada en Tegucigalpa.',                                 '2025-09-01');
