<?php include('adminHeader.php'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add Supplier</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Advanced Form</li>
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
            <h3 class="card-title">Add Supplier</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
          <form id="suppliersubmitForm" method="post">
            <!-- /.card-header -->
            <div class="card-body">
                <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                    <label>Supplier Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter Supplier Name">
                    </div>
                </div>
                <!-- /.col -->
                <div class="col-md-12">
                    <div class="form-group">
                    <label>address</label>
                    <input type="text" name="address" class="form-control" placeholder="Enter Address">
                    </div>
                    <!-- /.form-group -->
                    <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contactNumber" class="form-control" placeholder="Enter Contact Number">
                    </div>
                    <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control" placeholder="Enter Email">
                    </div>
                    <!-- /.form-group -->
                </div>
                
                <!-- /.col -->
                </div>
                <h5>Image Assets</h5>
                <div class="row">
                <div class="col-12 col-sm-6">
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