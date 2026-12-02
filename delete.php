<?php
require 'auth.php';

$t = $_GET['t'] ?? '';
if (!isset($tables[$t])) { die("Unknown table."); }
$pk = $tables[$t]['pk'];
$id = $_GET['id'] ?? '';

try {
    $stmt = $conn->prepare("DELETE FROM `$t` WHERE $pk = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    header("Location: manage.php?t=$t&done=deleted");
    exit;
} catch (mysqli_sql_exception $e) {
    echo "Cannot delete: other records depend on this one. Delete those first. <a href='manage.php?t=$t'>Back</a>";
}
?>