<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Get counts
$total_prisoners = 0;
$total_officers = 0;
$released_prisoners = 0;
$active_prisoners = 0;

// Query to get total prisoners
$res = mysqli_query($conn, "SELECT COUNT(*) as count FROM prisoners");
if($row = mysqli_fetch_assoc($res)) $total_prisoners = $row['count'];

// Query to get active prisoners
$res = mysqli_query($conn, "SELECT COUNT(*) as count FROM prisoners WHERE status='Active'");
if($row = mysqli_fetch_assoc($res)) $active_prisoners = $row['count'];

// Query to get released prisoners
$res = mysqli_query($conn, "SELECT COUNT(*) as count FROM prisoners WHERE status='Released'");
if($row = mysqli_fetch_assoc($res)) $released_prisoners = $row['count'];

// Query to get total officers
$res = mysqli_query($conn, "SELECT COUNT(*) as count FROM officers");
if($row = mysqli_fetch_assoc($res)) $total_officers = $row['count'];
?>

<div style="margin-bottom: 20px;">
    <h3>Dashboard Overview</h3>
    <p style="color: #666; font-size: 14px;">Current Date & Time: <span id="current-datetime" style="font-weight: bold; color: var(--accent-color);"></span></p>
</div>

<div class="dashboard-cards">
    <div class="card">
        <div class="details">
            <h3><?php echo $total_prisoners; ?></h3>
            <p>Total Prisoners</p>
        </div>
        <div class="icon">
            <i class="fa-solid fa-users"></i>
        </div>
    </div>
    
    <div class="card">
        <div class="details">
            <h3><?php echo $active_prisoners; ?></h3>
            <p>Active Prisoners</p>
        </div>
        <div class="icon">
            <i class="fa-solid fa-lock"></i>
        </div>
    </div>
    
    <div class="card">
        <div class="details">
            <h3><?php echo $released_prisoners; ?></h3>
            <p>Released Prisoners</p>
        </div>
        <div class="icon">
            <i class="fa-solid fa-door-open"></i>
        </div>
    </div>
    
    <div class="card">
        <div class="details">
            <h3><?php echo $total_officers; ?></h3>
            <p>Total Officers</p>
        </div>
        <div class="icon">
            <i class="fa-solid fa-user-shield"></i>
        </div>
    </div>
</div>

<div class="table-container">
    <h3><i class="fa-solid fa-clock-rotate-left"></i> Recently Admitted Prisoners</h3>
    <table>
        <thead>
            <tr>
                <th>Prisoner ID</th>
                <th>Full Name</th>
                <th>Crime</th>
                <th>Admission Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Get 5 most recently admitted active prisoners
            $query = "SELECT prisoner_id, full_name, crime_committed, date_admitted, status FROM prisoners WHERE status='Active' ORDER BY date_admitted DESC LIMIT 5";
            $result = mysqli_query($conn, $query);
            
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['prisoner_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['crime_committed']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['date_admitted']) . "</td>";
                    echo "<td><span class='badge active'>" . htmlspecialchars($row['status']) . "</span></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No recent admissions.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
