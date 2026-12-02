<?php require 'auth.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Home</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="wide">
    <?php include 'menu.php'; ?>
    <h2>School Management System</h2>
    <p>Welcome, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>.</p>

    <h3>Entities (boxes in the ER diagram)</h3>
    <div class="cards">
        <?php foreach ($tables as $homeKey => $homeItem) { if ($homeItem['kind'] == 'entity') { ?>
            <a href="manage.php?t=<?php echo $homeKey; ?>"><?php echo $homeItem['title']; ?></a>
        <?php } } ?>
    </div>

    <h3>Relationships stored as tables (many-to-many diamonds)</h3>
    <div class="cards">
        <?php foreach ($tables as $homeKey => $homeItem) { if ($homeItem['kind'] == 'relation') { ?>
            <a class="rel" href="manage.php?t=<?php echo $homeKey; ?>"><?php echo $homeItem['title']; ?></a>
        <?php } } ?>
    </div>

  
</div>
</body>
</html>