<?php include('db_connect.php'); ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username','$email','$password','$role')";
    mysqli_query($conn, $sql);
    header("Location: login.php");
}
?>
<form method="POST">
  <h3>Register</h3>
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <select name="role">
    <option value="client">Client</option>
    <option value="freelancer">Freelancer</option>
  </select><br>
  <button type="submit">Register</button>
</form>