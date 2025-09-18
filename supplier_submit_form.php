<?php
// Assuming you have a database connection already established
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    //$supplierName = $_POST['supplier_name']; // Add This Option Later
    $name = $_POST['name'];
    $address = $_POST['address'];
    $contactNumber = $_POST['contactNumber'];
    $email = $_POST['email'];
    
    // Insert data into the database (you should sanitize and validate data before inserting)
    // Example query: INSERT INTO your_table_name (columns) VALUES (?, ?, ?, ...)
    // Use prepared statements to prevent SQL injection

    // Assuming $conn is your database connection
    $stmt = $conn->prepare("INSERT INTO supplier (name, email, address, contact_Number) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $address, $contactNumber);



    if ($stmt->execute()) {
        // Data inserted successful
        echo 'success';
    } else {
        // Error occurred while inserting data
       echo 'error';
    }
} else {
    // Request method is not POST, return an error
    echo json_encode(array('status' => 'error', 'message' => 'Invalid request method'));
}
?>
