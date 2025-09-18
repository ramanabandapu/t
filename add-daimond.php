<?php include('adminHeader.php'); include('connection.php'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Diamond Certificate</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Diamond Certificate</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">Add Diamond Certificate</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
          <form id="daimondsubmitForm" method="post" enctype="multipart/form-data">
            <!-- /.card-header -->
            <div class="card-body">
                <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                    <label>Supplier Name</label>
                    <select class="form-control select2" name="supplierName" style="width: 100%;">
                    <?php
                      $query = "SELECT * FROM supplier"; // Replace with your table name
                      $result = mysqli_query($conn, $query);

                      // Check if the query was successful
                      if ($result) {
                          while ($row = mysqli_fetch_assoc($result)) {
                              $supplierId = $row['Supplier_Id']; // Corrected variable name

                              // Output each <option> element with the supplier name as the label and the supplier ID as the value
                              echo '<option value="' . $row['name'] . '">' . $row['name'] . '</option>';
                          }
                      }
                      ?>
                    </select>
                    </div>
                </div>
                <!-- /.col -->
                <div class="col-md-6">
                    <div class="form-group">
                    <label>Measurement</label>
                    <input type="text" name="measurement" class="form-control" placeholder="Enter Gross Weight">
                    </div>
                    <!-- /.form-group -->
                    <div class="form-group">
                    <label>Shape</label>
                    <input type="text" name="shape" class="form-control" placeholder="Enter Shape Of Daimond">
                    </div>
                    <!-- /.form-group -->
                    <!-- /.form-group -->
                    <div class="form-group">
                    <label>Crown Angel</label>
                    <input type="text" name="crown_angle" class="form-control" placeholder="Enter Clarity">
                    </div>
                    <div class="form-group">
                    <label>Table %</label>
                    <input type="text" name="table" class="form-control" placeholder="Enter Finish">
                    </div>
                    <div class="form-group">
                    <label>Cut</label>
                    <input type="text" name="cut" class="form-control" placeholder="Enter Comments">
                    </div>
                    <div class="form-group">
                    <label>Polish</label>
                    <input type="text" name="polish" class="form-control" placeholder="Enter Comments">
                    </div>
                    <!-- /.form-group -->
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Weight</label>
                        <input type="text" name="weight" class="form-control" placeholder="Enter Weight">
                    </div>
                    <div class="form-group">
                        <label>Total Depth %</label>
                        <input type="text" name="total_depth" class="form-control" placeholder="Enter Total Depth">
                    </div>
                    <div class="form-group">
                        <label>Pavillion Depth %</label>
                        <input type="text" name="pavillion_depth" class="form-control" placeholder="Enter Pavillion Depth">
                    </div>
                    <div class="form-group">
                        <label>Gridle Thickness</label>
                        <input type="text" name="gridle_thickness" class="form-control" placeholder="Enter Gridle Thickness">
                    </div>
                    <div class="form-group">
                        <label>Symmetry</label>
                        <input type="text" name="symmetry" class="form-control" placeholder="Enter Symmetry">
                    </div>
                    <div class="form-group">
                        <label>Flourescence</label>
                        <input type="text" name="flouresence" class="form-control" placeholder="Enter Flouresence">
                    </div>
                </div>
                
                <!-- /.col -->
                </div>
                <!-- /.row -->
                <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color" class="form-control" placeholder="Enter color">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Clarity</label>
                        <input type="text" name="clarity" class="form-control" placeholder="Enter clarity">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Finish</label>
                        <input type="text" name="finish" class="form-control" placeholder="Enter finish">
                    </div>
                </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                    <div class="form-group">
                        <label>Comments</label>
                        <input type="text" name="comments" class="form-control" placeholder="Enter Comments">
                    </div>
                    </div>
                    <div class="col-md-6">
                    <div class="form-group">
                        <label>Verify Signature</label>
                        <input type="text" name="verify_signature" class="form-control" placeholder="Enter Signature">
                    </div>
                    </div>
                </div>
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
            <!-- /.card-body -->
            <div class="card-footer">
                <input type="submit" id="daimondsubmitForm" class="btn btn-primary" value="Submit">
            </div>
          </form>
        </div>
        <!-- /.card -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
<?php include('adminFooter.php'); ?>