<?php
require_once '../config/db.php';

$stmt = $pdo->prepare("DELETE FROM posts WHERE expires_at IS NOT NULL AND expires_at <= NOW()");
$stmt->execute();
?>
