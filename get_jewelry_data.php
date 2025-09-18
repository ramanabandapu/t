<?php 
    include('connection.php'); 
    $jewelleryId = $_POST['jewelry_id'];
    $query = "SELECT * FROM certificate where certificate_Id  = $jewelleryId "; // Replace with your table name
    $result = mysqli_query($conn, $query);

    // Check if the query was successful and there are rows in the result set
    if ($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        // Return the data as JSON
        $responseData = [
            'id' => $row['certificate_Id'],
            'gross_weight' => $row['gross_weight'],
            'shape_of_daimond' =>$row['shape_of_daimond'],
            'clarity' => $row['clarity'],
            'finish' => $row['finish'],
            'comments' => $row['comments'],
            'daimond_weight' => $row['daimond_weight'],
            'color' => $row['color'],
            'design_no'=>$row['design_no'],
            'description' => $row['description'],
            'verify_signature' => $row['verify_signature'],
            'SupplierName' => $row['SupplierName']
        ];

        echo json_encode($responseData);
    }else{
        echo 'error';
    }
    // echo $jewelry_id;
?>