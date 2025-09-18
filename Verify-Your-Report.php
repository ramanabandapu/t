<?php include('header.php') ?>
<!-- Start Breadcrumb 
    ============================================= -->
<div
  class="breadcrumb-area text-center shadow text-light"
  style="background-color: #0e2258; top: 100px !important"
>
  <div class="container">
    <div class="row">
      <div class="col-lg-8 offset-lg-2">
        <h1>Verify Your Report</h1>
        <ul class="breadcrumb">
          <li>
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
          </li>
          <li class="active">Verify Your Report</li>
        </ul>
      </div>
    </div>
  </div>
</div>
<!-- End Breadcrumb -->

<!-- Start Verify Your Report
    ============================================= -->
<div class="about-area overflow-hidden default-padding">
  <div class="container">
    <div class="about-items">
      <div class="row align-center">
        <!-- Thumb -->
        <div class="col-lg-6">
          <img src="assets\images\Untitled design (3).jpg" alt="Thumb" />
        </div>
        <!-- End Thumb -->

        <div class="col-lg-6">
          <div class="content">
            <h2>Verify Your Report</h2>
            <p>
              Spectrum Report Checks offer an extra layer of confidence,
              allowing you to swiftly verify that the details on your report
              align seamlessly with the information archived in the Spectrum
              report database.
            </p>
            <ul>
              <li>
                <h5>Suggestions</h5>
                <p>
                  Ensure that the certificate number that you have typed in is
                  correct.
                </p>
              </li>
              <li>
                <h5></h5>
                <p>
                  Ensure that the certificate number that you have typed
                  contains the entire alphanumeric code mentioned against
                  "Certificate No" or "Summary no.".
                </p>
              </li>
              <li>
                <h5></h5>
                <p>
                  In case the error persists please email at
                  support@spectrumgemlabs.com
                </p>
              </li>
            </ul>

            <form
              action="download_pdf.php"
              method="POST"
              class="row g-3 py-5"
              target="_blank"
            >
              <div class="col-auto">
                <label for="inputReportNumber" class="form-label"
                  >Enter Report Number</label
                >
              </div>
              <div class="col-auto">
                <input
                  type="text"
                  class="form-control"
                  id="inputReportNumber"
                  name="reportNumber"
                  placeholder="Enter Report Number"
                />
              </div>
              <div class="col-auto">
                <button type="submit" class="btn btn-primary mb-3">
                  Search Report
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End MOBILE SERVICES -->

<?php include('footer.php') ?>
