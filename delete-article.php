
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: loginbs.php");
    exit;
}

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: managebs.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

$stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: managebs.php");
exit;
?>
