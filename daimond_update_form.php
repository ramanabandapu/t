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
    $crown_angle = $_POST['crown_angle'];
    $table = $_POST['table'];
    $cut = $_POST['cut'];
    $polish = $_POST['polish'];
    $weight = $_POST['weight'];
    $total_depth = $_POST['total_depth'];
    $pavillion_depth = $_POST['pavillion_depth'];
    $gridle_thickness = $_POST['gridle_thickness'];
    $flouresence = $_POST['flouresence'];
    $symmetry = $_POST['symmetry'];
    $color = $_POST['color'];
    $clarity = $_POST['clarity'];
    $finish = $_POST['finish'];
    $comments = $_POST['comments'];
    $verify_signature = $_POST['verify_signature'];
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
            $stmt = $conn->prepare("UPDATE certificate SET
                behalf_Image = ?,
                SupplierName = ?,
                measurement = ?,
                shape_of_daimond = ?,
                crown_angle = ?,
                table_name = ?,
                cut = ?,
                polish = ?,
                daimond_weight = ?,
                total_depth = ?,
                pavillion_depth = ?,
                gridle_thickness = ?,
                flourescence = ?,
                symmetry = ?,
                color = ?,
                clarity = ?,
                finish = ?,
                comments = ?,
                verify_signature = ?
                WHERE certificate_Id = ?"); // Assuming certificate_Id is the unique identifier for your record

            $stmt->bind_param("sssssssssssssssssssi",
                $unique_image_name,
                $SupplierName,
                $measurement,
                $shape,
                $crown_angle,
                $table,
                $cut,
                $polish,
                $weight,
                $total_depth,
                $pavillion_depth,
                $gridle_thickness,
                $flouresence,
                $symmetry,
                $color,
                $clarity,
                $finish,
                $comments,
                $verify_signature,
                $certificate_Id // This should be the unique identifier for the record you want to update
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
            $stmt = $conn->prepare("UPDATE certificate SET
                SupplierName = ?,
                measurement = ?,
                shape_of_daimond = ?,
                crown_angle = ?,
                table_name = ?,
                cut = ?,
                polish = ?,
                daimond_weight = ?,
                total_depth = ?,
                pavillion_depth = ?,
                gridle_thickness = ?,
                flourescence = ?,
                symmetry = ?,
                color = ?,
                clarity = ?,
                finish = ?,
                comments = ?,
                verify_signature = ?
                WHERE certificate_Id = ?");

            $stmt->bind_param("sssssssssssssssssss", // Make sure there are 18 placeholders here
                $SupplierName,
                $measurement,
                $shape,
                $crown_angle,
                $table,
                $cut,
                $polish,
                $weight,
                $total_depth,
                $pavillion_depth,
                $gridle_thickness,
                $flouresence,
                $symmetry,
                $color,
                $clarity,
                $finish,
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
