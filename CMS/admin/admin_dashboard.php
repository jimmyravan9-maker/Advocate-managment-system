<?php
    require_once("includes/db.php");

    // Check if remove_id is set in the URL
    if (isset($_GET['remove_id'])) {
        $remove_id = $_GET['remove_id'];

        // Validate if remove_id is a numeric value (to prevent SQL injection)
        if (is_numeric($remove_id)) {
            // Prepare the DELETE query to remove the lawyer with the given ID
            $stmt = $con->prepare("DELETE FROM lawyer_login WHERE lawyer_id = ?");
            $stmt->bind_param("i", $remove_id);  // Bind the remove_id as an integer

            if ($stmt->execute()) {
                // Success: Lawyer removed, redirect with success message
                echo "<script>alert('Lawyer removed successfully.'); window.location = 'admin_dashboard.php?q=managelawyers';</script>";
            } else {
                // Error: Failed to remove lawyer
                echo "<script>alert('Error removing lawyer. Please try again.');</script>";
            }
        } else {
            // Invalid ID
            echo "<script>alert('Invalid lawyer ID.');</script>";
        }
    }
?>
