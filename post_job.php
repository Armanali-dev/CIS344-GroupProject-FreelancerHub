<?php include('db_connect.php'); session_start(); ?>
<?php
echo "<a href='dashboard.php'>Back to Dashboard</a><br><br>";
if ($_SESSION['role'] != 'client') { header("Location: dashboard.php"); exit; }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $budget = $_POST['budget'];
    $cid = $_SESSION['user_id'];
    $sql = "INSERT INTO jobs (client_id, title, description, budget) VALUES ('$cid','$title','$desc','$budget')";
    mysqli_query($conn, $sql);
    header("Location: dashboard.php");
}
?>
<form method="POST">
  <h3>Post a Job</h3>
  <input type="text" name="title" placeholder="Job Title" required><br>
  <textarea name="description" placeholder="Description" required></textarea><br>
  <input type="number" step="0.01" name="budget" placeholder="Budget" required><br>
  <button type="submit">Post Job</button>
</form>