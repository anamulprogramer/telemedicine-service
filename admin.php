<?php 
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<link rel="stylesheet" href="assets/style.css">
<?php include 'navbar.php'; ?>

<div class="container">
  <h2>Welcome <?php echo $_SESSION['user']['name']; ?></h2>

  <div class="grid">
    <div class="card"><a href="doctors.php">Doctors</a></div>
    <div class="card"><a href="appointments.php">Appointments</a></div>
  </div>
</div>