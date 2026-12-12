# PetLab: módulo de gestión de mascotas

Sistema de gestión de citas veterinarias (proyecto formativo del Tecnólogo en Análisis y Desarrollo de Software, SENA). Este repositorio contiene el módulo de **mascotas** y el servicio web de **autenticación**, con una API REST en Laravel y un panel web que la consume.

## Tecnologías
- PHP 8.3 · Laravel 13 · MySQL 8.4
- Laravel Sanctum (tokens de acceso)
- HTML5, Bootstrap 5 y JavaScript (panel que consume la API)
- Git y GitHub

## Estándar de codificación
PSR-12 de PHP-FIG verificado con Laravel Pint, y las convenciones de Laravel:

| Elemento | Convención | Ejemplo |
|---|---|---|
| Clases y modelos | PascalCase, singular | `Mascota` |
| Controladores | PascalCase + Controller | `MascotaApiController` |
| Tablas | snake_case, plural | `mascotas` |
| Columnas y claves foráneas | snake_case | `id_usuario` |
| Métodos y variables | camelCase | `renderMascotas` |
| Rutas | minúsculas, plural | `/api/mascotas` |

Las clases y los métodos llevan comentarios PHPDoc. Para formatear: `php vendor/bin/pint`.

## Instalación
```bash
git clone https://github.com/AnaCarla2/petlab-laravel.git
cd petlab-laravel
composer install
cp .env.example .env        # en Windows: copy .env.example .env
php artisan key:generate
```
Crear una base de datos vacía llamada `petlab` en MySQL y configurar en `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petlab
DB_USERNAME=root
DB_PASSWORD=
```
Luego:
```bash
php artisan migrate
php artisan serve
```
También se incluye el script `database/petlab.sql` para importar la base de datos con datos de ejemplo.

## Rutas principales
- Panel web: `http://127.0.0.1:8000/panel-mascotas`
- CRUD con vistas Blade: `http://127.0.0.1:8000/mascotas`

## Endpoints de la API
| Método | URL | Acción | Respuesta |
|---|---|---|---|
| POST | /api/registro | Registrar usuario | 201 / 422 |
| POST | /api/login | Iniciar sesión | 200 / 401 |
| POST | /api/logout | Cerrar sesión (requiere token) | 200 |
| GET | /api/mascotas | Listar mascotas | 200 |
| POST | /api/mascotas | Registrar mascota | 201 / 422 |
| GET | /api/mascotas/{id} | Consultar una mascota | 200 / 404 |
| PUT | /api/mascotas/{id} | Actualizar una mascota | 200 / 422 |
| DELETE | /api/mascotas/{id} | Eliminar una mascota | 204 |

Todas las peticiones deben enviar la cabecera `Accept: application/json`.

## Pruebas
La colección de Postman y las capturas de cada respuesta están en `resources/docs/`.

## Uso de inteligencia artificial
Se utilizó Claude (Anthropic) como asistente de apoyo para orientación, revisión y explicación del código. El código fue probado, ajustado y documentado por la autora.

## Autora
Ana Carla Martínez Caraballo. SENA, Centro Agropecuario Regional Cauca, ficha 3336049.