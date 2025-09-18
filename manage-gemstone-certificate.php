<?php include('adminHeader.php'); include('connection.php') ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Manage Gemstone Certificates</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">Gemstone</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
      <div class="row">
          <div class="col-6 offset-md-6">
            <form id="gemstonecsvUploadForm" enctype="multipart/form-data">
                <div class="row mb-6">
                    <label for="csvFile" class="col-sm-3 col-form-label">CSV FILE:</label>
                    <div class="col-sm-5">
                        <input type="file" class="form-control-file" id="csvFile" name="csvFile" accept=".csv">
                    </div>
                    <div class="col-sm-4">
                      <button type="button" class="btn btn-primary" id="gemstoneuploadButton">Upload CSV</button>
                    </div>
                </div>
            </form>
          </div>
          <!-- <div class="col-6">
            <form id="imageUploadForm" enctype="multipart/form-data">
                <div class="row mb-6">
                    <label for="images" class="col-sm-3 col-form-label">Images:</label>
                    <div class="col-sm-5">
                        <input type="file" class="form-control-file" id="images" name="images[]" multiple accept="image/jpeg">
                    </div>
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-primary" id="uploadimgButton">Upload Images</button>
                    </div>
                </div>
            </form>
          </div> -->
        </div>
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Gemstone Certificates</h3>
              </div>
              <!-- /.card-header -->
              <?php
                // Assuming you have a database connection established in $conn

                // Execute a SELECT query
                $query = "SELECT * FROM certificate where CertificateType = 'Gemstone' ORDER BY certificate_Id DESC limit 10"; // Replace with your table name
                $result = mysqli_query($conn, $query);

                // Check if the query was successful
                if ($result) {
                    ?>
                    <div class="card-body">
                        <table id="example2" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Certificate No</th>
                                    <th>Supplier Name</th>
                                    <th>Measurement</th>
                                    <th>Weight</th>
                                    <th>Shape</th>
                                    <th>Created On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                // Use a foreach loop to iterate through the result set
                                while ($row = mysqli_fetch_assoc($result)) {
                                  $s_id = $row['supplier_Id'];
                                  $query = "SELECT * FROM supplier where Supplier_Id = $s_id"; // Replace with your table name
                                  $sresult = mysqli_query($conn, $query);
                                  $srow = mysqli_fetch_assoc($sresult);
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $row['certificate_Id']; ?></td>
                                        <td><?php echo $row['SupplierName']; ?></td>
                                        <td><?php echo $row['measurement']; ?></td>
                                        <td><?php echo $row['gross_weight']; ?></td>
                                        <td><?php echo $row['shape_of_daimond']; ?></td>
                                        <td><?php echo $row['createdOn']; ?></td>
                                        <td class="d-flex align-items-center gap-3">
                                        <button type="button" id="btn-edit" onClick="myGemstoneFunction(this)"  data-gemstone-id="<?php echo $row['certificate_Id']; ?>"><i class="fas fa-edit"></i></button>  
                                        <form method="POST" action="gemstone_generate_pdf.php" target="_blank">
                                            <input type="text" name="record_id" value=<?php echo $row['certificate_Id']; ?>
                                            id="record_id" hidden>
                                            <button type="submit">
                                              <i class="fas fa-file-pdf"></i>
                                            </button>
                                          </form>
                                        <form method="POST" action="view_gemstone_generate_pdf.php" target="_blank">
                                            <input type="text" name="record_id" value=<?php echo $row['certificate_Id']; ?>
                                            id="record_id" hidden>
                                            <button type="submit">
                                              <i class="fas fa-eye"></i>
                                            </button>
                                          </form>
                                          <button type="button"onclick="deleteCertificate(<?php echo $row['certificate_Id']; ?>)"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                <?php $i++; }  ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                <th>S.No</th>
                                    <th>Certificate No</th>
                                    <th>Supplier Name</th>
                                    <th>Measurement</th>
                                    <th>Weight</th>
                                    <th>Shape</th>
                                    <th>Created On</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php
                } else {
                    echo "Error executing the query: " . mysqli_error($conn);
                }
                ?>


              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <div class="modal fade" id="edit-modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Gemstone Certificate Edit</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form id="updategemstoneform" method="post" enctype="multipart/form-data">
      <div class="card-body">
          <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label>Supplier Name</label>
              <input type="text" name="SupplierName" id="SupplierName" class="form-control" placeholder="Enter Supplier Name">
              <input type="text" name="certificate_Id" id="certificate_Id" class="form-control" hidden>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-md-6">
              <div class="form-group">
              <label>Measurement</label>
              <input type="text" name="measurement" id="measurement" class="form-control" placeholder="Enter Gross Weight">
              </div>
              <!-- /.form-group -->
              <div class="form-group">
              <label>Shape</label>
              <input type="text" name="shape" id="shape_of_daimond" class="form-control" placeholder="Enter Shape Of Diamond">
              </div>
              <!-- /.form-group -->
              <!-- /.form-group -->
              <div class="form-group">
              <label>optics Character</label>
              <input type="text" name="optics_Character" id="optics_Character" class="form-control" placeholder="Enter Optics Characters">
              </div>
              <div class="form-group">
              <label>Specific Gravity</label>
              <input type="text" name="specific_Gravity" id="Specific_Gravity" class="form-control" placeholder="Enter Specific Gravity">
              </div>
              
              <!-- /.form-group -->
          </div>
          <div class="col-md-6">
              <div class="form-group">
                  <label>Weight</label>
                  <input type="text" name="weight" id="gross_weight" class="form-control" placeholder="Enter Weight">
              </div>
              <div class="form-group">
                  <label>Color</label>
                  <input type="text" name="color" id="color" class="form-control" placeholder="Enter Total Depth">
              </div>
              <div class="form-group">
                  <label>Refractive Index</label>
                  <input type="text" name="refractive_index" id="Refractive_Index" class="form-control" placeholder="Enter Pavillion Depth">
              </div>
              <div class="form-group">
                <label>Magnification</label>
                <input type="text" name="magnification" id="magnification" class="form-control" placeholder="Enter Magnification">
              </div>
          </div>
          
          <!-- /.col -->
          </div>
          <!-- /.row -->
          <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                    <label>Conclusion</label>
                    <input type="text" name="conclusion" id="conclusion" class="form-control" placeholder="Enter Conclusion">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                    <label>Verify Signature</label>
                    <input type="text" name="verify_signature" id="verify_signature" class="form-control" placeholder="Enter Signature">
                </div>
              </div>
          </div>
          <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                    <label>Comments</label>
                    <input type="text" name="comments" id="comments" class="form-control" placeholder="Enter comments">
                </div>
              </div>
          </div>
          <h5>Image Assets</h5>
          <div class="row">
          <div class="col-12 col-sm-12">
              <div class="form-group">
              <label>Behalf Photo</label>
              <input type="file" name="behalf_photo" class="form-control">
              </div>
              <!-- /.form-group -->
          </div>
          </div>
          <!-- /.row -->
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<?php include('adminFooter.php'); ?>