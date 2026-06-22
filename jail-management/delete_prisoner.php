<?php
session_start();
require_once 'includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = mysqli_prepare($conn, "DELETE FROM prisoners WHERE prisoner_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    
    if(mysqli_stmt_execute($stmt)) {
        header("Location: prisoners.php?msg=Prisoner+Deleted+Successfully");
    } else {
        header("Location: prisoners.php?msg=Error+Deleting+Prisoner");
    }
    
    mysqli_stmt_close($stmt);
} else {
    header("Location: prisoners.php");
}
exit();
?>
