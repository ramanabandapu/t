<?php
require_once('tcpdf/tcpdf.php'); // Include the TCPDF library
require_once('connection.php');

if (isset($_POST['reportNumber'])) {
    // Get the report number from the form submission
    $reportNumber = $_POST['reportNumber'];

    $sql = "SELECT * FROM certificate WHERE certificate_Id = '$reportNumber'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Determine the certificate type
        $certificateType = $row['CertificateType'];

        // Initialize TCPDF
        $pdf = new TCPDF();
        $pdf->SetMargins(10, 10, 10);
        $pdf->AddPage();

        // Add content based on the certificate type
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 10, 'Report Number: ' . $row['certificate_Id'], 0, 1);
        
        // Add more content as needed based on the certificate type
        if ($certificateType == 'Jewellery') {
            if (isset($row['certificate_Id'])) {
                // Create a new PDF instance
                $pageWidth = 210; // Width of the page
                $pageHeight = 297; // Height of the page
                $orientation = 'L'; // 'P' for portrait, 'L' for landscape
    
                $pdf = new TCPDF($orientation, 'mm', array($pageWidth, $pageHeight)); // 'L' for landscape orientation
                $pdf->setPrintHeader(false);
                $pdf->setPrintFooter(false);
                $pdf->SetAutoPageBreak(false);
                // Add a page
                $pdf->AddPage();
                // Set margins to zero (0)
                $pdf->SetMargins(0, 0, 0);
    
                // Set cell paddings to zero (0)
                $pdf->SetCellPaddings(0, 0, 0, 0);
                // $img_file = 'assets/img/certificate.jpg';
                // $pdf->Image($img_file, 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);
    
                $pdf->SetFont('helvetica', 'R', 10);
                $date = date('Y-m-d');
                // $pdf->SetXY(0, 0);
                // $pdf->Cell(115, 190, '', 1, 1, 0, 0);
                $pdf->SetXY(115, 0);
                $pdf->Cell(115, 210, '', 0, 1, 0, 0);
                $pdf->SetXY(0, 21);
    
                $pdf->SetFillColor(41, 38, 115); // RGB color for blue
    
                // Set the line width for the border (adjust as needed)
                $pdf->SetLineWidth(0.2); // 0.2mm
    
                // Add record data to the PDF
                $pdf->Cell(297, 6, '', 0, 1, 'L', 1);
                $pdf->SetXY(10, 22);
                $pdf->SetTextColor(255, 255, 255);
                $pdf->Cell(0, 0, 'STUDDED JEWELLERY REPORT', 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(145, 22);
                $pdf->SetTextColor(255, 255, 255);
                $pdf->Cell(0, 0, 'ADDITIONAL INFORMATION', 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(10, 39);
                $pdf->SetTextColor(0, 0, 0);
                $pdf->Cell(0, 0, 'Report No : '.$row['certificate_Id'], 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(80, 39);
                $pdf->Cell(0, 0, 'Date : '.$date, 0, 1, 'E'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(10, 49);
                $pdf->SetFont('helvetica', 'B', 15);
                $pdf->Cell(0, 0, 'Description of Article', 0, 1, 'S');
                $pdf->SetXY(10, 57);
                $pdf->SetFont('helvetica', 'R', 10);
                $pdf->MultiCell(105, 0, $row['description'], 0, 'L');
                $pdf->SetXY(10, 72);
                $pdf->Cell(0, 0, 'Shape/Cut : '.$row['shape_of_daimond'], 0, 0, 'S');
                $pdf->SetXY(10, 80);
                $pdf->Cell(0, 0, 'Gross WT : '.$row['gross_weight'], 0, 0, 'S');
                $pdf->SetXY(10, 88);
                $pdf->Cell(0, 0, 'Diamond WT : '.$row['daimond_weight'], 0, 0, 'S');
                $pdf->SetXY(10, 96);
                $pdf->Cell(0, 0, 'Min.Color : '.$row['color'], 0, 0, 'S');
                $pdf->SetXY(10, 104);
                $pdf->Cell(0, 0, 'Min.Clarity : '.$row['clarity'], 0, 0, 'S');
                $pdf->SetXY(10, 112);
                $pdf->Cell(0, 0, 'Finish : '.$row['finish'], 0, 0, 'S');
                $pdf->SetXY(10, 120);
                $pdf->MultiCell(105, 0, 'Comments : '.$row['comments'], 0, 'S');
                $pdf->SetXY(10, 130);
                $pdf->Cell(0, 0, 'Design.No : '.$row['design_no'], 0, 0, 'S');
                $pdf->Image('uploads/'.$row['behalf_Image'], 30, 142, 42, 42);
                $pdf->Image('uploads/'.$row['behalf_Image'], 245, 130, 35, 35);
                
                $pdf->Image('uploads/logo.jpg', 3, 1, 52, 18);
                $pdf->SetXY(45, 185);
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->Cell(0, 0, 'Photo Approx', 0, 0, 'S');
                $pdf->SetXY(235, 30);
                $pdf->SetFont('helvetica', 'R', 8);
                $pdf->Cell(0, 0, 'Report No : '.$row['certificate_Id'], 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                
                $pdf->SetXY(235, 35);
                $pdf->Cell(0, 0, 'Date : '.$date, 0, 1, 'E'); // Replace 'record_data_field_name' with the actual field name from your database
    
                $pdf->SetXY(235, 50);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(0, 0, 'Description of Article', 0, 1, 'S');
                $pdf->SetXY(235, 55);
                $pdf->SetFont('helvetica', 'R', 8);
                $pdf->MultiCell(60, 0, $row['description'], 0, 'L');
    
                $pdf->SetXY(235, 70);
                $pdf->Cell(0, 0, 'Shape/Cut : '.$row['shape_of_daimond'], 0, 0, 'S');
                $pdf->SetXY(235, 76);
                $pdf->Cell(0, 0, 'Gross WT : '.$row['gross_weight'], 0, 0, 'S');
                $pdf->SetXY(235, 82);
                $pdf->Cell(0, 0, 'Diamond WT : '.$row['daimond_weight'], 0, 0, 'S');
                $pdf->SetXY(235, 88);
                $pdf->Cell(0, 0, 'Min.Color : '.$row['color'], 0, 0, 'S');
                $pdf->SetXY(235, 94);
                $pdf->Cell(0, 0, 'Min.Clarity : '.$row['clarity'], 0, 0, 'S');
                $pdf->SetXY(235, 100);
                $pdf->Cell(0, 0, 'Finish : '.$row['finish'], 0, 0, 'S');
                $pdf->SetXY(235, 106);
                $pdf->MultiCell(0, 0, 'Comments : '.$row['comments'], 0, 'S');
                $pdf->SetXY(235, 120);
                $pdf->Cell(0, 0, 'Design.No : '.$row['design_no'], 0, 0, 'S');
                $pdf->SetXY(253, 167);
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->Cell(0, 0, 'Photo Approx', 0, 0, 'S');
                $pdf->SetXY(120, 40);
                $pdf->SetFont('helvetica', 'R', 10);
                $pdf->Cell(0, 0, 'Shapes Of Diamond', 0, 0, 'S');
                $pdf->Image('uploads/jewellery_1.jpg', 120, 46, 100, 40);
                $pdf->Image('uploads/jewellery_2.jpg', 140, 88, 60, 85);
                
                // Set line color (R, G, B)
                $pdf->SetDrawColor(0, 0, 0); // Black color (0, 0, 0)
    
                // Set line width
                $pdf->SetLineWidth(0.5); // Line width in millimeters
    
                // Draw a rectangle at (x, y) with width and height
                $x = 170; // X-coordinate
                $y = 185; // Y-coordinate
                $width = 40; // Width
                $height = 0; // Height
                $pdf->Rect($x, $y, $width, $height);
    
                $pdf->SetXY(170, 177);
                $pdf->SetFont('timesI', 'R', 20);
                $pdf->Cell(40, 0, $row['verify_signature'], 0, 0, 'S');
                $pdf->SetXY(180, 187);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(40, 0, 'Gemologist', 0, 0, 'S');
                $pdf->Image('uploads/qrcode.jpg', 80, 185, 20, 20);
                $pdf->Image('uploads/qrcode.jpg',255, 185, 15, 15);
                $pdf->SetDrawColor(0, 0, 0);
                $pdf->SetLineWidth(0.5);
                $pdf->Rect(132.5, 195, 80, 0);
                $pdf->SetXY(115, 197);
                $pdf->SetFont('helvetica', 'R', 6);
                $pdf->MultiCell(110, 0, 'Security features included in this document are QR Code, Hologram, Watermarked paper and additional features not listed, that, as a composite, exceed industry security standards.', 0, 'C');
                // Output the PDF
                $pdf->Output('record.pdf', 'I'); // 'I' for inline display
    
                // Exit to prevent further script execution
                exit();
            } else {
                // Handle the case where 'record_id' key is not found in the $row array
                echo "Record ID not found in database.";
            }
            // Add other Jewellery-specific content here
        } elseif ($certificateType == 'Diamond') {
            if (isset($row['certificate_Id'])) {
                // Create a new PDF instance
                $pageWidth = 210; // Width of the page
                $pageHeight = 297; // Height of the page
                $orientation = 'L'; // 'P' for portrait, 'L' for landscape
    
                $pdf = new TCPDF($orientation, 'mm', array($pageWidth, $pageHeight)); // 'L' for landscape orientation
                $pdf->setPrintHeader(false);
                $pdf->setPrintFooter(false);
                $pdf->SetAutoPageBreak(false);
                // Add a page
                $pdf->AddPage();
                // Set margins to zero (0)
                $pdf->SetMargins(0, 0, 0);
    
                // Set cell paddings to zero (0)
                $pdf->SetCellPaddings(0, 0, 0, 0);
                // $img_file = 'assets/img/certificate.jpg';
                // $pdf->Image($img_file, 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);
    
                $pdf->SetFont('helvetica', 'R', 10);
                $date = date('Y-m-d');
                // $pdf->SetXY(0, 0);
                // $pdf->Cell(115, 190, '', 1, 1, 0, 0);
                $pdf->SetXY(115, 0);
                $pdf->Cell(115, 210, '', 0, 1, 0, 0);
                $pdf->SetXY(0, 21);
    
                $pdf->SetFillColor(41, 38, 115); // RGB color for blue
    
                // Set the line width for the border (adjust as needed)
                $pdf->SetLineWidth(0.2); // 0.2mm
    
                // Add record data to the PDF
                $pdf->Cell(297, 6, '', 0, 1, 'L', 1);
                $pdf->SetXY(10, 22);
                $pdf->SetTextColor(255, 255, 255);
                $pdf->Cell(0, 0, 'DIAMOND REPORT', 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(145, 22);
                $pdf->SetTextColor(255, 255, 255);
                $pdf->Cell(0, 0, 'ADDITIONAL INFORMATION', 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(10, 39);
                $pdf->SetTextColor(0, 0, 0);
                $pdf->Cell(0, 0, 'Report No : '.$row['certificate_Id'], 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(80, 39);
                $pdf->Cell(0, 0, 'Date : '.$date, 0, 1, 'E'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(10, 49);
                $pdf->SetFont('helvetica', 'B', 15);
                $pdf->Cell(0, 0, 'Description of Article', 0, 1, 'S');
                $pdf->SetXY(10, 52);
                $pdf->SetFont('helvetica', 'R', 10);
                $pdf->MultiCell(105, 0, $row['description'], 0, 'L');
                $pdf->SetXY(10, 72);
                $pdf->Cell(0, 0, 'Shape & Cutting Edge Style : '.$row['shape_of_daimond'], 0, 0, 'S');
                $pdf->SetXY(10, 80);
                $pdf->Cell(0, 0, 'Measurements : '.$row['measurement'], 0, 0, 'S');
                $pdf->SetXY(10, 88);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(0, 0, 'Grading Result', 0, 0, 'S');
                $pdf->SetXY(10, 96);
                $pdf->SetFont('helvetica', 'R', 10);
                $pdf->Cell(0, 0, 'Carat Weight : '.$row['daimond_weight'], 0, 0, 'S');
                $pdf->SetXY(10, 104);
                $pdf->Cell(0, 0, 'Color Grade : '.$row['color'], 0, 0, 'S');
                $pdf->SetXY(10, 112);
                $pdf->Cell(0, 0, 'Clarity Grade : '.$row['clarity'], 0, 0, 'S');
                $pdf->SetXY(10, 120);
                $pdf->cell(0, 0, 'Cut Grade : '.$row['cut'], 0,0, 'S');
                $pdf->SetXY(10, 128);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(0, 0, 'Additional Grading Characteristics', 0, 0, 'S');
                $pdf->SetXY(10, 136);
                $pdf->SetFont('helvetica', 'R', 10);
                $pdf->cell(0, 0, 'Polish : '.$row['polish'], 0,0, 'S');
                $pdf->SetXY(10, 144);
                $pdf->cell(0, 0, 'Symmetry : '.$row['symmetry'], 0,0, 'S');
                $pdf->SetXY(10, 152);
                $pdf->cell(0, 0, 'Gridle : '.$row['gridle_thickness'], 0,0, 'S');
                $pdf->SetXY(10, 160);
                $pdf->cell(0, 0, 'Flourescense : '.$row['flourescence'], 0,0, 'S');
                $pdf->SetXY(10, 168);
                $pdf->MultiCell(0, 0, 'Comments : '.$row['comments'], 0, 'S');
                $pdf->Image('uploads/'.$row['behalf_Image'], 30, 175, 30, 30);
                $pdf->Image('uploads/'.$row['behalf_Image'], 245, 130, 35, 35);
                
                $pdf->Image('uploads/logo.jpg', 3, 1, 52, 18);
                $pdf->SetXY(30, 205);
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->Cell(0, 0, 'Photo Approx', 0, 0, 'S');
                $pdf->SetXY(235, 30);
                $pdf->SetFont('helvetica', 'R', 8);
                $pdf->SetTextColor(0, 0, 0);
                $pdf->Cell(0, 0, 'Report No : '.$row['certificate_Id'], 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(235, 35);
                $pdf->Cell(0, 0, 'Date : '.$date, 0, 1, 'E'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(235, 40);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(0, 0, 'Description of Article', 0, 1, 'S');
                $pdf->SetXY(235, 42);
                $pdf->SetFont('helvetica', 'R', 8);
                $pdf->MultiCell(105, 0, $row['description'], 0, 'L');
                $pdf->SetXY(235, 53);
                $pdf->MultiCell(0, 0, 'Shape & Cutting Edge Style : '.$row['shape_of_daimond'], 0, 'S');
                $pdf->SetXY(235, 60);
                $pdf->Cell(0, 0, 'Measurements : '.$row['measurement'], 0, 0, 'S');
                $pdf->SetXY(235, 65);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(0, 0, 'Grading Result', 0, 0, 'S');
                $pdf->SetXY(235, 70);
                $pdf->SetFont('helvetica', 'R', 8);
                $pdf->Cell(0, 0, 'Carat Weight : '.$row['daimond_weight'], 0, 0, 'S');
                $pdf->SetXY(235, 75);
                $pdf->Cell(0, 0, 'Color Grade : '.$row['color'], 0, 0, 'S');
                $pdf->SetXY(235, 80);
                $pdf->Cell(0, 0, 'Clarity Grade : '.$row['clarity'], 0, 0, 'S');
                $pdf->SetXY(235, 85);
                $pdf->cell(0, 0, 'Cut Grade : '.$row['cut'], 0,0, 'S');
                $pdf->SetXY(235, 90);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(0, 0, 'Additional Grading Characteristics', 0, 0, 'S');
                $pdf->SetXY(235, 95);
                $pdf->SetFont('helvetica', 'R', 8);
                $pdf->cell(0, 0, 'Polish : '.$row['polish'], 0,0, 'S');
                $pdf->SetXY(235, 100);
                $pdf->cell(0, 0, 'Symmetry : '.$row['symmetry'], 0,0, 'S');
                $pdf->SetXY(235, 105);
                $pdf->cell(0, 0, 'Gridle : '.$row['gridle_thickness'], 0,0, 'S');
                $pdf->SetXY(235, 110);
                $pdf->cell(0, 0, 'Flourescense : '.$row['flourescence'], 0,0, 'S');
                $pdf->SetXY(235, 115);
                $pdf->MultiCell(0, 0, 'Comments : '.$row['comments'], 0, 'S');
                
                $pdf->Image('uploads/logo.jpg', 3, 1, 52, 18);
                $pdf->SetXY(30, 205);
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->Cell(0, 0, 'Photo Approx', 0, 0, 'S');
                $pdf->SetFont('helvetica', 'R', 10);
                $pdf->Cell(0, 0, 'Shapes Of Daimond', 0, 0, 'S');
                $pdf->Image('uploads/diamond_1.jpg', 120, 30, 90, 143);
                
                // Set line color (R, G, B)
                $pdf->SetDrawColor(0, 0, 0); // Black color (0, 0, 0)
    
                // Set line width
                $pdf->SetLineWidth(0.5); // Line width in millimeters
    
                 // Draw a rectangle at (x, y) with width and height
                $x = 170; // X-coordinate
                $y = 185; // Y-coordinate
                $width = 40; // Width
                $height = 0; // Height
                $pdf->Rect($x, $y, $width, $height);
    
                $pdf->SetXY(170, 177);
                $pdf->SetFont('timesI', 'R', 20);
                $pdf->Cell(40, 0, $row['verify_signature'], 0, 0, 'S');
                $pdf->SetXY(180, 187);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(40, 0, 'Gemologist', 0, 0, 'S');
                $pdf->Image('uploads/qrcode.jpg', 80, 185, 20, 20);
                $pdf->Image('uploads/qrcode.jpg',255, 185, 15, 15);
                $pdf->SetDrawColor(0, 0, 0);
                $pdf->SetLineWidth(0.5);
                $pdf->Rect(132.5, 195, 80, 0);
                $pdf->SetXY(115, 197);
                $pdf->SetFont('helvetica', 'R', 6);
                $pdf->MultiCell(110, 0, 'Security features included in this document are QR Code, Hologram, Watermarked paper and additional features not listed, that, as a composite, exceed industry security standards.', 0, 'C');
                // Output the PDF
                $pdf->Output('record.pdf', 'I'); // 'I' for inline display
    
                // Exit to prevent further script execution
                exit();
            } else {
                // Handle the case where 'record_id' key is not found in the $row array
                echo "Record ID not found in database.";
            }
            // Add other Diamond-specific content here
        } elseif ($certificateType == 'Gemstone') {
            if (isset($row['certificate_Id'])) {
                // Create a new PDF instance
                $pageWidth = 210; // Width of the page
                $pageHeight = 297; // Height of the page
                $orientation = 'L'; // 'P' for portrait, 'L' for landscape
    
                $pdf = new TCPDF($orientation, 'mm', array($pageWidth, $pageHeight)); // 'L' for landscape orientation
                $pdf->setPrintHeader(false);
                $pdf->setPrintFooter(false);
                $pdf->SetAutoPageBreak(false);
                // Add a page
                $pdf->AddPage();
                // Set margins to zero (0)
                $pdf->SetMargins(0, 0, 0);
    
                // Set cell paddings to zero (0)
                $pdf->SetCellPaddings(0, 0, 0, 0);
                // $img_file = 'assets/img/certificate.jpg';
                // $pdf->Image($img_file, 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);
                // $pdf->AddFont('helvetica', '', 'helvetica.ttf');
                $pdf->SetFont('helvetica', 'R', 10);
                $date = date('Y-m-d');
                // $pdf->SetXY(0, 0);
                // $pdf->Cell(115, 190, '', 1, 1, 0, 0);
                $pdf->SetXY(115, 0);
                $pdf->Cell(115, 210, '', 0, 1, 0, 0);
                $pdf->SetXY(0, 21);
    
                $pdf->SetFillColor(41, 38, 115); // RGB color for blue
    
                // Set the line width for the border (adjust as needed)
                $pdf->SetLineWidth(0.2); // 0.2mm
    
                // Add record data to the PDF
                $pdf->Cell(297, 6, '', 0, 1, 'L', 1);
                $pdf->SetXY(10, 22);
                $pdf->SetTextColor(255, 255, 255);
                $pdf->Cell(0, 0, 'GEMSTONE REPORT', 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(145, 22);
                $pdf->SetTextColor(255, 255, 255);
                $pdf->Cell(0, 0, 'ADDITIONAL INFORMATION', 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(10, 39);
                $pdf->SetTextColor(0, 0, 0);
                $pdf->Cell(0, 0, 'Report No : '.$row['certificate_Id'], 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(80, 39);
                $pdf->Cell(0, 0, 'Date : '.$date, 0, 1, 'E'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(10, 49);
                $pdf->SetFont('helvetica', 'B', 15);
                $pdf->Cell(0, 0, 'Description of Article', 0, 1, 'S');
                $pdf->SetXY(10, 52);
                $pdf->SetFont('helvetica', 'R', 10);
                $pdf->MultiCell(105, 0, $row['description'], 0, 'L');
                $pdf->SetXY(10, 72);
                $pdf->Cell(0, 0, 'Stone Weight : '.$row['gross_weight'], 0, 0, 'S');
                $pdf->SetXY(10, 80);
                $pdf->Cell(0, 0, 'Shape : '.$row['shape_of_daimond'], 0, 0, 'S');
                $pdf->SetXY(10, 88);
                $pdf->Cell(0, 0, 'Measurement : '.$row['measurement'], 0, 0, 'S');
                $pdf->SetXY(10, 96);
                $pdf->Cell(0, 0, 'Color/Transparancy : '.$row['color'], 0, 0, 'S');
                $pdf->SetXY(10, 104);
                $pdf->Cell(0, 0, 'Optic Character : '.$row['optics_Character'], 0, 0, 'S');
                $pdf->SetXY(10, 112);
                $pdf->Cell(0, 0, 'Reflactive Index : '.$row['Refractive_Index'], 0, 0, 'S');
                $pdf->SetXY(10, 120);
                $pdf->cell(0, 0, 'Specific Gravity : '.$row['Specific_Gravity'], 0,0, 'S');
                $pdf->SetXY(10, 128);
                $pdf->cell(0, 0, 'Conclusion : '.$row['description'], 0,0, 'S');
                
                $pdf->SetXY(10, 136);
                $pdf->MultiCell(0, 0, 'Comments : '.$row['comments'], 0, 'S');
                $pdf->Image('uploads/'.$row['behalf_Image'], 30, 175, 30, 30);
                $pdf->Image('uploads/'.$row['behalf_Image'], 245, 130, 35, 35);
                
                $pdf->Image('uploads/logo.jpg', 3, 1, 52, 18);
                $pdf->SetXY(30, 205);
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->Cell(0, 0, 'Photo Approx', 0, 0, 'S');
                $pdf->SetXY(235, 30);
                $pdf->SetFont('helvetica', 'R', 8);
                $pdf->SetTextColor(0, 0, 0);
                $pdf->Cell(0, 0, 'Report No : '.$row['certificate_Id'], 0, 0, 'S'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(235, 35);
                $pdf->Cell(0, 0, 'Date : '.$date, 0, 1, 'E'); // Replace 'record_data_field_name' with the actual field name from your database
                $pdf->SetXY(235, 40);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(0, 0, 'Description of Article', 0, 1, 'S');
                $pdf->SetXY(235, 42);
                $pdf->SetFont('helvetica', 'R', 8);
                $pdf->MultiCell(105, 0, $row['description'], 0, 'L');
                $pdf->SetXY(235, 55);
                $pdf->MultiCell(0, 0, 'Stone Weight : '.$row['gross_weight'], 0, 'S');
                $pdf->SetXY(235, 60);
                $pdf->Cell(0, 0, 'Shape : '.$row['shape_of_daimond'], 0, 0, 'S');
                $pdf->SetXY(235, 65);
                $pdf->Cell(0, 0, 'Measurement : '.$row['measurement'], 0, 0, 'S');
                $pdf->SetXY(235, 70);
                $pdf->Cell(0, 0, 'Color/Transparancy : '.$row['color'], 0, 0, 'S');
                $pdf->SetXY(235, 75);
                $pdf->Cell(0, 0, 'Optic Character : '.$row['optics_Character'], 0, 0, 'S');
                $pdf->SetXY(235, 80);
                $pdf->Cell(0, 0, 'Reflactive Index : '.$row['Refractive_Index'], 0, 0, 'S');
                $pdf->SetXY(235, 85);
                $pdf->cell(0, 0, 'Specific Gravity : '.$row['Specific_Gravity'], 0,0, 'S');
                $pdf->SetXY(235, 90);
                $pdf->Cell(0, 0, 'Conclusion : '.$row['description'], 0, 0, 'S');
                $pdf->SetXY(235, 95);
                $pdf->MultiCell(0, 0, 'Comments : '.$row['comments'], 0, 'S');
                
                $pdf->Image('uploads/logo.jpg', 3, 1, 52, 18);
                $pdf->SetXY(30, 205);
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->Cell(0, 0, 'Photo Approx', 0, 0, 'S');
                $pdf->SetFont('helvetica', 'R', 10);
                $pdf->Cell(0, 0, 'Shapes Of Daimond', 0, 0, 'S');
                $pdf->Image('uploads/gemstone_1.jpg', 120, 30, 90, 143);
                
                // Set line color (R, G, B)
                $pdf->SetDrawColor(0, 0, 0); // Black color (0, 0, 0)
    
                // Set line width
                $pdf->SetLineWidth(0.5); // Line width in millimeters
    
                // Draw a rectangle at (x, y) with width and height
                 // Draw a rectangle at (x, y) with width and height
                $x = 170; // X-coordinate
                $y = 185; // Y-coordinate
                $width = 40; // Width
                $height = 0; // Height
                $pdf->Rect($x, $y, $width, $height);
    
                $pdf->SetXY(170, 177);
                $pdf->SetFont('timesI', 'R', 20);
                $pdf->Cell(40, 0, $row['verify_signature'], 0, 0, 'S');
                $pdf->SetXY(180, 187);
                $pdf->SetFont('helvetica', 'B', 10);
                $pdf->Cell(40, 0, 'Gemologist', 0, 0, 'S');
                $pdf->Image('uploads/qrcode.jpg', 80, 185, 20, 20);
                $pdf->Image('uploads/qrcode.jpg',255, 185, 15, 15);
                $pdf->SetDrawColor(0, 0, 0);
                $pdf->SetLineWidth(0.5);
                $pdf->Rect(132.5, 195, 80, 0);
                $pdf->SetXY(115, 197);
                $pdf->SetFont('helvetica', 'R', 6);
                $pdf->MultiCell(110, 0, 'Security features included in this document are QR Code, Hologram, Watermarked paper and additional features not listed, that, as a composite, exceed industry security standards.', 0, 'C');
                // Output the PDF
                $pdf->Output('record.pdf', 'I'); // 'I' for inline display
    
                // Exit to prevent further script execution
                exit();
            } else {
                // Handle the case where 'record_id' key is not found in the $row array
                echo "Record ID not found in database.";
            }
        }

        // Output the PDF as a downloadable file
        $pdf->Output('certificate.pdf', 'D'); // 'D' indicates download
    } else {
        echo "No report found for the specified report number.";
    }

    $conn->close();
} else {
    echo "Report number not provided.";
}
?>
