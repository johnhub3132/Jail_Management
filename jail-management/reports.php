<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Get counts for summary report
$total_prisoners = 0;
$total_officers = 0;
$released_prisoners = 0;

$res = mysqli_query($conn, "SELECT COUNT(*) as count FROM prisoners");
if($row = mysqli_fetch_assoc($res)) $total_prisoners = $row['count'];

$res = mysqli_query($conn, "SELECT COUNT(*) as count FROM prisoners WHERE status='Released'");
if($row = mysqli_fetch_assoc($res)) $released_prisoners = $row['count'];

$res = mysqli_query($conn, "SELECT COUNT(*) as count FROM officers");
if($row = mysqli_fetch_assoc($res)) $total_officers = $row['count'];
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa-solid fa-file-lines"></i> System Reports</h3>
    <button onclick="printReport()" class="btn btn-warning"><i class="fa-solid fa-print"></i> Print Report</button>
</div>

<div class="dashboard-cards" style="margin-bottom: 20px;">
    <div class="card" style="border-left-color: var(--accent-color);">
        <div class="details">
            <h3><?php echo $total_prisoners; ?></h3>
            <p>Total Prisoners</p>
        </div>
    </div>
    
    <div class="card" style="border-left-color: var(--warning);">
        <div class="details">
            <h3><?php echo $released_prisoners; ?></h3>
            <p>Released Prisoners</p>
        </div>
    </div>
    
    <div class="card" style="border-left-color: var(--success);">
        <div class="details">
            <h3><?php echo $total_officers; ?></h3>
            <p>Total Officers</p>
        </div>
    </div>
</div>

<div class="table-container" style="margin-bottom: 30px;">
    <h4>List of Officers</h4>
    <table>
        <thead>
            <tr>
                <th>Officer ID</th>
                <th>Full Name</th>
                <th>Rank</th>
                <th>Phone</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT officer_id, full_name, rank, phone_number FROM officers ORDER BY officer_id ASC";
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['officer_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['rank']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No officers found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<div class="table-container">
    <h4>List of All Prisoners</h4>
    <table>
        <thead>
            <tr>
                <th>Prisoner ID</th>
                <th>Full Name</th>
                <th>Crime</th>
                <th>Sentence</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT prisoner_id, full_name, crime_committed, sentence_duration, status FROM prisoners ORDER BY prisoner_id ASC";
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $statusClass = strtolower($row['status']) == 'active' ? 'active' : 'released';
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['prisoner_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['crime_committed']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['sentence_duration']) . "</td>";
                    echo "<td><span class='badge " . $statusClass . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No prisoners found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
