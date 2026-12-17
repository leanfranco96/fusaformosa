# Sistema de Gestión FUSAFOR

Aplicación web desarrollada en **PHP**, **MySQL (`mysqli`)**, **Bootstrap 5** y **jQuery** para la gestión de torneos de futsal de la asociación **FUSAFOR** (Formosa).

## Funcionalidades

- **Autenticación y registro de usuarios**: inicio de sesión con sesiones PHP, registro con validación y contraseñas encriptadas (`password_hash` / `password_verify`), y cierre de sesión seguro.
- **Gestión de Equipos (`equipos/`)**: alta, listado, edición y baja.
- **Gestión de Jugadores (`jugadores/`)**: CRUD completo con asignación dinámica a equipos y visualización por nombre de club.
- **Gestión de Partidos (`partidos/`)**: CRUD completo con selección dinámica de equipo local y visitante, fecha, hora, lugar y resultados.
- **Gestión de Estadísticas (`estadisticas/`)**: CRUD completo de goles y tarjetas amarillas/rojas por jugador y partido.
- **Seguridad**: consultas SQL preparadas (`mysqli_prepare`), protección de sesión en todos los endpoints y escape de salida HTML (`htmlspecialchars`).

## Requisitos

- PHP 8.x con extensión `mysqli`
- MySQL / MariaDB (por ejemplo mediante XAMPP)

## Instalación local (XAMPP)

1. Cloná este repositorio dentro de `C:\xampp\htdocs\` (por ejemplo en `C:\xampp\htdocs\fusafor`).
2. Iniciá **Apache** y **MySQL** desde XAMPP.
3. Importá el esquema de bases de datos desde [`database/schema.sql`](database/schema.sql) en phpMyAdmin o por consola:
   ```sql
   mysql -u root < database/schema.sql
   ```
4. Si tus credenciales de MySQL difieren de `localhost` / `root` sin contraseña, ajustalas en `config.php`.
5. Abrí `http://localhost/fusafor/` en tu navegador, registrá un usuario e iniciá sesión.

## Estructura del proyecto

```text
├── config.php              # Conexiones a BD, control de sesión y helper XSS
├── condb.php               # Wrapper de conexión a login_db
├── index.php               # Redirección a index1.php
├── index1.php              # Pantalla de login y modal de registro
├── login.php               # Validación de credenciales
├── registrar.php           # Alta de usuarios
├── logout.php              # Cierre de sesión
├── home.php                # Panel principal y navegación por módulos
├── database/
│   └── schema.sql          # Estructura de login_db y fusafor_bd
├── equipos/                # CRUD de equipos
├── jugadores/              # CRUD de jugadores
├── partidos/               # CRUD de partidos
├── estadisticas/           # CRUD de estadísticas
├── estilos/                # Hojas de estilo CSS
├── scripts/                # Scripts jQuery (login y carga de módulos)
└── img/                    # Imágenes e íconos
```

## Autores

Tecnicatura Universitaria en Análisis y Diseño de Software — Escuela de Formación Profesional (U.N.a.F.) — **Grupo 11**:

- Del Valle, Micaela Mariel
- Escobedo, Cristian Eduardo
- Franco, Leandro Ramon
- Galeano, Fausto Emmanuel
- Medina, Aldana Belén
