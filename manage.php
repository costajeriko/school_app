<?php
require 'auth.php';

$t = $_GET['t'] ?? 'STUDENT';
if (!isset($tables[$t])) { die("Unknown table."); }
$info = $tables[$t];
$pk = $info['pk'];
$auto = !empty($info['auto']);
$message = "";

// CREATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cols = [];
    $values = [];
    foreach ($info['fields'] as $name => $f) {
        if ($auto && $name == $pk) continue;
        $v = trim($_POST[$name] ?? '');
        $cols[] = $name;
        $values[] = ($v === '') ? null : $v;
    }
    $marks = implode(',', array_fill(0, count($cols), '?'));
    $sql = "INSERT INTO `$t` (" . implode(',', $cols) . ") VALUES ($marks)";
    try {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(str_repeat('s', count($cols)), ...$values);
        $stmt->execute();
        header("Location: manage.php?t=$t&done=added");
        exit;
    } catch (mysqli_sql_exception $e) {
        $message = "Could not add: " . $e->getMessage();
    }
}

// READ
$result = $conn->query("SELECT * FROM `$t` ORDER BY $pk");
?>
<!DOCTYPE html>
<html>
<head><title><?php echo $info['title']; ?></title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="wide">
    <?php include 'menu.php'; ?>

    <h2>Add New Record: <?php echo $info['title']; ?></h2>
    <?php if (isset($_GET['done'])) echo "<p class='ok'>Record " . htmlspecialchars($_GET['done']) . " successfully.</p>"; ?>
    <p class="msg"><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <div class="form-grid">
            <?php foreach ($info['fields'] as $name => $f) {
                if ($auto && $name == $pk) continue;
                inputField($name, $f);
            } ?>
        </div>
        <button type="submit">Add</button>
    </form>

    <h2>All <?php echo $info['title']; ?></h2>
    <div class="scroll">
    <table>
        <tr>
            <?php foreach ($info['fields'] as $f) { echo "<th>{$f[0]}</th>"; } ?>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <?php foreach ($info['fields'] as $name => $f) { echo "<td>" . htmlspecialchars((string)$row[$name]) . "</td>"; } ?>
            <td>
                <?php if ($t == 'STUDENT') { ?><a href="profile.php?id=<?php echo $row[$pk]; ?>">Profile</a> | <?php } ?>
                <a href="edit.php?t=<?php echo $t; ?>&id=<?php echo $row[$pk]; ?>">Edit</a> |
                <a href="delete.php?t=<?php echo $t; ?>&id=<?php echo $row[$pk]; ?>" onclick="return confirm('Delete this record?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
</div>
</body>
</html>