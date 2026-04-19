<?php include 'config.php';

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM prescriptions WHERE appointment_id='$id'");
$row = $res->fetch_assoc();
?>

<div class="card">
  <h3>Prescription</h3>
  <p><strong>Medicines:</strong> <?php echo $row['medicines']; ?></p>
  <p><strong>Instructions:</strong> <?php echo $row['instructions']; ?></p>
</div>