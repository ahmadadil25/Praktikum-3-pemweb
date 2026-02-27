<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    
    // Cek status saat ini
    $stmt = $pdo->prepare("SELECT status FROM todos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $todo = $stmt->fetch();
    
    if ($todo) {
        // Toggle status
        $newStatus = ($todo['status'] === 'pending') ? 'selesai' : 'pending';
        
        $updateStmt = $pdo->prepare("UPDATE todos SET status = :status WHERE id = :id");
        $updateStmt->execute([
            ':status' => $newStatus,
            ':id' => $id
        ]);
    }
}

// Kembalikan pengguna ke index
header('Location: index.php');
exit;
?>