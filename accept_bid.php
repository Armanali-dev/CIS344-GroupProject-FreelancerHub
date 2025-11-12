<?php
include('db_connect.php');
session_start();

if ($_SESSION['role'] != 'client') { header("Location: dashboard.php"); exit; }

if (isset($_POST['bid_id'])) {
    $bid_id = $_POST['bid_id'];

    // Find the job ID of that bid
    $job_query = mysqli_query($conn, "SELECT job_id FROM bids WHERE bid_id=$bid_id");
    $job_row = mysqli_fetch_assoc($job_query);
    $job_id = $job_row['job_id'];

    // Set all bids for that job to pending
    mysqli_query($conn, "UPDATE bids SET status='pending' WHERE job_id=$job_id");

    // Accept the chosen one
    mysqli_query($conn, "UPDATE bids SET status='accepted' WHERE bid_id=$bid_id");
}

header("Location: view_bids.php");
?>