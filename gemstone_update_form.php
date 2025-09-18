<?php
// Assuming you have a database connection already established
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    // $uniqueID = generateUniqueID($conn);
    $certificate_Id = $_POST['certificate_Id'];
    $SupplierName = $_POST['SupplierName']; 
    $measurement = $_POST['measurement'];
    $shape = $_POST['shape'];
    $optics_Character = $_POST['optics_Character'];
    $specific_Gravity = $_POST['specific_Gravity'];
    $weight = $_POST['weight'];
    $color = $_POST['color'];
    $refractive_index = $_POST['refractive_index'];
    $magnification = $_POST['magnification'];
    $conclusion = $_POST['conclusion'];
    $verify_signature = $_POST['verify_signature'];
    $comments = $_POST['comments'];
    // Insert data into the database (you should sanitize and validate data before inserting)
    // Example query: INSERT INTO your_table_name (columns) VALUES (?, ?, ?, ...)
    // Use prepared statements to prevent SQL injection
    $upload_folder = "uploads/";
    // Assuming $conn is your database connection

    if (isset($_FILES['behalf_photo']) && $_FILES['behalf_photo']['error'] === UPLOAD_ERR_OK) {
        $image_name = $_FILES['behalf_photo']['name'];
        $image_tmp = $_FILES['behalf_photo']['tmp_name'];
        $unique_image_name = time() . '_' . uniqid() . '_' . $image_name;
        $image_path = $upload_folder . $unique_image_name;

        // Move the uploaded file to the specified folder
        if (move_uploaded_file($image_tmp, $image_path)) {
            // Insert data into the database (you should sanitize and validate data before inserting)
            // Assuming $unique_image_name is the unique identifier for the record you want to update
            $stmt = $conn->prepare("UPDATE certificate SET
            behalf_Image = ?,
            SupplierName = ?,
            measurement = ?,
            shape_of_daimond = ?,
            optics_Character = ?,
            Specific_Gravity = ?,
            magnification = ?,
            gross_weight = ?,
            color = ?,
            Refractive_Index = ?,
            conclusion = ?,
            comments = ?,
            verify_signature = ?
            WHERE certificate_Id = ?"); // Use the unique identifier for the record here

        $stmt->bind_param("ssssssssssssss",  
            $unique_image_name,
            $supplierName,
            $measurement,
            $shape,
            $optics_Character,
            $specific_Gravity,
            $magnification,
            $weight,
            $color,
            $refractive_index,
            $conclusion,
            $comments,
            $verify_signature,
            $certificate_Id
        );

        if ($stmt->execute()) {
            // Data updated successfully
            echo 'success';
        } else {
            // Error occurred while updating data
            echo 'error';
        }

            } else {
                // Error moving the uploaded file
                echo 'upload_error';
            }
        } else {
            // Assuming $unique_image_name is the unique identifier for the record you want to update
            $stmt = $conn->prepare("UPDATE certificate SET
            SupplierName = ?,
            measurement = ?,
            shape_of_daimond = ?,
            optics_Character = ?,
            Specific_Gravity = ?,
            magnification = ?,
            gross_weight = ?,
            color = ?,
            Refractive_Index = ?,
            conclusion = ?,
            comments = ?,
            verify_signature = ?
            WHERE certificate_Id = ?"); // Use the unique identifier for the record here

        $stmt->bind_param("ssssssssssss",  
            $SupplierName,
            $measurement,
            $shape,
            $optics_Character,
            $specific_Gravity,
            $magnification,
            $weight,
            $color,
            $refractive_index,
            $conclusion,
            $comments,
            $verify_signature,
            $certificate_Id
        );

        if ($stmt->execute()) {
            // Data updated successfully
            echo 'success';
        } else {
            // Error occurred while updating data
            echo 'error';
        }

        }
} else {
    // Request method is not POST, return an error
    echo json_encode(array('status' => 'error', 'message' => 'Invalid request method'));
}
?>
