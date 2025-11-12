<?php include('db_connect.php'); session_start(); ?>
<?php
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

echo "<h2>Dashboard ($role)</h2>";
echo "<a href='logout.php'>Logout</a><br><br>";

if ($role == 'client') {
    echo "<a href='post_job.php'>Post New Job</a><br>";
    echo "<a href='view_bids.php'>View Job Bids</a><br><br>";

    $sql = "SELECT * FROM jobs WHERE client_id=$user_id";
    $res = mysqli_query($conn, $sql);

    while($r = mysqli_fetch_assoc($res)) {
        echo "<b>{$r['title']}</b> - \${$r['budget']}<br>";
    }
} else {
    echo "<a href='bid_job.php'>View Jobs to Bid</a><br><br>";
    $sql = "SELECT jobs.title, bids.bid_amount, bids.status FROM bids 
        JOIN jobs ON bids.job_id=jobs.job_id 
        WHERE bids.freelancer_id=$user_id";
    $res = mysqli_query($conn, $sql);

    while($r = mysqli_fetch_assoc($res)) {
        echo "Bid on: <b>{$r['title']}</b> - \${$r['bid_amount']} ({$r['status']})<br>";
    }
}
?>