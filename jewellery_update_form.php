<?php
// Assuming you have a database connection already established
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    // $uniqueID = generateUniqueID($conn);
    $certificate_Id = $_POST['certificate_Id'];
    $supplierName = $_POST['supplierName']; // Add This Option Later
    $grossWeight = $_POST['gross_weight'];
    $shapeOfDiamond = $_POST['shape_of_daimond'];
    $clarity = $_POST['clarity'];
    $finish = $_POST['finish'];
    $comments = $_POST['comments'];
    $daimond_weight = $_POST['daimond_weight'];
    $color = $_POST['color'];
    $designNo = $_POST['design_no'];
    $description = $_POST['description'];
    $verifySignature = $_POST['verify_signature'];

    // Specify the folder where you want to save uploaded images
    $upload_folder = "uploads/";

    // Check if the file was uploaded successfully
    if (isset($_FILES['behalf_photo']) && $_FILES['behalf_photo']['error'] === UPLOAD_ERR_OK) {
        $image_name = $_FILES['behalf_photo']['name'];
        $image_tmp = $_FILES['behalf_photo']['tmp_name'];
        $unique_image_name = time() . '_' . uniqid() . '_' . $image_name;
        $image_path = $upload_folder . $unique_image_name;

        // Move the uploaded file to the specified folder
        if (move_uploaded_file($image_tmp, $image_path)) {
            // Prepare the SQL statement for updating
            $stmt = $conn->prepare("UPDATE certificate SET
            behalf_Image = ?,
            SupplierName = ?,
            gross_weight = ?,
            shape_of_daimond = ?,
            clarity = ?,
            finish = ?,
            comments = ?,
            daimond_weight = ?,
            color = ?,
            design_no = ?,
            description = ?,
            verify_signature = ?
            WHERE certificate_Id = ?");

            // Bind the parameters
            $stmt->bind_param("ssssssssssssi", $unique_image_name,$supplierName, $grossWeight, $shapeOfDiamond, $clarity, $finish, $comments, $daimond_weight, $color, $designNo, $description, $verifySignature, $certificate_Id);

            if ($stmt->execute()) {
            // Data updated successfully
            echo 'success';
            } else {
            // Error occurred while updating data
            echo 'error';
            }
        } else {
            // Error moving the uploaded file
            echo json_encode(array('status' => 'upload_error', 'message' => 'Error moving the uploaded file'));
        }
    } else {
        // Prepare the SQL statement for updating
        $stmt = $conn->prepare("UPDATE certificate SET
        SupplierName = ?,
        gross_weight = ?,
        shape_of_daimond = ?,
        clarity = ?,
        finish = ?,
        comments = ?,
        daimond_weight = ?,
        color = ?,
        design_no = ?,
        description = ?,
        verify_signature = ?
        WHERE certificate_Id = ?");

        // Bind the parameters
        $stmt->bind_param("sssssssssssi", $supplierName, $grossWeight, $shapeOfDiamond, $clarity, $finish, $comments, $daimond_weight, $color, $designNo, $description, $verifySignature, $certificate_Id);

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
