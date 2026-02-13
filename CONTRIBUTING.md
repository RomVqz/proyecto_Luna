# Guía de contribución

## Estilo de commits

Se usan **conventional commits** en español para el historial:

- `feat:` nueva funcionalidad
- `fix:` corrección de bug
- `chore:` tareas de mantenimiento (config, dependencias, estructura)
- `docs:` solo documentación
- `refactor:` cambios de código sin cambiar comportamiento

Ejemplo: `feat: login con CSRF y Argon2id`

## Rama principal

- `master`: rama principal estable. Los PR deben apuntar aquí.

## Antes de hacer push

1. No subir `.env` ni credenciales.
2. Ejecutar `composer install` y comprobar que no hay errores.
3. Respetar la estructura MVC y los namespaces (App\\, Core\\).
