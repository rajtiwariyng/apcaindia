@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
@php
    $isEdit = $news !== null;
    $pagetitle = $isEdit ? 'Update News' : 'Add News';
    $v = fn (string $field, $default = '') => $isEdit ? ($news->{$field} ?? $default) : $default;
@endphp
<style type="text/css">
 .content-wrapper .btn { padding: 7px 15px; border: 0; box-shadow: none; outline: none; color: #fff; border-radius: 0px; font-size: 14px; }
 .news-hint { color: #777; font-size: 12px; margin-top: 4px; }
 .news-preview { max-height: 220px; margin-top: 8px; }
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
            <form action="" onsubmit="return saveNews()">
                <div class="form-group">
                  <label for="image">News Image</label>
                  <input type="file" id="image" accept=".jpg,.jpeg,.png" onchange="previewImage()">
                  <div class="news-hint">JPG or PNG, under 2 MB. Shown on the News page card (and at the top of the item's own page). Without an image the card shows the APCA logo.{{ $isEdit ? ' Leave empty to keep the current image.' : '' }}</div>
                  <img id="preview" class="img-responsive news-preview" src="{{ $isEdit && $news->image ? url('assets/upload/news/'.rawurlencode($news->image)) : '' }}" alt="" style="{{ $isEdit && $news->image ? '' : 'display:none' }}">
                </div>
                <div class="form-group">
                  <label for="img_alt">Image Alt Text</label>
                  <input type="text" id="img_alt" class="form-control" value="{{ $v('img_alt') }}" maxlength="300" placeholder="Describe the photo (for Google and screen readers)">
                </div>
                <div class="form-group">
                  <label for="category">Category<span class="astric">*</span></label>
                  <select id="category" class="form-control">
                    <option value="">Select category</option>
                    @foreach(config('news.categories', []) as $cat)
                      <option value="{{ $cat }}" @selected($v('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="form-group">
                  <label for="source">Publication / Source</label>
                  <input type="text" id="source" class="form-control" value="{{ $v('source') }}" maxlength="150" placeholder="e.g. Times of India (for press coverage)">
                </div>
                <div class="form-group">
                  <label for="external_url">READ MORE link</label>
                  <input type="url" id="external_url" class="form-control" value="{{ $v('external_url') }}" maxlength="1000" placeholder="https://… (the article on the newspaper's website)">
                  <div class="news-hint">For press coverage: the card's READ MORE opens this link in a new tab. Leave empty to give the item its own page on this site (then fill the full description).</div>
                </div>
                <div class="form-group">
                  <label for="pdf">PDF (newsletter)</label>
                  <input type="file" id="pdf" accept=".pdf">
                  <div class="news-hint">Optional, under 20 MB. If a PDF is attached, the card opens the PDF.</div>
                  @if($isEdit && $news->pdf)
                    <div style="margin-top:6px">Current: <a href="{{ url('assets/upload/news/pdf/'.rawurlencode($news->pdf)) }}" target="_blank" rel="noopener">{{ $news->pdf }}</a>
                      &nbsp;<label style="font-weight:normal"><input type="checkbox" id="remove_pdf" value="1"> remove</label></div>
                  @endif
                </div>
                <div class="form-group">
                  <label for="news_date">News Date<span class="astric">*</span></label>
                  <input type="date" id="news_date" class="form-control" value="{{ $v('news_date', date('Y-m-d')) }}">
                  <div class="news-hint">The date shown on the news. News is listed newest date first.</div>
                </div>
                <div class="form-group">
                  <label for="title">Title<span class="astric">*</span></label>
                  <input type="text" id="title" class="form-control" value="{{ $v('title') }}" maxlength="300" oninput="autoSlug()">
                </div>
                <div class="form-group">
                  <label for="slug">Slug (page address)<span class="astric">*</span></label>
                  <input type="text" id="slug" class="form-control" value="{{ $v('slug') }}" maxlength="180" oninput="slugTouched = true">
                  <div class="news-hint">The news page will be {{ url('news') }}/<strong id="slug_preview">{{ $v('slug') }}</strong>. Filled from the title; only letters, numbers and dashes are kept.</div>
                </div>
                <div class="form-group">
                  <label for="short_desc">Short Description</label>
                  <textarea rows="3" id="short_desc" class="form-control" maxlength="500">{{ $v('short_desc') }}</textarea>
                  <div class="news-hint">Optional: 1–3 lines shown on the card.</div>
                </div>
                <div class="form-group">
                  <label for="description">Full Description</label>
                  <div class="news-hint">Needed only when there is no READ MORE link and no PDF (the item then gets its own page).</div>
                  <textarea rows="5" class="form-control ckeditor" id="description">{{ $v('description') }}</textarea>
                </div>
                <div class="form-group">
                  <label for="metatitle">Meta Title (SEO)</label>
                  <input type="text" id="metatitle" class="form-control" value="{{ $v('metatitle') }}" maxlength="300">
                  <div class="news-hint">Optional. Empty = the news title + " | APCA India".</div>
                </div>
                <div class="form-group">
                  <label for="metadesc">Meta Description (SEO)</label>
                  <textarea rows="3" id="metadesc" class="form-control">{{ $v('metadesc') }}</textarea>
                  <div class="news-hint">Optional. Empty = the short description.</div>
                </div>
                <div class="form-group">
                  <label for="metakeywords">Meta Keywords (SEO)</label>
                  <input type="text" id="metakeywords" class="form-control" value="{{ $v('metakeywords') }}">
                </div>
                <div class="form-group">
                  <label for="status">Status<span class="astric">*</span></label>
                  <select id="status" class="form-control">
                    <option value="">Please select</option>
                    <option value="1" @selected($isEdit && (string) $news->status === '1')>Published</option>
                    <option value="0" @selected($isEdit && (string) $news->status === '0')>Unpublished (draft)</option>
                  </select>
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
var slugTouched = {{ $isEdit ? 'true' : 'false' }};
function slugify(text) {
  return text.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').substring(0, 180);
}
function autoSlug() {
  if (!slugTouched) { $('#slug').val(slugify($('#title').val())); }
  $('#slug_preview').text(slugify($('#slug').val()));
}
$('#slug').on('input', function () { $('#slug_preview').text(slugify($(this).val())); });

function previewImage() {
  var file = $('#image')[0].files[0];
  var msg = $('#wordCnt');
  if (!file) { return; }
  var ext = file.name.split('.').pop().toLowerCase();
  if (['jpg', 'jpeg', 'png'].indexOf(ext) === -1) { msg.css('color', '#ff0000').text('Upload only jpeg, jpg or png file.'); $('#image').val(''); return; }
  if (file.size >= 2048000) { msg.css('color', '#ff0000').text('Image size should be less than 2mb.'); $('#image').val(''); return; }
  msg.text('');
  var reader = new FileReader();
  reader.onload = function (e) { $('#preview').attr('src', e.target.result).show(); };
  reader.readAsDataURL(file);
}

function saveNews() {
  var msg = $('#wordCnt');
  var form = new FormData();
  var file = $('#image')[0].files[0];
  if (file) { form.append('image', file); }
  var pdf = $('#pdf')[0].files[0];
  if (pdf) {
    if (pdf.name.split('.').pop().toLowerCase() !== 'pdf') { msg.css('color', '#ff0000').text('Upload only a PDF file.'); return false; }
    if (pdf.size >= 20480000) { msg.css('color', '#ff0000').text('PDF size should be less than 20mb.'); return false; }
    form.append('pdf', pdf);
  }
  form.append('remove_pdf', $('#remove_pdf').is(':checked') ? '1' : '0');
  form.append('uniqueid', '{{ $isEdit ? $news->uniqueid : '' }}');
  ['img_alt', 'category', 'source', 'external_url', 'news_date', 'title', 'slug', 'short_desc', 'metatitle', 'metadesc', 'metakeywords', 'status'].forEach(function (f) {
    form.append(f, $('#' + f).val());
  });
  form.append('description', CKEDITOR.instances['description'].getData());
  msg.css('color', '#333333').text('Please wait...');
  $('#btnSubmit').prop('disabled', true);
  $.ajax({
    headers: {'X-CSRF-Token': '{{ csrf_token() }}'},
    type: 'POST',
    url: "{{ url('/admin/news/addupdate') }}",
    data: form,
    cache: false,
    contentType: false,
    processData: false,
    success: function (response) {
      if (response.status == '200') {
        msg.css('color', '#278428').text(response.msg);
        setTimeout(function () { window.location.href = "{{ url('/admin/news/listing') }}"; }, 1500);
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
