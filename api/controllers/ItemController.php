<?php
/**
 * Controlador para gestionar Items
 */

class ItemController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Obtener todos los items
     */
    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM items ORDER BY created_at DESC");
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            sendJSON(['success' => true, 'data' => $items]);
        } catch(PDOException $e) {
            sendJSON(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Obtener un item por ID
     */
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM items WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($item) {
                sendJSON(['success' => true, 'data' => $item]);
            } else {
                sendJSON(['success' => false, 'error' => 'Item no encontrado'], 404);
            }
        } catch(PDOException $e) {
            sendJSON(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Crear un nuevo item
     */
    public function create($data) {
        if (empty($data['title'])) {
            sendJSON(['success' => false, 'error' => 'El título es requerido'], 400);
        }

        try {
            $stmt = $this->db->prepare("INSERT INTO items (title, description) VALUES (?, ?)");
            $stmt->execute([$data['title'], $data['description'] ?? '']);

            $id = $this->db->lastInsertId();
            sendJSON(['success' => true, 'data' => ['id' => $id, 'message' => 'Item creado exitosamente']], 201);
        } catch(PDOException $e) {
            sendJSON(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar un item
     */
    public function update($id, $data) {
        try {
            $stmt = $this->db->prepare("SELECT id FROM items WHERE id = ?");
            $stmt->execute([$id]);

            if (!$stmt->fetch()) {
                sendJSON(['success' => false, 'error' => 'Item no encontrado'], 404);
            }

            $stmt = $this->db->prepare("UPDATE items SET title = ?, description = ? WHERE id = ?");
            $stmt->execute([$data['title'] ?? '', $data['description'] ?? '', $id]);

            sendJSON(['success' => true, 'data' => ['message' => 'Item actualizado exitosamente']]);
        } catch(PDOException $e) {
            sendJSON(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Eliminar un item
     */
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM items WHERE id = ?");
            $stmt->execute([$id]);

            if ($stmt->rowCount() > 0) {
                sendJSON(['success' => true, 'data' => ['message' => 'Item eliminado exitosamente']]);
            } else {
                sendJSON(['success' => false, 'error' => 'Item no encontrado'], 404);
            }
        } catch(PDOException $e) {
            sendJSON(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
