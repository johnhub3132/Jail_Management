<?php
require_once 'includes/db.php';
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $officer_id = trim($_POST['officer_id']);
    $full_name = trim($_POST['full_name']);
    $rank = trim($_POST['rank']);
    $phone_number = trim($_POST['phone_number']);
    $email = trim($_POST['email']);

    // Check if ID already exists
    $check_stmt = mysqli_prepare($conn, "SELECT officer_id FROM officers WHERE officer_id = ?");
    mysqli_stmt_bind_param($check_stmt, "s", $officer_id);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    
    if(mysqli_stmt_num_rows($check_stmt) > 0) {
        $error = "Officer ID already exists!";
    } else {
        // Insert new officer
        $query = "INSERT INTO officers (officer_id, full_name, rank, phone_number, email) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssss", $officer_id, $full_name, $rank, $phone_number, $email);
        
        if(mysqli_stmt_execute($stmt)) {
            header("Location: officers.php?msg=Officer+Added+Successfully");
            exit();
        } else {
            $error = "Error adding officer: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_stmt_close($check_stmt);
}

// Generate next officer ID
$res = mysqli_query($conn, "SELECT officer_id FROM officers ORDER BY officer_id DESC LIMIT 1");
$next_id = "OFF-001";
if($row = mysqli_fetch_assoc($res)) {
    $last_id = $row['officer_id'];
    $num = (int)str_replace("OFF-", "", $last_id);
    $next_id = "OFF-" . str_pad($num + 1, 3, "0", STR_PAD_LEFT);
}
?>

<div style="margin-bottom: 20px;">
    <h3><i class="fa-solid fa-plus"></i> Add New Officer</h3>
    <a href="officers.php" class="btn btn-warning"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
</div>

<div class="form-container">
    <?php if($error): ?>
        <p style="color: var(--danger); margin-bottom: 15px; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Officer ID</label>
            <input type="text" name="officer_id" value="<?php echo htmlspecialchars($next_id); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required>
        </div>
        
        <div class="form-group">
            <label>Rank</label>
            <input type="text" name="rank" required>
        </div>
        
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone_number" required>
        </div>
        
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save"></i> Save Officer</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
