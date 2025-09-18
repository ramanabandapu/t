<?php
require_once('connection.php'); // Include your database connection script

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["csvFile"])) {
    
    $file = $_FILES["csvFile"];

    // Check if the file was uploaded successfully
    if ($file["error"] === UPLOAD_ERR_OK) {
        $fileName = $file["name"];
        $fileTmpName = $file["tmp_name"];

        // Verify that the uploaded file is a CSV file
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        if (strtolower($fileExtension) === "csv") {
            // Prepare and execute SQL statements to insert CSV data into the database
            $csvData = file_get_contents($fileTmpName);
            $lines = explode("\n", $csvData);

            // Skip the first line (header) by starting the loop from index 1
            for ($i = 1; $i < count($lines); $i++) {
                $line = $lines[$i];
                $data = str_getcsv($line);

                // Check if the "SupplierName" field is not empty or null
                if (!empty($data[0])) {
                    // Assuming the image path is in the last column of your CSV
                    $imagePath = $data[11];

                    // Define the target directory for image uploads
                    $targetDir = "uploads/";

                    // Get the file extension
                    $imageExtension = pathinfo($imagePath, PATHINFO_EXTENSION);
                    
                    // Generate a unique name for the image
                    $newImageName = uniqid() . '.' . $imageExtension;

                    // Define the target file path
                    $targetFilePath = $targetDir.$newImageName;

                    // Check if the image path is valid and copy the image to the server
                    if (file_exists($imagePath) && copy($imagePath, $targetFilePath)) {
                        // Insert data into the database
                        // $query = "INSERT INTO supplier (name, address, email, contact_Number) VALUES (?, ?, ?, ?)";
                        // $stmt = mysqli_prepare($conn, $query);
                        // $name = $data[0]; // Assuming the name is in the first column
                        // $address = $data[1]; // Assuming the address is in the second column
                        // $email = $data[2]; // Assuming the email is in the third column
                        // $contactNumber = $data[3]; // Assuming the contact number is in the fourth column

                        // mysqli_stmt_bind_param($stmt, 'ssss', $name, $address, $email, $contactNumber);
                        // mysqli_stmt_execute($stmt);
                        
                        // Assuming you have a table named "certificate" with the same columns as in your CSV file
                        $sql = "INSERT INTO certificate (SupplierName, gross_weight, daimond_weight, shape_of_daimond, color, clarity, design_no, finish, description, comments, verify_signature, behalf_Image, CertificateType) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,'Jewellery')";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param(
                            "ssssssssssss", 
                            $data[0], $data[1], $data[2], $data[3], $data[4], $data[5],
                            $data[6], $data[7], $data[8], $data[9], $data[10], $newImageName
                        );
                        $stmt->execute();
                    } else {
                        echo "Error copying image: $imagePath";
                    }
                }
            }

            echo "success";
        } else {
            echo "Only CSV files are allowed.";
        }
    } else {
        echo "Error uploading the CSV file.";
    }
} else {
    echo "No file uploaded.";
}
?>
