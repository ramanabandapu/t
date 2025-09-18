$(document).ready(function () {
  $("#jewelleryform").submit(function (e) {
    e.preventDefault();
    var supplierName = $('select[name="supplierName"]').val();
    var gross_weight = $('input[name="gross_weight"]').val();
    var shape_of_diamond = $('input[name="shape_of_daimond"]').val();
    var clarity = $('input[name="clarity"]').val();
    var finish = $('input[name="finish"]').val();
    var comments = $('input[name="comments"]').val();
    var daimond_weight = $('input[name="daimond_weight"]').val();
    var color = $('input[name="color"]').val();
    var design_no = $('input[name="design_no"]').val();
    var description = $('input[name="description"]').val();
    var verify_signature = $('input[name="verify_signature"]').val();

    // Create a FormData object
    var formData = new FormData();
    formData.append("supplierName", supplierName);
    formData.append("gross_weight", gross_weight);
    formData.append("shape_of_diamond", shape_of_diamond);
    formData.append("clarity", clarity);
    formData.append("finish", finish);
    formData.append("comments", comments);
    formData.append("daimond_weight", daimond_weight);
    formData.append("color", color);
    formData.append("design_no", design_no);
    formData.append("description", description);
    formData.append("verify_signature", verify_signature);

    // Retrieve the file input value
    var behalf_photo = $('input[name="behalf_photo"]')[0].files[0];
    formData.append("behalf_photo", behalf_photo);

    $.ajax({
      type: "POST",
      url: "jewellery_submit_form.php",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        // Handle the response
        if (response === "success") {
          Swal.fire("Good job!", "Project Added Successfully!", "success").then(
            function () {
              $("#jewelleryform")[0].reset();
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
      error: function (error) {
        // Handle AJAX error
        console.error(error);
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Something went wrong!",
        });
      },
    });
  });
  $("#updatejewelleryform").submit(function (e) {
    e.preventDefault();
    var formData = new FormData(this);

    $.ajax({
      type: "POST",
      url: "jewellery_update_form.php",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        // Handle the response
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
      error: function (error) {
        // Handle AJAX error
        console.error(error);
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Something went wrong!",
        });
      },
    });
  });
});
