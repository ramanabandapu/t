<?php
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'];
  $name = $_POST['name'];
  $address = $_POST['address'];
  $email = $_POST['email'];
  $contact_number = $_POST['contact_Number'];

  // Update the supplier data in the database
  $query = "UPDATE supplier SET name='$name', address='$address', email='$email', contact_Number='$contact_number' WHERE id=$id";
  if (mysqli_query($conn, $query)) {
    header("Location: manage_suppliers.php"); // Redirect to the suppliers management page
    exit();
  } else {
    echo "Error updating supplier: " . mysqli_error($conn);
  }
}
?>
