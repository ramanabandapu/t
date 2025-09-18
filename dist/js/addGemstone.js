$(document).ready(function () {
  $("#gemstonesubmitForm").submit(function (e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      type: "POST",
      url: "gemstone_submit_form.php",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response === "success") {
          Swal.fire("Good job!", "Project Added Successfully!", "success").then(
            function () {
              $("#gemstonesubmitForm")[0].reset();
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
  $("#updategemstoneform").submit(function (e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      type: "POST",
      url: "gemstone_update_form.php",
      data: formData,
      processData: false,
      contentType: false,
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
function myGemstoneFunction(button) {
  var GemstoneId = $(button).data("gemstone-id");

  // Check if the jewelryId is correctly retrieved
  console.log("Gemstone ID:", GemstoneId);
  //   Use AJAX to fetch data for the specified jewelry item
  $.ajax({
    url: "get_gemstone_data.php", // Replace with the actual URL to fetch jewelry data
    method: "POST",
    data: { GemstoneId: GemstoneId },
    dataType: "json", // Assuming JSON response
    success: function (data) {
      // Populate the modal fields with the fetched data
      $("#SupplierName").val(data.SupplierName);
      $("#certificate_Id").val(data.id);
      $("#measurement").val(data.measurement);
      $("#shape_of_daimond").val(data.shape_of_daimond);
      $("#optics_Character").val(data.optics_Character);
      $("#Specific_Gravity").val(data.Specific_Gravity);
      $("#gross_weight").val(data.gross_weight);
      $("#color").val(data.color);
      $("#Refractive_Index").val(data.refractive_index);
      $("#magnification").val(data.magnification);
      $("#conclusion").val(data.conclusion);
      $("#comments").val(data.comments);
      $("#verify_signature").val(data.verify_signature);
      // Populate other fields here...
    },
  });

  // Show the modal
  $("#edit-modal").modal("show");
}
