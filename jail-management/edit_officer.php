<?php
require_once 'includes/db.php';
include 'includes/header.php';

$error = '';
$officer = null;

// Fetch officer details if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM officers WHERE officer_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $officer = $row;
    } else {
        $error = "Officer not found!";
    }
    mysqli_stmt_close($stmt);
}

// Update officer logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $officer_id = trim($_POST['officer_id']);
    $full_name = trim($_POST['full_name']);
    $rank = trim($_POST['rank']);
    $phone_number = trim($_POST['phone_number']);
    $email = trim($_POST['email']);

    $query = "UPDATE officers SET full_name=?, rank=?, phone_number=?, email=? WHERE officer_id=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssss", $full_name, $rank, $phone_number, $email, $officer_id);
    
    if(mysqli_stmt_execute($stmt)) {
        header("Location: officers.php?msg=Officer+Updated+Successfully");
        exit();
    } else {
        $error = "Error updating officer: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}
?>

<div style="margin-bottom: 20px;">
    <h3><i class="fa-solid fa-pen-to-square"></i> Edit Officer</h3>
    <a href="officers.php" class="btn btn-warning"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
</div>

<div class="form-container">
    <?php if($error): ?>
        <p style="color: var(--danger); margin-bottom: 15px; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    
    <?php if($officer): ?>
    <form method="POST" action="">
        <div class="form-group">
            <label>Officer ID (Read-only)</label>
            <input type="text" name="officer_id" value="<?php echo htmlspecialchars($officer['officer_id']); ?>" readonly style="background-color: #eee;">
        </div>
        
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($officer['full_name']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Rank</label>
            <input type="text" name="rank" value="<?php echo htmlspecialchars($officer['rank']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone_number" value="<?php echo htmlspecialchars($officer['phone_number']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($officer['email']); ?>" required>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save"></i> Update Officer</button>
        </div>
    </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
