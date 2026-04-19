<?php include 'config.php'; 

$doctor_id = $_GET['id'];
$patient_id = $_SESSION['user']['id'];
?>

<form method="POST">
  <input type="datetime-local" name="date">
  <button name="book">Confirm</button>
</form>

<?php
if (isset($_POST['book'])) {
  $date = $_POST['date'];

  $conn->query("INSERT INTO appointments (patient_id, doctor_id, date)
                VALUES ('$patient_id','$doctor_id','$date')");

  echo "Appointment booked!";
}
?>