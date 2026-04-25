<?php
include_once 'config/config_db.php';
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM books WHERE book_id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: index.php");
?>
