@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
@php $pagetitle = 'Manage News'; @endphp
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<div class="content-wrapper moncord-navigator-main-container">
 <section class="content-header">
      <h1 class="info-box-text">{{ $pagetitle }}
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{ url('/admin/dashboard') }}"><i class="fa fa-dashboard"></i>Admin</a></li>
        <li class="active">{{ $pagetitle }}</li>
      </ol>
    </section>
  <section class="content">
    <div class="moncord-navigator-container">
        <div class="moncord-navi-main-container mnCreatReports Documents">
          <div class="row">
            <div class="Start_Transaction_container">
              <div class="documentsBox">
                <div class="documentsBoxTopFlex">
                   <div class="searchBox">
                    <input class="form-control searchwidth" id="search" value="" onkeydown="if (event.keyCode == 13) ajaxLoad('{{ url('admin/news/listing') }}?search='+encodeURIComponent(this.value))" placeholder="Search by title or category" name="search" type="text" autocomplete="off" />
                   <button type="submit" onclick="ajaxLoad('{{ url('admin/news/listing') }}?search='+encodeURIComponent($('#search').val()))">
                       <i class="fa fa-search"></i>
                    </button>
                  </div>
                  <div class="btn" onclick="gotopage('news/create')">Add news</div>
                </div>

                <div class="documentTable" id="content">
                  @include('Admin::news_ajax')
                </div>
                  <div class="loading">
                    <i class="fa fa-refresh fa-spin fa-2x fa-fw"></i><br/>
                    <span></span>
                 </div>
                <div class="totalCountDocuments">
                  <p><strong>Total Record</strong> : {{ $bannerifo->total() }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
  </section>
</div>
<div class="control-sidebar-bg"></div>
</div>
<div id="deletebtn" class="modal fade" role="dialog">
<div class="modal-dialog" style="width:340px !important;">
<div class="modal-content">
<div class="modal-header">
<input type="hidden" id="rowidd" name="rowidd" />
<h4 class="modal-title">Are you sure you want to delete this news?</h4>
</div>
<div class="modal-body" style="text-align: center;">
<button type="button" class="btn btn-danger btn-sx" onclick="return deleterow()">Delete</button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" class="btn btn-success btn-sx" data-dismiss="modal">Cancel</button>
</div>
<span id="deleteresponse" style="margin-left: 32px;"></span>
</div>
</div>
</div>

 @include('Admin::common-file.footer')

<script type="text/javascript">
function deletefunction(id) {
  $("#rowidd").val(id);
  $("#deletebtn").modal("show");
}

function deleterow() {
  $.ajax({
    headers: {'X-CSRF-Token': '{{ csrf_token() }}'},
    type: 'POST',
    url: "{{ url('admin/deletenews') }}",
    data: {'useridd': $("#rowidd").val(), 'table': 'tbl_news', 'colmn': 'uniqueid'},
    success: function (response) {
      $("#deleteresponse").css("color", "#ff0000").text(response.msg);
      if (response.status == "200") { setTimeout(function () { location.reload(); }, 1500); }
    }
  });
  return false;
}

$(document).on('click', 'a.intro', function (event) {
  event.preventDefault();
  ajaxLoad($(this).attr('href'));
});

function ajaxLoad(filename, content) {
  content = typeof content !== 'undefined' ? content : 'content';
  $('.loading').show();
  $.ajax({
    type: "GET",
    url: filename,
    contentType: false,
    success: function (data) { $("#" + content).html(data); $('.loading').hide(); },
    error: function () { $('.loading').hide(); }
  });
}

function check_status(id) {
  var box = document.getElementById("check_box_" + id);
  $.ajax({
    headers: {'X-CSRF-Token': '{{ csrf_token() }}'},
    method: "POST",
    url: "{{ url('/admin/news_status') }}",
    data: {id: id, status: box.checked ? "1" : "0"}
  });
}
</script>
