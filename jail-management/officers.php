<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa-solid fa-user-shield"></i> Manage Officers</h3>
    <a href="add_officer.php" class="btn"><i class="fa-solid fa-plus"></i> Add Officer</a>
</div>

<div class="table-container">
    <?php
    if (isset($_GET['msg'])) {
        echo "<p style='color: var(--success); margin-bottom: 15px; font-weight: bold;'>".$_GET['msg']."</p>";
    }
    ?>

    <table>
        <thead>
            <tr>
                <th>Officer ID</th>
                <th>Full Name</th>
                <th>Rank</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM officers ORDER BY officer_id DESC";
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['officer_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['rank']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td class='action-links'>";
                    echo "<a href='edit_officer.php?id=" . urlencode($row['officer_id']) . "' class='edit' title='Edit'><i class='fa-solid fa-pen-to-square'></i></a> ";
                    echo "<a href='delete_officer.php?id=" . urlencode($row['officer_id']) . "' class='delete delete-link' title='Delete'><i class='fa-solid fa-trash'></i></a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>No officers found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
