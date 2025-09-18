<?php include('adminHeader.php'); include('connection.php') ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Manage Suppliers</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
            <li class="breadcrumb-item active">Suppliers</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Suppliers Management</h3>
            </div>
            <!-- /.card-header -->
            <?php
              // Execute a SELECT query
              $query = "SELECT * FROM supplier"; // Replace with your table name
              $result = mysqli_query($conn, $query);

              // Check if the query was successful
              if ($result) {
            ?>
            <div class="card-body">
              <table id="example2" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>S.No</th>
                    <th>Name/Code</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Contacts</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $i = 1;
                    // Use a foreach loop to iterate through the result set
                    while ($row = mysqli_fetch_assoc($result)) {
                  ?>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['contact_Number']; ?></td>
                    <td class="d-flex align-items-center gap-3">
                        <button type="button" 
                        id="btn-edit"
                        onClick="mySupplierFunction(this)"
                        class="btn btn-primary"
                        data-supplier-id="<?= $row['Supplier_Id']; ?>"
                        >
                        <i class="fas fa-edit"></i>
                        </button>
                      <button type="button" class="btn btn-danger" onclick="deleteSupplyer(<?php echo $row['Supplier_Id']; ?>)"><i class="fas fa-trash"></i></button></td>
                    </td>
                  </tr>
                  <?php $i++; } ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th>S.No</th>
                    <th>Name/Code</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Contacts</th>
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

<!-- Modal -->
<div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="editSupplierModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editSupplierModalLabel">Edit Supplier</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form id="updatesupplierform" method="post" enctype="multipart/form-data">
          <input type="hidden" name="supplierId" id="supplierId">
          <div class="form-group">
            <label for="supplierName">Name</label>
            <input type="text" name="name" class="form-control" id="supplierName" required>
          </div>
          <div class="form-group">
            <label for="supplierAddress">Address</label>
            <input type="text" name="address" class="form-control" id="supplierAddress" required>
          </div>
          <div class="form-group">
            <label for="supplierEmail">Email</label>
            <input type="email" name="email" class="form-control" id="supplierEmail" required>
          </div>
          <div class="form-group">
            <label for="supplierContact">Contact Number</label>
            <input type="text" name="contact_Number" class="form-control" id="supplierContact" required>
          </div>
          <button type="submit" class="btn btn-primary">Update Supplier</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include('adminFooter.php'); ?>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Handle edit button click
    document.querySelectorAll('.edit-btn').forEach(function(button) {
      button.addEventListener('click', function() {
        var id = this.getAttribute('data-id');
        var name = this.getAttribute('data-name');
        var address = this.getAttribute('data-address');
        var email = this.getAttribute('data-email');
        var contact = this.getAttribute('data-contact');
        
        // Populate the modal form with the supplier's data
        document.getElementById('supplierId').value = id;
        document.getElementById('supplierName').value = name;
        document.getElementById('supplierAddress').value = address;
        document.getElementById('supplierEmail').value = email;
        document.getElementById('supplierContact').value = contact;
        
        // Show the modal
        $('#editSupplierModal').modal('show');
      });
    });
  });
</script>
