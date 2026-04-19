<?php include 'config.php'; ?>

<form method="POST">
  <input name="name" placeholder="Name" required>
  <input name="email" placeholder="Email" required>
  <input name="password" type="password" required>
  
  <select name="role">
    <option value="patient">Patient</option>
    <option value="doctor">Doctor</option>
  </select>

  <button name="register">Register</button>
</form>

<?php
if (isset($_POST['register'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = $_POST['role'];

  $conn->query("INSERT INTO users (name,email,password,role)
                VALUES ('$name','$email','$password','$role')");

  echo "Registered!";
}
?>