<?php
include('connection.php');

if (isset($_POST['certificate_Id'])) {
    $certificate_Id = $_POST['certificate_Id'];
    
    // Delete the certificate
    $query = "DELETE FROM certificate WHERE certificate_Id = $certificate_Id";
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        echo "success";
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete certificate']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No certificate ID provided']);
}
?>
