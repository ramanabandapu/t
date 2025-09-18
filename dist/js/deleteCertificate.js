function deleteCertificate(certificateId) {
  if (confirm("Are you sure you want to delete this certificate?")) {
    $.ajax({
      url: "delete_certificate.php",
      type: "POST",
      data: { certificate_Id: certificateId },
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
