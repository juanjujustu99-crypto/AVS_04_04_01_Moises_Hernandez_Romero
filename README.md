# AVS.04.04.01 - Sistema de inventario

Aplicacion web para administrar productos, usuarios y perfiles.

## Tecnologias

- PHP 8.2
- MySQL / MariaDB
- HTML5
- CSS3
- Apache
- XAMPP

## Funcionalidades

- Registro de usuarios.
- Inicio y cierre de sesion.
- Control de acceso por perfiles.
- Administracion de productos.
- Registro, actualizacion y eliminacion de productos.
- Carga de fotografias.
- Actualizacion de fotografia de perfil.

## Base de datos

Nombre: ER04

Tablas:
- usuarios
- perfil
- productos
- categorias

El respaldo se encuentra en database/ER04.sql.

## Instalacion local

1. Copiar la carpeta a htdocs.
2. Crear la base de datos ER04.
3. Importar database/ER04.sql.
4. Configurar config/credenciales.php.
5. Iniciar Apache y MySQL desde XAMPP.
6. Abrir http://localhost/AVS_04_04_01/login.php

## Seguridad

Las credenciales se mantienen en un archivo
privado excluido del control de versiones.

El registro publico asigna automaticamente
el perfil de usuario normal.