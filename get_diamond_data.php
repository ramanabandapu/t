<?php 
    include('connection.php'); 
    $DiamondId = $_POST['DiamondId'];
    $query = "SELECT * FROM certificate where certificate_Id  = $DiamondId "; // Replace with your table name
    $result = mysqli_query($conn, $query);

    // Check if the query was successful and there are rows in the result set
    if ($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        // Return the data as JSON
        $responseData = [
            'id' => $row['certificate_Id'],
            'measurement' => $row['measurement'],
            'shape_of_daimond' => $row['shape_of_daimond'],
            'crown_angle' => $row['crown_angle'],
            'table_name' => $row['table_name'],
            'cut' => $row['cut'],
            'polish' => $row['polish'],
            'daimond_weight' => $row['daimond_weight'],
            'total_depth' => $row['total_depth'],
            'pavillion_depth' => $row['pavillion_depth'],
            'gridle_thickness' => $row['gridle_thickness'],
            'symmetry' => $row['symmetry'],
            'flourescence' => $row['flourescence'],
            'color' => $row['color'],
            'clarity' => $row['clarity'],
            'finish' => $row['finish'],
            'comments' => $row['comments'],
            'verify_signature' => $row['verify_signature'],
            'SupplierName' => $row['SupplierName']
        ];
        echo json_encode($responseData);
    }else{
        echo 'error';
    }
    // echo $jewelry_id;
?>