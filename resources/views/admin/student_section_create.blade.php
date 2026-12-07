@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')

<?php 
if(count($data)>0) {
    $uniqueid   = $data[0]->uniqueid; 
    $category   = $data[0]->category;
    $pageSlug = $data[0]->page ?? '';
    $caption    = $data[0]->caption;
    $order_by   = $data[0]->order_by;
    $image      = $data[0]->image;
    $created_at = $data[0]->created_at;
    $status     = $data[0]->status;

    $btnName    = "Update";
    $pagetitle  = "Edit Student Section Item";
} else {
    $uniqueid   = Request::segment(4);
    $category   = '';
    $pageSlug   = '';
    $order_by   = '';
    $caption    = '';
    $image      = '';
    $created_at = '';
    $status     = '';

    $btnName    = "Add";
    $pagetitle  = "Add Student Section Item";
}
?>

<style>
  .adminUploadbtn input {
    position: absolute;
    top: 0;
    cursor: pointer;
    text-indent: -9999px;
    height: 100%;
    max-width: 113px;
  }
  .content-wrapper .btn {
    padding: 7px 15px;
    border: 0;
    box-shadow: none;
    color: #fff;
    border-radius: 0px;
    font-size: 14px;
  }
  .maxheightclass {
    height: 300px;
  }
</style>

<div class="content-wrapper">
  <section class="content-header">
    <h1 class="info-box-text"> {{$pagetitle}}</h1>
  </section>

  <br/><br/>

  <section class="content">
    <div class="row">
      <div class="col-md-1"></div>
      <div class="col-md-12">
        <div class="box box-info">
          <form action="" onsubmit="return updatestudent()" method="post" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
              <label for="">Image <span class="astric">*</span></label>
              <label for="" class="al-uploadfile">
                <span class="error-msg" id="errorMsg"></span>
                <span class="error-msg" id="errorMessage"></span>
                <input type="file" id="imageidd" name="imageidd" onchange="uploadimg()">
                <input type="hidden" id="image_name" name="image_name" value="{{ $image }}">
                <input type="hidden" name="imagePath" id="imagePath" value="{{ $image }}">
                <span id="error17" style="color:red"></span>
              </label>

              <div id="edit_image">
                @if($image!="")
                  <img src="{{ url('/') }}/assets/upload/studentsection/{{ $image }}" class="img-responsive maxheightclass">
                @endif
              </div>
              <p id="imgTest"></p>
            </div>

            <div class="form-group">
                            <label for="">Banner For Page <span class="astric"></span></label>
                            <select class="form-control" id="page" name="page">
                                <option value="">Please select page</option>
                                <option value="home" {{ $pageSlug == 'home' ? 'selected' : '' }}>Home</option>
                                <option value="advanced-diploma-in-pastry-bakery-arts" {{ $pageSlug == 'advanced-diploma-in-pastry-bakery-arts' ? 'selected' : '' }}>Advanced Diploma in Pastry & Bakery Arts</option>
                                <option value="advanced-diploma-in-culinary-arts" {{ $pageSlug == 'advanced-diploma-in-culinary-arts' ? 'selected' : '' }}>Advanced Diploma in Culinary Arts</option>
                                <option value="advanced-diploma-dual-program" {{ $pageSlug == 'advanced-diploma-dual-program' ? 'selected' : '' }}>Advanced Diploma Dual Program</option>
                                <option value="days-24-intensive-pastry-program" {{ $pageSlug == 'days-24-intensive-pastry-program' ? 'selected' : '' }}>24 Days Intensive Pastry Program</option>
                                <option value="weeks2-intensive-chocolate-program" {{ $pageSlug == 'weeks2-intensive-chocolate-program' ? 'selected' : '' }}>2 Weeks Intensive Chocolate Program</option>
                                <option value="weeks2-intensive-bakery-program" {{ $pageSlug == 'weeks2-intensive-bakery-program' ? 'selected' : '' }}>2 Weeks Intensive Bakery Program</option>
                                <option value="weekend-part-time-pastry-program" {{ $pageSlug == 'weekend-part-time-pastry-program' ? 'selected' : '' }}>Weekend Part-Time Pastry Program</option>
                            </select>
                        </div>
        

            <div class="clearfix"></div>
            <div id="wordCnt" style="color:red"></div>
            <div class="al-product-btn">
              <input type="button" onclick="goBack()" class="al-attribute" value="Back">
              <input type="submit" id="btnSubmit" class="al-attribute" value="{{ $btnName }}">
            </div>
          </form>
        </div>
        <div class="col-md-1"></div>
      </div>
    </div>
  </section>
</div>

@include('Admin::common-file.footer')

<script>
function updatestudent() {
  let caption = "student";
  let category = "student";
  let order_by = "1";
  let publishingOption = "1";
  let imageidd = $('#imageidd')[0].files[0];
  let image_name = $("#image_name").val();
  let imagePath = $("#imagePath").val();
  let page = $("#page").val();

  

  if (!imageidd && !image_name) {
    showError("Please choose image.", "#imageidd");
    return false;
  }



  $("#wordCnt").css("text-align", "center").css("color", "#333").html("Please wait...");

  let form = new FormData();
  form.append('page', page);
  form.append('caption', caption);
  form.append('category', category);
  form.append('order_by', order_by);
  form.append('publishingStatus', publishingOption);
  form.append('image_name', image_name);
  form.append('imagePath', imagePath);
  form.append('uniqueid', '{{ $uniqueid }}');

  if (imageidd) {
    form.append('imageidd', imageidd);
  }

  $.ajax({
    headers: { 'X-CSRF-Token': '{{ csrf_token() }}' },
    type: 'POST',
    url: "{{ url('/admin/studentsection/addupdate') }}",
    data: form,
    contentType: false,
    processData: false,
    success: function(data) {
      let msgColor = data.status == "200" ? "#278428" : "#ff0000";
      $("#wordCnt").css("color", msgColor).html(data.msg);
      if (data.status === "200") {
                setTimeout(function() { window.location = "/admin/studentsection/listing"; }, 2000);
            }
      
    }
  });

  return false;
}

function showError(message, selector) {
  $("#wordCnt").html(message).css("text-align", "center");
  $(selector).css("border", "#ff1346 solid 1px");
}

function uploadimg() {
  $('#error17').html('');
  const fileInput = document.getElementById("imageidd");
  const file = fileInput.files[0];
  const ext = file.name.split('.').pop().toLowerCase();

  if (file.size > 2048 * 1024) {
    resetImageInput("Image size should be less than 2mb");
    return false;
  }

  if (!['jpg', 'jpeg', 'png'].includes(ext)) {
    resetImageInput("Only PNG, JPG, JPEG allowed.");
    return false;
  }

  const reader = new FileReader();
  reader.onload = function (e) {
    const img = `<img src="${e.target.result}" class="img-responsive maxheightclass">`;
    $("#imgTest").html(img);
    $("#imagePath").val(e.target.result.split(",")[1]);
    $("#edit_image").hide();
  };
  reader.readAsDataURL(file);
}

function resetImageInput(msg) {
  $("#imageidd").val("");
  $("#image_name").val("");
  $("#errorMsg").css("color", "#ff0000").html(msg);
}
</script>
