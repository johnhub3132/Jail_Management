<?php
require_once 'includes/db.php';
include 'includes/header.php';

$error = '';
$prisoner = null;

// Fetch prisoner details if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM prisoners WHERE prisoner_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $prisoner = $row;
    } else {
        $error = "Prisoner not found!";
    }
    mysqli_stmt_close($stmt);
}

// Update prisoner logic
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

    $query = "UPDATE prisoners SET full_name=?, gender=?, age=?, crime_committed=?, sentence_duration=?, date_admitted=?, release_date=?, status=? WHERE prisoner_id=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssissssss", $full_name, $gender, $age, $crime_committed, $sentence_duration, $date_admitted, $release_date, $status, $prisoner_id);
    
    if(mysqli_stmt_execute($stmt)) {
        header("Location: prisoners.php?msg=Prisoner+Updated+Successfully");
        exit();
    } else {
        $error = "Error updating prisoner: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}
?>

<div style="margin-bottom: 20px;">
    <h3><i class="fa-solid fa-pen-to-square"></i> Edit Prisoner</h3>
    <a href="prisoners.php" class="btn btn-warning"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
</div>

<div class="form-container">
    <?php if($error): ?>
        <p style="color: var(--danger); margin-bottom: 15px; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    
    <?php if($prisoner): ?>
    <form method="POST" action="">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Prisoner ID (Read-only)</label>
                <input type="text" name="prisoner_id" value="<?php echo htmlspecialchars($prisoner['prisoner_id']); ?>" readonly style="background-color: #eee;">
            </div>
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($prisoner['full_name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="Male" <?php if($prisoner['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($prisoner['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if($prisoner['gender'] == 'Other') echo 'selected'; ?>>Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" min="18" max="120" value="<?php echo htmlspecialchars($prisoner['age']); ?>" required>
            </div>
            
            <div class="form-group" style="grid-column: span 2;">
                <label>Crime Committed</label>
                <input type="text" name="crime_committed" value="<?php echo htmlspecialchars($prisoner['crime_committed']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Sentence Duration</label>
                <input type="text" name="sentence_duration" value="<?php echo htmlspecialchars($prisoner['sentence_duration']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Active" <?php if($prisoner['status'] == 'Active') echo 'selected'; ?>>Active</option>
                    <option value="Released" <?php if($prisoner['status'] == 'Released') echo 'selected'; ?>>Released</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date Admitted</label>
                <input type="date" name="date_admitted" value="<?php echo htmlspecialchars($prisoner['date_admitted']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Release Date</label>
                <input type="date" name="release_date" value="<?php echo htmlspecialchars($prisoner['release_date']); ?>" required>
            </div>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save"></i> Update Prisoner</button>
        </div>
    </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
