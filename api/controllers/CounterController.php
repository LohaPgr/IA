<?php
/**
 * Controlador para gestionar el Contador
 */

class CounterController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Obtener el valor actual del contador
     */
    public function get() {
        try {
            $stmt = $this->db->query("SELECT value FROM counter WHERE id = 1");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            sendJSON(['success' => true, 'data' => ['value' => (int)$result['value']]]);
        } catch(PDOException $e) {
            sendJSON(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Incrementar el contador
     */
    public function increment() {
        try {
            $this->db->exec("UPDATE counter SET value = value + 1 WHERE id = 1");
            $stmt = $this->db->query("SELECT value FROM counter WHERE id = 1");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            sendJSON(['success' => true, 'data' => ['value' => (int)$result['value']]]);
        } catch(PDOException $e) {
            sendJSON(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Decrementar el contador
     */
    public function decrement() {
        try {
            $this->db->exec("UPDATE counter SET value = value - 1 WHERE id = 1");
            $stmt = $this->db->query("SELECT value FROM counter WHERE id = 1");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            sendJSON(['success' => true, 'data' => ['value' => (int)$result['value']]]);
        } catch(PDOException $e) {
            sendJSON(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Resetear el contador
     */
    public function reset() {
        try {
            $this->db->exec("UPDATE counter SET value = 0 WHERE id = 1");
            sendJSON(['success' => true, 'data' => ['value' => 0]]);
        } catch(PDOException $e) {
            sendJSON(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
