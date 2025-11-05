<?php
/**
 * API RESTful con PHP
 * Punto de entrada principal
 */

require_once 'config.php';
require_once 'controllers/ItemController.php';
require_once 'controllers/CounterController.php';

// Obtener la URI y el método HTTP
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Eliminar query string y obtener la ruta
$uri = parse_url($requestUri, PHP_URL_PATH);
$uri = str_replace('/api', '', $uri);
$uri = trim($uri, '/');

// Dividir la URI en segmentos
$segments = explode('/', $uri);

// Obtener conexión a la base de datos
$db = getDBConnection();

// Router simple
try {
    // Ruta raíz de la API
    if (empty($uri) || $uri === 'index.php') {
        sendJSON([
            'success' => true,
            'message' => 'API funcionando correctamente',
            'version' => '1.0.0',
            'endpoints' => [
                'items' => [
                    'GET /api/items' => 'Obtener todos los items',
                    'GET /api/items/{id}' => 'Obtener un item por ID',
                    'POST /api/items' => 'Crear un nuevo item',
                    'PUT /api/items/{id}' => 'Actualizar un item',
                    'DELETE /api/items/{id}' => 'Eliminar un item'
                ],
                'counter' => [
                    'GET /api/counter' => 'Obtener el valor del contador',
                    'POST /api/counter/increment' => 'Incrementar el contador',
                    'POST /api/counter/decrement' => 'Decrementar el contador',
                    'POST /api/counter/reset' => 'Resetear el contador'
                ]
            ]
        ]);
    }

    // Rutas para Items
    if ($segments[0] === 'items') {
        $controller = new ItemController($db);

        if ($requestMethod === 'GET') {
            if (isset($segments[1]) && is_numeric($segments[1])) {
                // GET /api/items/{id}
                $controller->getById($segments[1]);
            } else {
                // GET /api/items
                $controller->getAll();
            }
        } elseif ($requestMethod === 'POST') {
            // POST /api/items
            $data = getRequestBody();
            $controller->create($data);
        } elseif ($requestMethod === 'PUT' && isset($segments[1])) {
            // PUT /api/items/{id}
            $data = getRequestBody();
            $controller->update($segments[1], $data);
        } elseif ($requestMethod === 'DELETE' && isset($segments[1])) {
            // DELETE /api/items/{id}
            $controller->delete($segments[1]);
        } else {
            sendJSON(['success' => false, 'error' => 'Método no permitido'], 405);
        }
    }

    // Rutas para Counter
    elseif ($segments[0] === 'counter') {
        $controller = new CounterController($db);

        if ($requestMethod === 'GET' && count($segments) === 1) {
            // GET /api/counter
            $controller->get();
        } elseif ($requestMethod === 'POST' && isset($segments[1])) {
            if ($segments[1] === 'increment') {
                // POST /api/counter/increment
                $controller->increment();
            } elseif ($segments[1] === 'decrement') {
                // POST /api/counter/decrement
                $controller->decrement();
            } elseif ($segments[1] === 'reset') {
                // POST /api/counter/reset
                $controller->reset();
            } else {
                sendJSON(['success' => false, 'error' => 'Ruta no encontrada'], 404);
            }
        } else {
            sendJSON(['success' => false, 'error' => 'Método no permitido'], 405);
        }
    }

    // Ruta no encontrada
    else {
        sendJSON(['success' => false, 'error' => 'Ruta no encontrada'], 404);
    }

} catch(Exception $e) {
    sendJSON(['success' => false, 'error' => 'Error del servidor: ' . $e->getMessage()], 500);
}
