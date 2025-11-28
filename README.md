# API de Gestión de Productos (Backend)

Este proyecto es una API REST desarrollada en Laravel como parte de la asignatura de Programación Orientada a Objetos. Permite la gestión de productos, autenticación de usuarios y un sistema de valoraciones (reviews).

## Características

* **Autenticación:** Registro y Login de usuarios usando Laravel Sanctum (Tokens).
* **Gestión de Productos:** CRUD completo (Crear, Leer, Actualizar, Eliminar).
* **Valoraciones:** Los usuarios pueden calificar productos (1-5 estrellas) y comentar.
* **Lógica de Negocio:** Cálculo automático del promedio de calificaciones y endpoint para obtener el producto mejor valorado.

## Requisitos Previos

* PHP >= 8.1
* Composer
* MySQL / MariaDB

## Instalación y Configuración

1.  **Clonar el repositorio:**
    ```bash
    git clone <TU_LINK_DE_GITHUB_AQUI>
    ```

2.  **Instalar dependencias:**
    ```bash
    composer install
    ```

3.  **Configurar entorno:**
    * Duplicar el archivo `.env.example` y renombrarlo a `.env`.
    * Configurar las credenciales de base de datos en el `.env`.

4.  **Generar key de aplicación:**
    ```bash
    php artisan key:generate
    ```

5.  **Ejecutar migraciones:**
    ```bash
    php artisan migrate
    ```

6.  **Levantar el servidor:**
    ```bash
    php artisan serve
    ```

## Endpoints Principales

| Método | Endpoint | Descripción | Auth Requerida |
| :--- | :--- | :--- | :---: |
| POST | `/api/register` | Registrar nuevo usuario | No |
| POST | `/api/login` | Iniciar sesión (Obtener Token) | No |
| GET | `/api/products` | Ver lista de productos y promedios | Si |
| POST | `/api/products` | Crear un producto | Si |
| GET | `/api/products/top-rated` | Ver el producto mejor calificado | Si |
| POST | `/api/products/{id}/reviews` | Agregar una reseña a un producto | Si |
