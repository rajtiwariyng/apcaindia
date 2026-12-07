{{--
    "Enquire Now" popup (replaces the APCA Malaysia Zoho form, 2026-12-07 — client chose "option 1").
    Opened by any element with data-bs-toggle="modal" data-bs-target="#enquireModal"
    (footer "Enquire Now", mobile "ENQUIRE NOW", header "Apply" on Header::header / header-home).
    Posts to contact-us/store with page_name "Enquire Now": saved in `contactus` and sent to LeadSquared
    (ContactusController@submitForm + App\Services\LeadSquaredService). Validation for this form:
    full_name, email, mobile (10-15 digits), program, questions, privacy — all required.
--}}
<div class="modal fade" id="enquireModal" tabindex="-1" aria-labelledby="enquireModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title blue" id="enquireModalLabel">Curious about our programs? Let's chat!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="enquireForm" novalidate>
          @csrf
          @include('Footer::form-trap')
          <input type="hidden" name="page_name" value="Enquire Now">
          <div class="row g-4 mb-4">
              <div class="col-md-6">
                  <label for="enq_full_name" class="visually-hidden">Full Name</label>
                  <input type="text" name="full_name" id="enq_full_name" class="form-control custom-input" placeholder="Full Name" autocomplete="name">
              </div>
              <div class="col-md-6">
                  <label for="enq_email" class="visually-hidden">Email Address</label>
                  <input type="email" name="email" id="enq_email" class="form-control custom-input" placeholder="Email Address" autocomplete="email">
              </div>
              <div class="col-md-6">
                  <label for="enq_mobile" class="visually-hidden">Mobile Number</label>
                  <input type="tel" name="mobile" id="enq_mobile" class="form-control custom-input" placeholder="Mobile Number" autocomplete="tel" inputmode="numeric">
              </div>
              <div class="col-md-6">
                  <label for="enq_program" class="visually-hidden">Interested Program</label>
                  <select name="program" id="enq_program" class="form-control custom-input programSelection">
                      <option value="">Interested Program</option>
                      <option value="Advanced Diploma in Pastry & Bakery Arts">Advanced Diploma in Pastry & Bakery Arts</option>
                      <option value="Advanced Diploma in Culinary Arts">Advanced Diploma in Culinary Arts</option>
                      <option value="Bachelor Degree – Full Time Course">Bachelor Degree – Full Time Course</option>
                      <option value="Weekend Part-Time Pastry Program">Weekend Part-Time Pastry Program</option>
                      <option value="Weekend Part-Time Culinary Program">Weekend Part-Time Culinary Program</option>
                  </select>
              </div>
              <div class="col-12">
                  <label for="enq_questions" class="visually-hidden">Your Questions</label>
                  <textarea name="questions" id="enq_questions" rows="3" class="form-control custom-input" placeholder="Your Questions"></textarea>
              </div>
          </div>

          <div class="mb-4">
              <div class="custom-checkbox">
                  <input class="form-check-input" type="checkbox" name="privacy" id="enq_privacy">
                  <label class="form-check-label" for="enq_privacy">
                      By submitting this form, you agree to receive WhatsApp communications related to programs and events at APCA India.
                      I have read and acknowledge APCA India's <a href="{{ url('/privacy-policy') }}" target="_blank">Privacy Policy</a>
                      and <a href="{{ url('/terms-and-conditions') }}" target="_blank">Terms of Service</a>. *
                  </label>
              </div>
          </div>
          <div id="enqSuccessMsg" role="status" aria-live="polite"></div>
          <div class="text-center my-8">
              <button type="submit" class="btn blue-btn enq-submitbtn">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function () {
    $("#enquireForm").on("submit", function (e) {
        e.preventDefault();

        var form = $(this);
        var submitBtn = form.find(".enq-submitbtn");
        submitBtn.prop("disabled", true).text("Submitting...");
        form.find(".error-message").remove();
        $("#enqSuccessMsg").html("").show();

        $.ajax({
            url: "{{ route('submit.form') }}",
            type: "POST",
            data: new FormData(form[0]),
            contentType: false,
            processData: false,
            success: function (response) {
                $("#enqSuccessMsg").html('<div class="alert alert-success text-center">✔ ' + response.success + '</div>');
                form[0].reset();
                setTimeout(function () { $("#enqSuccessMsg").fadeOut(); }, 4000);
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        var field = form.find("[name='" + key + "']");
                        var target = key === "privacy" ? field.closest(".custom-checkbox") : field;
                        target.after('<div class="error-message text-danger small mt-1">' + value[0] + '</div>');
                    });
                } else {
                    $("#enqSuccessMsg").html('<div class="alert alert-danger text-center">Something went wrong. Please try again.</div>');
                }
            },
            complete: function () {
                submitBtn.prop("disabled", false).text("Submit");
            }
        });
    });
});
</script>
