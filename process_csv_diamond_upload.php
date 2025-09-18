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
                    $imagePath = $data[18];

                    // Define the target directory for image uploads
                    $targetDir = "uploads/";

                    // Get the file extension
                    $imageExtension = pathinfo($imagePath, PATHINFO_EXTENSION);
                    
                    // Generate a unique name for the image
                    $newImageName = uniqid() . '.' . $imageExtension;

                    // Define the target file path
                    $targetFilePath = $newImageName;

                    // Check if the image path is valid and copy the image to the server
                    if (file_exists($imagePath) && copy($imagePath, $targetFilePath)) {
                        // $uniqueID = generateUniqueID($conn);

                    $sql = "INSERT INTO certificate (SupplierName, measurement, daimond_weight, shape_of_daimond, total_depth, crown_angle, pavillion_depth, table_name, gridle_thickness, cut, symmetry, polish, flourescence, color, clarity, finish, comments, verify_signature, behalf_Image, CertificateType) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Diamond')";

                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param(
                        "sssssssssssssssssss", 
                        $data[0], $data[1], $data[2], $data[3], $data[4], $data[5],
                        $data[6], $data[7], $data[8], $data[9], $data[10], $data[11], $data[12],
                        $data[13], $data[14], $data[15], $data[16], $data[17], $data[18]
                    );
                    $stmt->execute();
                    }else {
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
