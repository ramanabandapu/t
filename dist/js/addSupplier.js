$(document).ready(function () {
  $("#suppliersubmitForm").submit(function (e) {
    e.preventDefault();
    var name = $('input[name="name"]').val();
    var address = $('input[name="address"]').val();
    var contactNumber = $('input[name="contactNumber"]').val();
    var email = $('input[name="email"]').val();
    $.ajax({
      type: "POST",
      url: "supplier_submit_form.php",
      data: {
        name: name,
        address: address,
        contactNumber: contactNumber,
        email: email,
      },
      success: function (response) {
        if (response === "success") {
          Swal.fire("Good job!", "Project Added Successfully!", "success").then(
            function () {
              $("#supplierForm")[0].reset();
            }
          );
        } else if (response === "existed") {
          Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Project Already Added Add New or Update Project!",
          });
        } else {
          Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Something went wrong!",
          });
        }
      },
    });
  });
});

function mySupplierFunction(button) {
  var SupplierId = $(button).data("supplier-id");

  // Check if the jewelryId is correctly retrieved
  console.log("Supplier ID:", SupplierId);
  //   Use AJAX to fetch data for the specified jewelry item
  $.ajax({
    url: "get_supplier_data.php", // Replace with the actual URL to fetch jewelry data
    method: "POST",
    data: { SupplierId: SupplierId },
    dataType: "json", // Assuming JSON response
    success: function (data) {
      // Populate the modal fields with the fetched data
      $("#supplierId").val(data.id);
      $("#supplierName").val(data.supplierName);
      $("#supplierAddress").val(data.supplierAddress);
      $("#supplierEmail").val(data.supplierEmail);
      $("#supplierContact").val(data.supplierContact);

      // Populate other fields here...
    },
  });

  // Show the modal
  $("#edit-modal").modal("show");
}

function deleteSupplyer(supplierId) {
  if (confirm("Are you sure you want to delete this certificate?")) {
    $.ajax({
      url: "delete_supplier.php",
      type: "POST",
      data: { supplierId: supplierId },
      success: function (response) {
        if (response === "success") {
          Swal.fire(
            "Good job!",
            "Project Deleted Successfully!",
            "success"
          ).then(location.reload());
        } else {
          Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Something went wrong!",
          });
        }
      },
      //   success: function (response) {
      //     var data = JSON.parse(response);
      //     if (data.success) {
      //       alert(data.message);
      //       location.reload(); // Reload the page to reflect the changes
      //     } else {
      //       alert("Error: " + data.message);
      //     }
      //   },
      error: function (xhr, status, error) {
        alert("An error occurred: " + error);
      },
    });
  }
}
$("#updatesupplierform").submit(function (e) {
  e.preventDefault();
  var formData = new FormData(this);
  $.ajax({
    type: "POST",
    url: "supplier_update_form.php",
    data: formData,
    processData: false, // Don't process the data (files are included)
    contentType: false, // Don't set content type (let the browser handle it)
    success: function (response) {
      if (response === "success") {
        Swal.fire(
          "Good job!",
          "Suppluer Updated Successfully!",
          "success"
        ).then(function () {
          window.location.reload();
        });
      } else if (response === "existed") {
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Project Already Added Add New or Update Project!",
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Something went wrong!",
        });
      }
    },
  });
});
