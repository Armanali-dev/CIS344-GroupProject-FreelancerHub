<?php include('db_connect.php'); session_start(); ?>
<?php
echo "<a href='dashboard.php'>Back to Dashboard</a><br><br>";
if ($_SESSION['role'] != 'freelancer') { header("Location: dashboard.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $job_id = $_POST['job_id'];
    $amount = $_POST['bid_amount'];
    $msg = $_POST['message'];
    $fid = $_SESSION['user_id'];
    $sql = "INSERT INTO bids (job_id, freelancer_id, bid_amount, message) VALUES ('$job_id','$fid','$amount','$msg')";
    mysqli_query($conn, $sql);
}

$sql = "SELECT jobs.job_id, jobs.title, jobs.budget, users.username FROM jobs 
        JOIN users ON jobs.client_id=users.id";
$res = mysqli_query($conn, $sql);
while($r = mysqli_fetch_assoc($res)) {
    echo "<form method='POST'>
            <h4>{$r['title']} (Budget: \${$r['budget']})</h4>
            <input type='hidden' name='job_id' value='{$r['job_id']}'>
            <input type='number' step='0.01' name='bid_amount' placeholder='Your Bid' required><br>
            <textarea name='message' placeholder='Message'></textarea><br>
            <button type='submit'>Place Bid</button>
          </form><hr>";
}
?>