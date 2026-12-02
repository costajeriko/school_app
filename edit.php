<?php
require 'auth.php';

$t = $_GET['t'] ?? '';
if (!isset($tables[$t])) { die("Unknown table."); }
$info = $tables[$t];
$pk = $info['pk'];
$id = $_GET['id'] ?? '';
$message = "";

// UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sets = [];
    $values = [];
    foreach ($info['fields'] as $name => $f) {
        if ($name == $pk) continue;
        $v = trim($_POST[$name] ?? '');
        $sets[] = "$name = ?";
        $values[] = ($v === '') ? null : $v;
    }
    $values[] = $id;
    $sql = "UPDATE `$t` SET " . implode(', ', $sets) . " WHERE $pk = ?";
    try {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(str_repeat('s', count($values)), ...$values);
        $stmt->execute();
        header("Location: manage.php?t=$t&done=updated");
        exit;
    } catch (mysqli_sql_exception $e) {
        $message = "Could not update: " . $e->getMessage();
    }
}

// Load the record
$stmt = $conn->prepare("SELECT * FROM `$t` WHERE $pk = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) { die("Record not found. <a href='manage.php?t=$t'>Back</a>"); }
?>
<!DOCTYPE html>
<html>
<head><title>Edit</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="wide">
    <?php include 'menu.php'; ?>
    <h2>Edit <?php echo $info['title']; ?> (<?php echo htmlspecialchars($id); ?>)</h2>
    <p class="msg"><?php echo htmlspecialchars($message); ?></p>
    <form method="POST">
        <div class="form-grid">
            <?php foreach ($info['fields'] as $name => $f) {
                if ($name == $pk) {
                    echo "<div>{$f[0]} <input type='text' value='" . htmlspecialchars($id) . "' disabled></div>";
                } else {
                    inputField($name, $f, $row[$name]);
                }
            } ?>
        </div>
        <button type="submit">Update</button>
        <a href="manage.php?t=<?php echo $t; ?>">Cancel</a>
    </form>
</div>
</body>
</html>