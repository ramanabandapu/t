<?php 
    include('connection.php'); 
    $GemstoneId = $_POST['GemstoneId'];
    $query = "SELECT * FROM certificate where certificate_Id  = $GemstoneId "; // Replace with your table name
    $result = mysqli_query($conn, $query);

    // Check if the query was successful and there are rows in the result set
    if ($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        // Return the data as JSON
        $responseData = [
            'id' => $row['certificate_Id'],
            'measurement' => $row['measurement'],
            'shape_of_daimond' => $row['shape_of_daimond'],
            'optics_Character' => $row['optics_Character'],
            'Specific_Gravity' => $row['Specific_Gravity'],
            'gross_weight' => $row['gross_weight'],
            'color' => $row['color'],
            'refractive_index' => $row['Refractive_Index'],
            'magnification' => $row['magnification'],
            'comments' => $row['comments'],
            'gridle_thickness' => $row['gridle_thickness'],
            'symmetry' => $row['symmetry'],
            'flourescence' => $row['flourescence'],
            'color' => $row['color'],
            'clarity' => $row['clarity'],
            'finish' => $row['finish'],
            'conclusion' => $row['conclusion'],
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