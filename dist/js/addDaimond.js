$(document).ready(function () {
  $("#daimondsubmitForm").submit(function (e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      type: "POST",
      url: "daimond_submit_form.php",
      data: formData,
      processData: false, // Don't process the data (files are included)
      contentType: false, // Don't set content type (let the browser handle it)
      success: function (response) {
        if (response === "success") {
          Swal.fire("Good job!", "Project Added Successfully!", "success").then(
            function () {
              $("#daimondsubmitForm")[0].reset();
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
  $("#updatediamondform").submit(function (e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      type: "POST",
      url: "daimond_update_form.php",
      data: formData,
      processData: false, // Don't process the data (files are included)
      contentType: false, // Don't set content type (let the browser handle it)
      success: function (response) {
        if (response === "success") {
          Swal.fire("Good job!", "Project Added Successfully!", "success").then(
            function () {
              window.location.reload();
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
function myDiamondFunction(button) {
  var DiamondId = $(button).data("diamond-id");

  // Check if the jewelryId is correctly retrieved
  console.log("Diamond ID:", DiamondId);
  //   Use AJAX to fetch data for the specified jewelry item
  $.ajax({
    url: "get_diamond_data.php", // Replace with the actual URL to fetch jewelry data
    method: "POST",
    data: { DiamondId: DiamondId },
    dataType: "json", // Assuming JSON response
    success: function (data) {
      // Populate the modal fields with the fetched data
      $("#certificate_Id").val(data.id);
      $("#measurement").val(data.measurement);
      $("#shape").val(data.shape_of_daimond);
      $("#crown_angle").val(data.crown_angle);
      $("#table").val(data.table_name);
      $("#cut").val(data.cut);
      $("#polish").val(data.polish);
      $("#weight").val(data.daimond_weight);
      $("#total_depth").val(data.total_depth);
      $("#pavillion_depth").val(data.pavillion_depth);
      $("#gridle_thickness").val(data.gridle_thickness);
      $("#symmetry").val(data.symmetry);
      $("#flourescence").val(data.flourescence);
      $("#color").val(data.color);
      $("#clarity").val(data.clarity);
      $("#finish").val(data.finish);
      $("#comments").val(data.comments);
      $("#verify_signature").val(data.verify_signature);
      $("#SupplierName").val(data.SupplierName);
      // Populate other fields here...
    },
  });

  // Show the modal
  $("#edit-modal").modal("show");
}
