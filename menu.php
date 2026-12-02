<div class="menu">
    <a href="home.php">Home</a>
    <span class="sep">|</span>
    <?php foreach ($tables as $menuKey => $menuItem) { if ($menuItem['kind'] == 'entity') { ?>
        <a href="manage.php?t=<?php echo $menuKey; ?>"><?php echo $menuItem['title']; ?></a>
    <?php } } ?>
    <span class="sep">|</span>
    <?php foreach ($tables as $menuKey => $menuItem) { if ($menuItem['kind'] == 'relation') { ?>
        <a href="manage.php?t=<?php echo $menuKey; ?>"><?php echo $menuItem['title']; ?></a>
    <?php } } ?>
    <span class="right">
        <?php echo htmlspecialchars($_SESSION['username']); ?> | <a href="logout.php">Logout</a>
    </span>
</div>