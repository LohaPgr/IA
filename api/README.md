# API RESTful con PHP

API RESTful simple construida con PHP y SQLite para gestionar items y un contador.

## Características

- RESTful endpoints
- Base de datos SQLite
- CORS habilitado
- Respuestas JSON
- Manejo de errores

## Endpoints

### Items

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/items` | Obtener todos los items |
| GET | `/api/items/{id}` | Obtener un item por ID |
| POST | `/api/items` | Crear un nuevo item |
| PUT | `/api/items/{id}` | Actualizar un item |
| DELETE | `/api/items/{id}` | Eliminar un item |

### Counter

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/counter` | Obtener el valor del contador |
| POST | `/api/counter/increment` | Incrementar el contador |
| POST | `/api/counter/decrement` | Decrementar el contador |
| POST | `/api/counter/reset` | Resetear el contador a 0 |

## Ejemplos de uso

### Crear un item

```bash
curl -X POST http://localhost/api/items \
  -H "Content-Type: application/json" \
  -d '{"title":"Mi primer item","description":"Descripción del item"}'
```

### Obtener todos los items

```bash
curl http://localhost/api/items
```

### Incrementar el contador

```bash
curl -X POST http://localhost/api/counter/increment
```

### Obtener el valor del contador

```bash
curl http://localhost/api/counter
```

## Estructura de archivos

```
api/
├── index.php              # Punto de entrada y router
├── config.php             # Configuración y funciones auxiliares
├── .htaccess              # Configuración de Apache
├── controllers/
│   ├── ItemController.php     # Controlador de items
│   └── CounterController.php  # Controlador del contador
├── database.sqlite        # Base de datos (se crea automáticamente)
└── README.md             # Esta documentación
```

## Requisitos

- PHP 7.4 o superior
- Extensión PDO SQLite
- Apache con mod_rewrite (opcional, para rutas limpias)

## Instalación

1. Copia los archivos al directorio de tu servidor web
2. Asegúrate de que el directorio `api/` tenga permisos de escritura para crear la base de datos
3. Accede a `http://localhost/api/` para verificar que la API está funcionando

## Formato de respuesta

Todas las respuestas son en formato JSON:

```json
{
  "success": true,
  "data": {
    "message": "Operación exitosa"
  }
}
```

En caso de error:

```json
{
  "success": false,
  "error": "Descripción del error"
}
```
