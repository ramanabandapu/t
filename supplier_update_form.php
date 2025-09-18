<?php
// Assuming you have a database connection already established
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    // $uniqueID = generateUniqueID($conn);
    $Supplier_Id = $_POST['supplierId'];
    $name = $_POST['name']; 
    $email = $_POST['email'];
    $address = $_POST['address'];
    $contact_Number = $_POST['contact_Number'];
    // Insert data into the database (you should sanitize and validate data before inserting)

            // Insert data into the database (you should sanitize and validate data before inserting)
            $stmt = $conn->prepare("UPDATE supplier SET
                name = ?,
                email = ?,
                address = ?,
                contact_Number = ?
                WHERE Supplier_Id = ?"); // Assuming certificate_Id is the unique identifier for your record

            $stmt->bind_param("ssssi",
                $name,
                $email,
                $address,
                $contact_Number,
                $Supplier_Id // This should be the unique identifier for the record you want to update
            );

            if ($stmt->execute()) {
                // Data updated successfully
                echo 'success';
            } else {
                // Error occurred while updating data
                echo 'error';
            }

} else {
    // Request method is not POST, return an error
    echo json_encode(array('status' => 'error', 'message' => 'Invalid request method'));
}
?>
