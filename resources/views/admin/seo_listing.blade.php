@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
@php $pagetitle = 'Manage SEO (page titles & descriptions)'; @endphp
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
                    <input class="form-control searchwidth" id="search" value="" onkeydown="if (event.keyCode == 13) ajaxLoad('{{ url('admin/seo/listing') }}?search='+encodeURIComponent(this.value))" placeholder="Search by URL, page or title" name="search" type="text" autocomplete="off" />
                   <button type="submit" onclick="ajaxLoad('{{ url('admin/seo/listing') }}?search='+encodeURIComponent($('#search').val()))">
                       <i class="fa fa-search"></i>
                    </button>
                  </div>
                  <div class="btn" onclick="gotopage('seo/create')">Add SEO for a page</div>
                </div>
                <p style="margin:10px 0 0">Pages with no entry here show a default title. Blog posts and International Program pages are also edited from their own editors (saving a post there overwrites its entry here).</p>

                <div class="documentTable" id="content">
                  @include('Admin::seo_ajax')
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

 @include('Admin::common-file.footer')

<script type="text/javascript">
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
        success: function (data) {
            $("#" + content).html(data);
            $('.loading').hide();
        },
        error: function () {
            $('.loading').hide();
        }
    });
}
</script>
