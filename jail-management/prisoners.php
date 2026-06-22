<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Handle search query
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa-solid fa-users"></i> Manage Prisoners</h3>
    <a href="add_prisoner.php" class="btn"><i class="fa-solid fa-plus"></i> Add Prisoner</a>
</div>

<div class="table-container">
    <form method="GET" action="prisoners.php" class="search-container">
        <input type="text" name="search" placeholder="Search by ID or Name..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        <?php if(!empty($search)): ?>
            <a href="prisoners.php" class="btn btn-warning" style="margin-left:5px;">Clear</a>
        <?php endif; ?>
    </form>

    <?php
    if (isset($_GET['msg'])) {
        echo "<p style='color: var(--success); margin-bottom: 15px; font-weight: bold;'>".$_GET['msg']."</p>";
    }
    ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Crime</th>
                <th>Sentence</th>
                <th>Dates</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Prepare the query based on whether search is active
            if (!empty($search)) {
                $query = "SELECT * FROM prisoners WHERE prisoner_id LIKE ? OR full_name LIKE ? ORDER BY prisoner_id DESC";
                $stmt = mysqli_prepare($conn, $query);
                $search_param = "%" . $search . "%";
                mysqli_stmt_bind_param($stmt, "ss", $search_param, $search_param);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
            } else {
                $query = "SELECT * FROM prisoners ORDER BY prisoner_id DESC";
                $result = mysqli_query($conn, $query);
            }

            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $statusClass = strtolower($row['status']) == 'active' ? 'active' : 'released';
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['prisoner_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['age']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['crime_committed']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['sentence_duration']) . "</td>";
                    echo "<td style='font-size:12px;'>Admitted: " . htmlspecialchars($row['date_admitted']) . "<br>Release: " . htmlspecialchars($row['release_date']) . "</td>";
                    echo "<td><span class='badge " . $statusClass . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                    echo "<td class='action-links'>";
                    echo "<a href='edit_prisoner.php?id=" . urlencode($row['prisoner_id']) . "' class='edit' title='Edit'><i class='fa-solid fa-pen-to-square'></i></a> ";
                    echo "<a href='delete_prisoner.php?id=" . urlencode($row['prisoner_id']) . "' class='delete delete-link' title='Delete'><i class='fa-solid fa-trash'></i></a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='9' style='text-align:center;'>No prisoners found.</td></tr>";
            }
            
            if (!empty($search)) {
                mysqli_stmt_close($stmt);
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
