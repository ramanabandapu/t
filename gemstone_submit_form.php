<?php
// Assuming you have a database connection already established
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    // $uniqueID = generateUniqueID($conn);
    $supplierName = $_POST['supplierName']; // Add This Option Later
    $measurement =$_POST['measurement'];
    $shape = $_POST['shape'];
    $optics_Character = $_POST['optics_Character'];
    $specific_Gravity = $_POST['specific_Gravity'];
    $magnification = $_POST['magnification'];
    $weight = $_POST['weight'];
    $color = $_POST['color'];
    $refractive_index = $_POST['refractive_index'];
    $conclusion = $_POST['conclusion'];
    $verify_signature = $_POST['verify_signature'];
    $comments = $_POST['comments'];

    $upload_folder = "uploads/";
    // Assuming $conn is your database connection

    if (isset($_FILES['behalf_photo']) && $_FILES['behalf_photo']['error'] === UPLOAD_ERR_OK) {
        $image_name = $_FILES['behalf_photo']['name'];
        $image_tmp = $_FILES['behalf_photo']['tmp_name'];
        $unique_image_name = time() . '_' . uniqid() . '_' . $image_name;
        $image_path = $upload_folder . $unique_image_name;

        // Move the uploaded file to the specified folder
        if (move_uploaded_file($image_tmp, $image_path)) {
            $stmt = $conn->prepare("INSERT INTO certificate ( behalf_Image, SupplierName, measurement, shape_of_daimond, optics_Character, Specific_Gravity, magnification, gross_weight, color, Refractive_Index, comments,conclusion, verify_signature, CertificateType) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?, 'Gemstone')");
            $stmt->bind_param("sssssssssssss",  $unique_image_name, $supplierName, $measurement, $shape, $optics_Character, $specific_Gravity, $magnification, $weight, $color, $refractive_index, $comments,$conclusion, $verify_signature);
        if ($stmt->execute()) {
            // Data inserted successfully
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
