<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');

$id = $_GET['id'] ?? 0;

if ($id) {
    try {
        $stmt = $pdo->prepare("SELECT user_id FROM siswa WHERE id = ?");
        $stmt->execute([$id]);
        $siswa = $stmt->fetch();
        
        if ($siswa) {
            // Delete user will cascade to siswa
            $stmtDel = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmtDel->execute([$siswa['user_id']]);
        }
    } catch(PDOException $e) {
        // foreign key restraint maybe
    }
}
header("Location: index.php");
exit;
?>
