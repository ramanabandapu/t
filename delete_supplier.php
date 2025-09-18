<?php
include('connection.php');

if (isset($_POST['supplierId'])) {
    $supplierId = $_POST['supplierId'];
    
    // Delete the certificate
    $query = "DELETE FROM supplier WHERE Supplier_Id = $supplierId";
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
