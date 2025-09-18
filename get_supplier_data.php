<?php 
    include('connection.php'); 
    $SupplierId = $_POST['SupplierId'];
    $query = "SELECT * FROM supplier where Supplier_Id  = $SupplierId "; // Replace with your table name
    $result = mysqli_query($conn, $query);

    // Check if the query was successful and there are rows in the result set
    if ($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        // Return the data as JSON
        $responseData = [
            'id' => $row['Supplier_Id'],
            'supplierName'=>$row['name'],
            'supplierAddress'=>$row['address'],
            'supplierEmail'=>$row['email'],
            'supplierContact'=>$row['contact_Number']

        ];
        echo json_encode($responseData);
    }else{
        echo 'error';
    }
    // echo $jewelry_id;
?>