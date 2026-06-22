<?php
// includes/sidebar.php
// Get the current page name for active link styling
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="logo">
        <i class="fa-solid fa-lock"></i> JMS
    </div>
    <ul>
        <li>
            <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="prisoners.php" class="<?php echo ($current_page == 'prisoners.php' || strpos($current_page, 'prisoner') !== false) ? 'active' : ''; ?>">
                <i class="fa-solid fa-users"></i> Prisoners
            </a>
        </li>
        <li>
            <a href="officers.php" class="<?php echo ($current_page == 'officers.php' || strpos($current_page, 'officer') !== false) ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-shield"></i> Officers
            </a>
        </li>
        <li>
            <a href="reports.php" class="<?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-file-lines"></i> Reports
            </a>
        </li>
        <li>
            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </li>
    </ul>
</div>
