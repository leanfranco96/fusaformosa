-- =========================================================
-- Esquema de bases de datos - Sistema de Gestión FUSAFOR
-- =========================================================

-- 1. Base de datos de autenticación
CREATE DATABASE IF NOT EXISTS `login_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `login_db`;

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_usuario` varchar(50) NOT NULL,
  `contrasena` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Base de datos principal FUSAFOR
CREATE DATABASE IF NOT EXISTS `fusafor_bd`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `fusafor_bd`;

CREATE TABLE IF NOT EXISTS `equipos` (
  `ID_equipo` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(255) NOT NULL,
  `Ciudad` varchar(255) DEFAULT NULL,
  `Tecnico` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`ID_equipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `jugadores` (
  `ID_jugador` int(11) NOT NULL AUTO_INCREMENT,
  `Apellido` varchar(255) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `FechaNacimiento` date DEFAULT NULL,
  `EquipoID` int(11) DEFAULT NULL,
  `Posicion` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID_jugador`),
  KEY `EquipoID` (`EquipoID`),
  CONSTRAINT `jugadores_ibfk_1` FOREIGN KEY (`EquipoID`) REFERENCES `equipos` (`ID_equipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `partidos` (
  `ID_partido` int(11) NOT NULL AUTO_INCREMENT,
  `EquipoLocalID` int(11) DEFAULT NULL,
  `EquipoVisitanteID` int(11) DEFAULT NULL,
  `Fecha` date DEFAULT NULL,
  `Hora` time DEFAULT NULL,
  `Lugar` varchar(255) DEFAULT NULL,
  `ResultadoLocal` int(11) DEFAULT NULL,
  `ResultadoVisitante` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID_partido`),
  KEY `EquipoLocalID` (`EquipoLocalID`),
  KEY `EquipoVisitanteID` (`EquipoVisitanteID`),
  CONSTRAINT `partidos_ibfk_1` FOREIGN KEY (`EquipoLocalID`) REFERENCES `equipos` (`ID_equipo`),
  CONSTRAINT `partidos_ibfk_2` FOREIGN KEY (`EquipoVisitanteID`) REFERENCES `equipos` (`ID_equipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `estadisticas` (
  `ID_estadistica` int(11) NOT NULL AUTO_INCREMENT,
  `JugadorID` int(11) DEFAULT NULL,
  `PartidoID` int(11) DEFAULT NULL,
  `Goles` int(11) DEFAULT NULL,
  `TarjetasAmarillas` int(11) DEFAULT NULL,
  `TarjetasRojas` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID_estadistica`),
  KEY `JugadorID` (`JugadorID`),
  KEY `PartidoID` (`PartidoID`),
  CONSTRAINT `estadisticas_ibfk_1` FOREIGN KEY (`JugadorID`) REFERENCES `jugadores` (`ID_jugador`),
  CONSTRAINT `estadisticas_ibfk_2` FOREIGN KEY (`PartidoID`) REFERENCES `partidos` (`ID_partido`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
