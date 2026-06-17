<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Keamanan: Hanya yang sudah login yang bisa mengubah urutan
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$uid = $_SESSION['user_id'];

// Menerima data JSON dari proses Drag & Drop (AJAX)
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['order']) && is_array($data['order'])) {
    try {
        $pdo->beginTransaction();
        
        // Update urutan masing-masing item sesuai posisinya di array (0, 1, 2, dst)
        $stmt = $pdo->prepare("UPDATE portfolio_items SET sort_order = ? WHERE id = ? AND user_id = ?");
        foreach ($data['order'] as $index => $item_id) {
            $stmt->execute([$index, $item_id, $uid]);
        }
        
        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Urutan disimpan']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
?>