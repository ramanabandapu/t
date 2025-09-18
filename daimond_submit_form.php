<?php
// Assuming you have a database connection already established
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    // $uniqueID = generateUniqueID($conn);
    $supplierName = $_POST['supplierName']; 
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
            // ... (your previous code)
        $stmt = $conn->prepare("INSERT INTO certificate
        (behalf_Image,SupplierName,measurement, shape_of_daimond, crown_angle, table_name, cut, polish, daimond_weight, total_depth, pavillion_depth, gridle_thickness, flourescence, symmetry, color, clarity, finish, comments, verify_signature,CertificateType) VALUES (?,?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,'Diamond')");
        $stmt->bind_param("sssssssssssssssssss",$unique_image_name,$supplierName, $measurement, $shape, $crown_angle, $table, $cut, $polish, $weight, $total_depth, $pavillion_depth, $gridle_thickness, $flouresence, $symmetry, $color, $clarity, $finish, $comments, $verify_signature);


                if ($stmt->execute()) {
                    // Data inserted successful
                    echo 'success';
                } else {
                    // Error occurred while inserting data
                echo 'error';
                }
            } else {
                // Error moving the uploaded file
                echo 'upload_error';
            }
        } else {
        // File upload error
        echo 'file_error';
        }
} else {
    // Request method is not POST, return an error
    echo json_encode(array('status' => 'error', 'message' => 'Invalid request method'));
}
?>
