<?php include 'config.php'; ?>

<h2>Doctors</h2>

<?php
$result = $conn->query("SELECT * FROM doctors");

while ($row = $result->fetch_assoc()) {
  echo "<div>
          <h3>{$row['name']}</h3>
          <p>{$row['specialization']}</p>
          <a href='book.php?id={$row['id']}'>Book</a>
        </div>";
}
?>