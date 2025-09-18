<?php include('adminHeader.php'); include('connection.php') ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add New Jewellery Certificate</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
              <li class="breadcrumb-item active">Jewellery Certificate</li>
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
            <h3 class="card-title">Add New Jewellery Certificate</h3>
          </div>
          
          <form id="jewelleryform" method="post" enctype="multipart/form-data">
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

                              // Output each  element with the supplier name as the label and the supplier ID as the value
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
                    <label>Gross Weight</label>
                    <input type="text" name="gross_weight" class="form-control" placeholder="Enter Gross Weight">
                    </div>
                    <!-- /.form-group -->
                    <div class="form-group">
                    <label>Shape Of Diamond</label>
                    <input type="text" name="shape_of_daimond" class="form-control" placeholder="Enter Shape Of Daimond">
                    </div>
                    <!-- /.form-group -->
                    <!-- /.form-group -->
                    <div class="form-group">
                    <label>Clarity</label>
                    <input type="text" name="clarity" class="form-control" placeholder="Enter Clarity">
                    </div>
                    <div class="form-group">
                    <label>Finish</label>
                    <input type="text" name="finish" class="form-control" placeholder="Enter Finish">
                    </div>
                    <div class="form-group">
                    <label>Comments</label>
                    <input type="text" name="comments" class="form-control" placeholder="Enter Comments">
                    </div>
                    <!-- /.form-group -->
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                    <div class="form-group">
                        <label>Diamond Weight</label>
                        <input type="text" name="daimond_weight" class="form-control" placeholder="Enter Gross Weight">
                    </div>
                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color" class="form-control" placeholder="Enter Color">
                    </div>
                    <div class="form-group">
                        <label>Design No</label>
                        <input type="text" name="design_no" class="form-control" placeholder="Enter Design Number">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description" class="form-control" placeholder="Enter Description">
                    </div>
                    <div class="form-group">
                        <label>Verify Signature</label>
                        <input type="text" name="verify_signature" class="form-control" placeholder="Enter Signature to Verify">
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
                    <input type="file" name="behalf_photo" class="form-control">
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
            <!-- /.card-body -->
            <div class="card-footer">
                <input type="submit" id="submitForm" class="btn btn-primary" value="Submit">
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