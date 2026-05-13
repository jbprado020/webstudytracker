<?php
require_once __DIR__ . '/db_connection.php';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $db->prepare('SELECT image FROM studies WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if ($row && !empty($row['image'])) {
    $img = __DIR__ . '/uploads/' . $row['image'];
    if (file_exists($img)) {
        @unlink($img);
    }
}

$stmt = $db->prepare('DELETE FROM studies WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

header('Location: index.php');
exit;
