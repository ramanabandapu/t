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
// print_r($csvData);
            // // Skip the first line (header) by starting the loop from index 1
            for ($i = 1; $i < count($lines); $i++) {
                $line = $lines[$i];
                $data = str_getcsv($line);                // Check if the "SupplierName" field is not empty or null
                if (!empty($data[0])) {
                     // Assuming the image path is in the last column of your CSV
                     $imagePath = $data[0];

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

                        $sql = "INSERT INTO certificate ( behalf_Image, SupplierName, measurement, shape_of_daimond, optics_Character, Specific_Gravity, magnification, gross_weight, color, Refractive_Index, conclusion, comments, verify_signature, CertificateType) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?, 'Gemstone')";

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param(
                            "sssssssssssss", 
                            $newImageName, $data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[7], $data[8], $data[9], $data[10], $data[11],$data[12]
                        );
                        $stmt->execute();
                        // print_r($stmt);
                        echo "success";
                     }else {
                        echo "Error copying image: $imagePath";
                    }
                    // $uniqueID = generateUniqueID($conn);

                    echo "error";
                }
                // echo "error2";
            }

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
