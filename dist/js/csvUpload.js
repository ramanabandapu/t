function reloadPage() {
  location.reload();
}
$(document).ready(function () {
  // Handle the file upload with AJAX
  $("#uploadButton").click(function () {
    var formData = new FormData($("#csvUploadForm")[0]);

    $.ajax({
      url: "process_csv_upload.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response === "success") {
          Swal.fire(
            "Good job!",
            "Certificate Added Successfully!",
            "success"
          ).then(function () {
            $("#csvUploadForm")[0].reset();
            reloadPage();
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
  // Handle the image upload with AJAX
  $("#uploadimgButton").click(function () {
    var formData = new FormData($("#imageUploadForm")[0]);

    $.ajax({
      url: "process_image_upload.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response === "success") {
          Swal.fire(
            "Good job!",
            "Images Uploaded Successfully!",
            "success"
          ).then(function () {
            $("#imageUploadForm")[0].reset();
            reloadPage();
          });
        } else if (response === "invalid") {
          Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Invalid image format. Only JPEG images are allowed.",
          });
        } else {
          Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Image upload failed.",
          });
        }
      },
    });
  });
  $("#diamonduploadButton").click(function () {
    var formData = new FormData($("#diamondcsvUploadForm")[0]);

    $.ajax({
      url: "process_csv_diamond_upload.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response === "success") {
          Swal.fire(
            "Good job!",
            "Certificate Added Successfully!",
            "success"
          ).then(function () {
            $("#diamondcsvUploadForm")[0].reset();
            reloadPage();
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
  $("#gemstoneuploadButton").click(function () {
    var formData = new FormData($("#gemstonecsvUploadForm")[0]);

    $.ajax({
      url: "process_csv_gemstone_upload.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response === "success") {
          Swal.fire(
            "Good job!",
            "Certificate Added Successfully!",
            "success"
          ).then(function () {
            $("#gemstonecsvUploadForm")[0].reset();
            reloadPage();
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
});
