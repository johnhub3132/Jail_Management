<?php
require_once 'includes/db.php';
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prisoner_id = trim($_POST['prisoner_id']);
    $full_name = trim($_POST['full_name']);
    $gender = trim($_POST['gender']);
    $age = (int)$_POST['age'];
    $crime_committed = trim($_POST['crime_committed']);
    $sentence_duration = trim($_POST['sentence_duration']);
    $date_admitted = trim($_POST['date_admitted']);
    $release_date = trim($_POST['release_date']);
    $status = trim($_POST['status']);

    // Check if ID already exists
    $check_stmt = mysqli_prepare($conn, "SELECT prisoner_id FROM prisoners WHERE prisoner_id = ?");
    mysqli_stmt_bind_param($check_stmt, "s", $prisoner_id);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    
    if(mysqli_stmt_num_rows($check_stmt) > 0) {
        $error = "Prisoner ID already exists!";
    } else {
        // Insert new prisoner
        $query = "INSERT INTO prisoners (prisoner_id, full_name, gender, age, crime_committed, sentence_duration, date_admitted, release_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssisssss", $prisoner_id, $full_name, $gender, $age, $crime_committed, $sentence_duration, $date_admitted, $release_date, $status);
        
        if(mysqli_stmt_execute($stmt)) {
            header("Location: prisoners.php?msg=Prisoner+Added+Successfully");
            exit();
        } else {
            $error = "Error adding prisoner: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_stmt_close($check_stmt);
}

// Generate next prisoner ID simple logic
$res = mysqli_query($conn, "SELECT prisoner_id FROM prisoners ORDER BY prisoner_id DESC LIMIT 1");
$next_id = "PR-001";
if($row = mysqli_fetch_assoc($res)) {
    $last_id = $row['prisoner_id'];
    $num = (int)str_replace("PR-", "", $last_id);
    $next_id = "PR-" . str_pad($num + 1, 3, "0", STR_PAD_LEFT);
}
?>

<div style="margin-bottom: 20px;">
    <h3><i class="fa-solid fa-plus"></i> Add New Prisoner</h3>
    <a href="prisoners.php" class="btn btn-warning"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
</div>

<div class="form-container">
    <?php if($error): ?>
        <p style="color: var(--danger); margin-bottom: 15px; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Prisoner ID</label>
                <input type="text" name="prisoner_id" value="<?php echo htmlspecialchars($next_id); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" min="18" max="120" required>
            </div>
            
            <div class="form-group" style="grid-column: span 2;">
                <label>Crime Committed</label>
                <input type="text" name="crime_committed" required>
            </div>
            
            <div class="form-group">
                <label>Sentence Duration (e.g. 5 Years)</label>
                <input type="text" name="sentence_duration" required>
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Active">Active</option>
                    <option value="Released">Released</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date Admitted</label>
                <input type="date" name="date_admitted" required>
            </div>
            
            <div class="form-group">
                <label>Release Date</label>
                <input type="date" name="release_date" required>
            </div>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save"></i> Save Prisoner</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
