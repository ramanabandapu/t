<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["images"])) {
    $uploadDirectory = 'uploads/'; // Specify the directory where you want to store the images

    // Check if the directory exists, create it if not
    if (!file_exists($uploadDirectory)) {
        mkdir($uploadDirectory, 0777, true);
    }

    $uploadedFiles = $_FILES["images"];

    $uploadResult = "";

    // Loop through the uploaded files
    for ($i = 0; $i < count($uploadedFiles["name"]); $i++) {
        $fileName = $uploadedFiles["name"][$i];
        $fileTmpName = $uploadedFiles["tmp_name"][$i];

        // Check if the file is a JPEG image
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        if (strtolower($fileExtension) === "jpg" || strtolower($fileExtension) === "jpeg") {
            // Generate a unique filename to prevent overwriting
            $uniqueFileName = uniqid() . "." . $fileExtension;

            // Move the uploaded file to the destination directory
            $destination = $uploadDirectory . $fileName;
            if (move_uploaded_file($fileTmpName, $destination)) {
                $uploadResult = "success";
            } else {
                $uploadResult = "error";
            }
        } else {
            $uploadResult = "invalid";
        }
    }

    echo $uploadResult;
} else {
    echo "No files uploaded.";
}
?>
