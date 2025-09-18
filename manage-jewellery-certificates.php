<?php include('adminHeader.php'); include('connection.php') ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>All Jewellery Certificates</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <a href="dashboard.php">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Jewellery Certificates</li>
          </ol>
        </div>
      </div>
    </div>
    <!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
    <div class="row">
      <div class="col-6 offset-md-6">
        <form id="csvUploadForm" enctype="multipart/form-data">
            <div class="row mb-6">
                <label for="csvFile" class="col-sm-3 col-form-label">CSV FILE:</label>
                <div class="col-sm-5">
                    <input type="file" class="form-control-file" id="csvFile" name="csvFile" accept=".csv">
                </div>
                <div class="col-sm-4">
                  <button type="button" class="btn btn-primary" id="uploadButton">Upload CSV</button>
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
              <h3 class="card-title">All Jewellery Certificates</h3>
              <div class="card-tools">
                
                
              </div>
            </div>
            <!-- /.card-header -->
            <?php
              // Assuming you have a database connection established in $conn

              // Execute a SELECT query
              $query = "SELECT * FROM certificate where CertificateType = 'Jewellery' ORDER BY certificate_Id DESC limit 10"; // Replace with your table name
              $result = mysqli_query($conn, $query);

              // Check if the query was successful and there are rows in the result set
              if ($result && mysqli_num_rows($result) >
            0) { ?>
            <div class="card-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>S.No</th>
                    <th>Certificate No</th>
                    <th>Supplier Name</th>
                    <th>Shape of Diamond</th>
                    <th>Diamond Weight</th>
                    <th>Design No</th>
                    <th>Created On</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $i = 1;
                    // Use a while loop to iterate through the result set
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
                    <td><?php echo $row['shape_of_daimond']; ?></td>
                    <td><?php echo $row['daimond_weight']; ?></td>
                    <td><?php echo $row['design_no']; ?></td>
                    <td><?php echo $row['createdOn']; ?></td>
                    <td class="d-flex align-items-center gap-3">
                    <button type="button" id="btn-edit" onClick="myFunction(this)"  data-jewelry-id="<?php echo $row['certificate_Id']; ?>"> <i class="fas fa-edit"></i></button>

                      <form method="POST" action="jewellery_generate_pdf.php" target="_blank">
                        <input type="text" name="record_id" value=<?php echo $row['certificate_Id']; ?>
                        id="record_id" hidden>
                        <button type="submit">
                          <i class="fas fa-file-pdf"></i>
                        </button>
                      </form>
                      <form method="POST" action="view_jewellery_generate_pdf.php" target="_blank">
                        <input type="text" name="record_id" value=<?php echo $row['certificate_Id']; ?>
                        id="record_id" hidden>
                        <button type="submit">
                          <i class="fas fa-eye"></i>
                        </button>
                      </form>
                      <button type="button"  onclick="deleteCertificate(<?php echo $row['certificate_Id']; ?>)"><i class="fas fa-trash"></i></button>

                    </td>
                  </tr>
                  <?php
                        $i++; // Increment $i for each row
                    }
                    ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th>S.No</th>
                    <th>Certificate No</th>
                    <th>Supplier Name</th>
                    <th>Shape of Diamond</th>
                    <th>Diamond Weight</th>
                    <th>Design No</th>
                    <th>Created On</th>
                    <th>Action</th>
                  </tr>
                </tfoot>
              </table>
            </div>
            <?php
              } else {
                  echo "No results found.";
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
        <h4 class="modal-title">Jewellery Certificate Edit</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form id="updatejewelleryform" method="post" enctype="multipart/form-data">
            <!-- /.card-header -->
            <div class="card-body">
                <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Supplier Name</label>
                    <input type="text" name="supplierName" id="SupplierName" class="form-control" placeholder="Enter Supplier Name">
                  </div>
                </div>
                <!-- /.col -->
                <div class="col-md-6">
                    <div class="form-group">
                    <label>Gross Weight</label>
                    <input type="text" name="certificate_Id" id="certificate_Id" class="form-control"hidden>
                    <input type="text" name="gross_weight" id="gross_weight" class="form-control" placeholder="Enter Gross Weight">
                    </div>
                    <!-- /.form-group -->
                    <div class="form-group">
                    <label>Shape Of Diamond</label>
                    <input type="text" name="shape_of_daimond" id="shape_of_daimond" class="form-control" placeholder="Enter Shape Of Daimond">
                    </div>
                    <!-- /.form-group -->
                    <!-- /.form-group -->
                    <div class="form-group">
                    <label>Clarity</label>
                    <input type="text" name="clarity" id="clarity" class="form-control" placeholder="Enter Clarity">
                    </div>
                    <div class="form-group">
                    <label>Finish</label>
                    <input type="text" name="finish" id="finish" class="form-control" placeholder="Enter Finish">
                    </div>
                    <div class="form-group">
                    <label>Comments</label>
                    <input type="text" name="comments" id="comments" class="form-control" placeholder="Enter Comments">
                    </div>
                    <!-- /.form-group -->
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                    <div class="form-group">
                        <label>Diamond Weight</label>
                        <input type="text" name="daimond_weight" id="daimond_weight" class="form-control" placeholder="Enter Gross Weight">
                    </div>
                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color" id="color" class="form-control" placeholder="Enter Color">
                    </div>
                    <div class="form-group">
                        <label>Design No</label>
                        <input type="text" name="design_no" id="design_no" class="form-control" placeholder="Enter Design Number">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description">
                    </div>
                    <div class="form-group">
                        <label>Verify Signature</label>
                        <input type="text" name="verify_signature" id="verify_signature" class="form-control" placeholder="Enter Signature to Verify">
                    </div>
                    </div>
                </div>
                <!-- /.col -->
                </div>
                <!-- /.row -->
                <div class="row">
                <div class="col-12 col-sm-12">
                    <div class="form-group">
                    <label>Behalf Photo</label>
                    <input type="file" name="behalf_photo"  class="form-control">
                    </div>
                    <!-- /.form-group -->
                </div>
                <!-- <div class="col-12 col-sm-6">
                    <div class="form-group">
                    <label>Behalf Logo</label>
                    <input type="file" name="behalf_logo" class="form-control">
                    </div>
                </div> -->
                </div>
                <!-- /.row -->
            </div>
          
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
