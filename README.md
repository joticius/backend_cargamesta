# backend_cargamesta

CARGAMESTA - BACKEND
====================

Sistema Web de Control de Rutas y Transporte de Carga
Arquitectura basada en Microservicios con Slim Framework

REQUISITOS PREVIOS
==================

Instalar antes de comenzar:

1. PHP 8.0 o superior
   Descargar: https://www.php.net/downloads
   Verificar: php -v

2. Composer (Gestor de dependencias)
   Descargar: https://getcomposer.org/download/
   Verificar: composer --version

3. MySQL o MariaDB
   Opción 1: MySQL Community Server https://dev.mysql.com/downloads/mysql/
   Opción 2: MariaDB https://mariadb.org/download/
   Verificar: mysql --version

4. Git
   Descargar: https://git-scm.com/downloads
   Verificar: git --version


INSTALACIÓN DEL PROYECTO
=========================

Paso 1: Clonar o descargar el repositorio
------------------------------------------

git clone https://github.com/tu-usuario/backend_cargamesta.git
cd backend_cargamesta

Paso 2: Instalar dependencias PHP
----------------------------------

composer install

Esto creará la carpeta vendor/ con todas las librerías necesarias.

Paso 3: Configurar variables de entorno
----------------------------------------

Crear archivo .env en la raíz del proyecto con:

DB_HOST=localhost
DB_PORT=3306
DB_USER=root
DB_PASSWORD=
DB_NAME_AUTH=cargamesta_auth
DB_NAME_CONDUCTORES=cargamesta_conductores
DB_NAME_VEHICULOS=cargamesta_vehiculos
DB_NAME_RUTAS=cargamesta_rutas
DB_NAME_VIAJES=cargamesta_viajes

APP_PORT=8000
APP_HOST=localhost

Paso 4: Crear las bases de datos
---------------------------------

Opción A: Usando línea de comandos MySQL

mysql -u root -p < database_auth.sql
mysql -u root -p < database_cond.sql
mysql -u root -p < database_vehi.sql
mysql -u root -p < database_ruta.sql
mysql -u root -p < database_viaj.sql

Opción B: Usando MySQL Workbench o similar
1. Abrir cliente MySQL
2. Conectarse como root
3. Ejecutar cada archivo SQL por separado

Paso 5: Verificar estructura
-----------------------------

Carpetas que deben existir:

backend_cargamesta/
├── app/
│   ├── Controllers/        (controladores de cada microservicio)
│   ├── Models/             (modelos y ORM)
│   ├── Middleware/         (autenticación y validación)
│   ├── Config/             (configuración de BD)
│   └── Routes/             (definición de rutas)
├── public/
│   └── index.php           (punto de entrada)
├── vendor/                 (librerías descargadas)
├── composer.json           (dependencias del proyecto)
├── .env                    (variables de entorno)
├── .gitignore              (archivos a ignorar en git)
└── README.md               (este archivo)

EJECUTAR EL PROYECTO
====================

Opción 1: Servidor PHP Built-in (RECOMENDADO - Sin Apache)
------------------------------------------------------------

cd backend_cargamesta

php -S localhost:8000 -t public

Luego acceder a: http://localhost:8000

Para detener el servidor: Presionar Ctrl+C

Opción 2: Ejecutar con puerto diferente
-----------------------------------------

php -S 127.0.0.1:8001 -t public

Acceder a: http://127.0.0.1:8001

Opción 3: Ejecutar todos los microservicios simultáneamente
-------------------------------------------------------------

En terminales separadas, ejecutar en cada carpeta de microservicio:

Terminal 1 (ms-auth):
php -S localhost:8000 -t public

Terminal 2 (ms-conductores):
php -S localhost:8001 -t public

Terminal 3 (ms-vehiculos):
php -S localhost:8002 -t public

Terminal 4 (ms-rutas):
php -S localhost:8003 -t public

Terminal 5 (ms-viajes):
php -S localhost:8004 -t public

ESTRUCTURA DE MICROSERVICIOS
=============================

1. ms-auth (Puerto 8000)
   Responsabilidad: Autenticación y gestión de sesiones
   Endpoints: POST /login, POST /logout, GET /validate

2. ms-conductores (Puerto 8001)
   Responsabilidad: CRUD de conductores
   Endpoints: GET /conductores, POST /conductores, PUT /conductores/:id, DELETE /conductores/:id

3. ms-vehiculos (Puerto 8002)
   Responsabilidad: CRUD de vehículos
   Endpoints: GET /vehiculos, POST /vehiculos, PUT /vehiculos/:id, DELETE /vehiculos/:id

4. ms-rutas (Puerto 8003)
   Responsabilidad: Gestión de rutas y programación
   Endpoints: Rutas CRUD + Programación de viajes

5. ms-viajes (Puerto 8004)
   Responsabilidad: Seguimiento operativo de viajes
   Endpoints: Iniciación, actualización y finalización de viajes

TESTING DE ENDPOINTS
====================

Usando Thunder Client o REST Client en VS Code:

Ejemplo de prueba de login:
POST http://localhost:8000/login
Content-Type: application/json

{
  "usuario": "admin",
  "contrasena": "admin123"
}

Para más detalles, ver ENDPOINTS.md

TROUBLESHOOTING
===============

Problema: "Class not found"
Solución: Ejecutar composer install nuevamente
         composer dump-autoload

Problema: "SQLSTATE[HY000] [2002] Connection refused"
Solución: Verificar que MySQL está corriendo
         Verificar credenciales en .env
         Crear las bases de datos

Problema: "Port 8000 already in use"
Solución: Usar puerto diferente (8001, 8002, etc)
         O matar el proceso que usa el puerto

En Linux/Mac:
lsof -i :8000
kill -9 <PID>

En Windows:
netstat -ano | findstr :8000
taskkill /PID <PID> /F

DESARROLLO
==========

Cambios de código se aplican automáticamente.
Solo reiniciar el servidor si cambias composer.json.

Para agregar nuevas dependencias:
composer require vendor/package

Para actualizar dependencias:
composer update

ESTRUCTURA GIT
==============

Ver commits:
git log --oneline

Ver cambios sin hacer commit:
git status

Hacer commit:
git add .
git commit -m "Jota: [Descripción del cambio]"

Empujar a GitHub:
git push origin main

VARIABLES DE ENTORNO
====================

Copiar y configurar valores según tu entorno local:

DB_HOST: localhost (o IP del servidor MySQL)
DB_PORT: 3306 (puerto de MySQL)
DB_USER: root (usuario de MySQL)
DB_PASSWORD: tu_password (contraseña)
DB_NAME_*: nombre de cada base de datos

APP_PORT: Puerto en el que corre el servidor
APP_HOST: Dirección del servidor

PREGUNTAS FRECUENTES
====================

P: No tengo MySQL instalado, ¿puedo usar SQLite?
R: Sí, pero necesitarías ajustar la configuración de conexión.

P: ¿Puedo usar Apache en lugar del servidor built-in?
R: Sí, pero el servidor built-in es más simple para desarrollo.

P: ¿Dónde veo los errores?
R: En la terminal donde ejecutaste php -S (ver logs)

P: ¿Cómo depuro errores de API?
R: Usa Thunder Client o REST Client en VS Code para ver responses detalladas

SOPORTE
=======

Para errores específicos, revisar:
1. Terminal donde corre el servidor (ver error messages)
2. Archivo .env (verificar credenciales)
3. Tabla de usuarios y datos en MySQL

PRÓXIMOS PASOS
==============

1. Instalar el frontend (ver README del frontend)
2. Configurar URLs de API en frontend (apuntar a localhost:8000-8004)
3. Probar integración frontend-backend
4. Hacer commits regularmente

Última actualización: Junio 2026
