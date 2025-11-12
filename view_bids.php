<?php
include('db_connect.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

echo "<a href='dashboard.php'>Back to Dashboard</a><br><br>";

if ($role == 'client') {
    $sql = "SELECT bids.bid_id, bids.bid_amount, bids.status, bids.message, 
                   users.username AS freelancer, jobs.title 
            FROM bids
            JOIN jobs ON bids.job_id = jobs.job_id
            JOIN users ON bids.freelancer_id = users.id
            WHERE jobs.client_id = $user_id";
} else {
    $sql = "SELECT bids.bid_id, bids.bid_amount, bids.status, bids.message, 
                   jobs.title AS job_title
            FROM bids
            JOIN jobs ON bids.job_id = jobs.job_id
            WHERE bids.freelancer_id = $user_id";
}

$res = mysqli_query($conn, $sql);

echo "<h2>Your Bids</h2>";

while ($r = mysqli_fetch_assoc($res)) {
    if ($role == 'client') {
        echo "<b>Job:</b> {$r['title']}<br>
              <b>Freelancer:</b> {$r['freelancer']}<br>
              <b>Bid:</b> \${$r['bid_amount']}<br>
              <b>Message:</b> {$r['message']}<br>
              <b>Status:</b> {$r['status']}<br>";

        if ($r['status'] == 'pending') {
            echo "<form method='POST' action='accept_bid.php'>
                    <input type='hidden' name='bid_id' value='{$r['bid_id']}'>
                    <button type='submit'>Accept Bid</button>
                  </form>";
        }
    } else {
        echo "<b>Job:</b> {$r['job_title']}<br>
              <b>Your Bid:</b> \${$r['bid_amount']}<br>
              <b>Message:</b> {$r['message']}<br>
              <b>Status:</b> {$r['status']}<br>";
    }
    echo "<hr>";
}
?>