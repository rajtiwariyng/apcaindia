@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
@php
    $isEdit = $seo !== null;
    $pagetitle = $isEdit ? 'Update SEO' : 'Add SEO for a page';
    $slugValue = $isEdit ? ($seo->url_slug === '/' ? '/' : $seo->url_slug) : '';
@endphp
<style type="text/css">
 .content-wrapper .btn { padding: 7px 15px; border: 0; box-shadow: none; outline: none; color: #fff; border-radius: 0px; font-size: 14px; }
 .seo-count { font-size: 12px; }
 .seo-hint { color: #777; font-size: 12px; margin-top: 4px; }
</style>
  <div class="content-wrapper">
    <section class="content-header">
      <h1 class="info-box-text">{{ $pagetitle }}</h1>
    </section>
    <br/><br/>
     <section class="content">
      <div class="row">
            <div class="col-md-12">
          <div class="box box-info">
            <form action="" onsubmit="return saveSeo()">
                <input type="hidden" id="id" value="{{ $isEdit ? $seo->id : '' }}">
                <div class="form-group">
                  <label for="url_slug">Page URL<span class="astric">*</span></label>
                  <input type="text" id="url_slug" class="form-control" value="{{ $slugValue }}" placeholder="e.g. faq   or   course/advanced-diploma-in-culinary-arts   or   / for the home page">
                  <div class="seo-hint">You can paste the full address (https://…/faq); it is saved as the short form. At most two parts after the domain.</div>
                </div>
                <div class="form-group">
                  <label for="page_name">Page name (for this list only)</label>
                  <input type="text" id="page_name" class="form-control" value="{{ $isEdit ? $seo->page_name : '' }}" maxlength="200">
                </div>
                <div class="form-group">
                  <label for="seo_title">SEO Title<span class="astric">*</span> <span class="seo-count" id="title_count"></span></label>
                  <input type="text" id="seo_title" class="form-control" value="{{ $isEdit ? $seo->seo_title : '' }}" oninput="countChars('seo_title','title_count',60)">
                  <div class="seo-hint">Shown in the browser tab and as the Google headline. Aim for 50–60 characters.</div>
                </div>
                <div class="form-group">
                  <label for="seo_desc">Meta Description <span class="seo-count" id="desc_count"></span></label>
                  <textarea rows="4" id="seo_desc" class="form-control" oninput="countChars('seo_desc','desc_count',160)">{{ $isEdit ? $seo->seo_desc : '' }}</textarea>
                  <div class="seo-hint">Shown under the headline in Google. Aim for 120–160 characters.</div>
                </div>
                <div class="form-group">
                  <label for="seo_keywords">Meta Keywords</label>
                  <input type="text" id="seo_keywords" class="form-control" value="{{ $isEdit ? $seo->seo_keywords : '' }}">
                </div>
                <div class="clearfix"></div>
                <div id="wordCnt" style="text-align:center"></div>
                <div class="clearfix"></div>
                <div class="al-product-btn">
                  <input type="button" onclick="goBack()" class="al-attribute" value="Back">
                  <input type="submit" id="btnSubmit" class="al-attribute" value="{{ $isEdit ? 'Update' : 'Add' }}">
                </div>
            </form>
          </div>
            </div>
      </div>
    </section>
  </div>
 @include('Admin::common-file.footer')
<script type="text/javascript">
function countChars(field, out, max) {
  var n = $('#' + field).val().length;
  $('#' + out).text('(' + n + ' chars)').css('color', n === 0 || n > max ? '#c0392b' : '#27ae60');
}
countChars('seo_title', 'title_count', 60);
countChars('seo_desc', 'desc_count', 160);

function saveSeo() {
  var msg = $('#wordCnt');
  if ($.trim($('#url_slug').val()) === '' ) { $('#url_slug').val('/'); }
  if ($.trim($('#seo_title').val()) === '') {
    msg.css('color', '#ff0000').text('Please enter the SEO title.');
    return false;
  }
  var form = new FormData();
  form.append('id', $('#id').val());
  form.append('url_slug', $('#url_slug').val());
  form.append('page_name', $('#page_name').val());
  form.append('seo_title', $('#seo_title').val());
  form.append('seo_desc', $('#seo_desc').val());
  form.append('seo_keywords', $('#seo_keywords').val());
  $('#btnSubmit').prop('disabled', true);
  $.ajax({
    headers: {'X-CSRF-Token': '{{ csrf_token() }}'},
    type: 'POST',
    url: "{{ url('/admin/seo/addupdate') }}",
    data: form,
    cache: false,
    contentType: false,
    processData: false,
    success: function (response) {
      if (response.status == '200') {
        msg.css('color', 'green').text(response.msg);
        setTimeout(function () { window.location.href = "{{ url('/admin/seo/listing') }}"; }, 1200);
      } else {
        msg.css('color', '#ff0000').text(response.msg);
        $('#btnSubmit').prop('disabled', false);
      }
    },
    error: function () {
      msg.css('color', '#ff0000').text('Something went wrong, please try again.');
      $('#btnSubmit').prop('disabled', false);
    }
  });
  return false;
}
</script>
