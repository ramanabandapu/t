// // When the "Edit" button is clicked
// $(".btn-edit").on("click", function () {
//   var jewelryId = $(this).data("jewelry-id"); // Get the unique identifier for the jewelry item

//   // Use AJAX to fetch data for the specified jewelry item
//   $.ajax({
//     url: "get_jewelry_data.php", // Replace with the actual URL to fetch jewelry data
//     method: "POST",
//     data: { jewelry_id: jewelryId },
//     dataType: "json", // Assuming JSON response
//     success: function (data) {
//       // Populate the modal fields with the fetched data
//       $("#certificate_Id").val(data.id);
//       $("#gross_weight").val(data.gross_weight);
//       $("#shape_of_daimond").val(data.shape_of_daimond);
//       $("#clarity").val(data.clarity);
//       $("#finish").val(data.finish);
//       $("#comments").val(data.comments);
//       $("#daimond_weight").val(data.daimond_weight);
//       $("#color").val(data.color);
//       $("#design_no").val(data.design_no);
//       $("#description").val(data.description);
//       $("#verify_signature").val(data.verify_signature);
//       // Populate other fields here...
//     },
//   });

//   // Show the modal
//   $("#edit-modal").modal("show");
// });
// $(document).ready(function () {
//   $("#btn-edit").on("click", function () {
//     console.log("success");
//   });
// });
function myFunction(button) {
  var jewelryId = $(button).data("jewelry-id");

  // Check if the jewelryId is correctly retrieved
  console.log("Jewelry ID:", jewelryId);
  //   Use AJAX to fetch data for the specified jewelry item
  $.ajax({
    url: "get_jewelry_data.php", // Replace with the actual URL to fetch jewelry data
    method: "POST",
    data: { jewelry_id: jewelryId },
    dataType: "json", // Assuming JSON response
    success: function (data) {
      // Populate the modal fields with the fetched data
      $("#certificate_Id").val(data.id);
      $("#gross_weight").val(data.gross_weight);
      $("#shape_of_daimond").val(data.shape_of_daimond);
      $("#clarity").val(data.clarity);
      $("#finish").val(data.finish);
      $("#comments").val(data.comments);
      $("#daimond_weight").val(data.daimond_weight);
      $("#color").val(data.color);
      $("#design_no").val(data.design_no);
      $("#description").val(data.description);
      $("#verify_signature").val(data.verify_signature);
      $("#SupplierName").val(data.SupplierName);
      // Populate other fields here...
    },
  });

  // Show the modal
  $("#edit-modal").modal("show");
}
