@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
{{-- My account (2026-12-07): own name, e-mail, password. Admin\AdminAccountController. --}}
<div class="content-wrapper">
  <section class="content-header">
    <h1 class="info-box-text">My account</h1>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box box-info">
          <form action="" onsubmit="return saveAccount()" autocomplete="off">
            <div class="form-group">
              <label for="name">Name<span class="astric">*</span></label>
              <input type="text" id="name" class="form-control" maxlength="100" value="{{ $user->name }}">
            </div>
            <div class="form-group">
              <label for="email">E-mail (used to sign in)<span class="astric">*</span></label>
              <input type="email" id="email" class="form-control" value="{{ $user->email }}">
            </div>
            <div class="form-group">
              <label for="password">New password</label>
              <input type="password" id="password" class="form-control" autocomplete="new-password" placeholder="Leave empty to keep your password">
            </div>
            <div class="form-group">
              <label for="password2">Repeat new password</label>
              <input type="password" id="password2" class="form-control" autocomplete="new-password">
            </div>
            <div class="form-group">
              <label for="current_password">Current password<span class="astric">*</span></label>
              <input type="password" id="current_password" class="form-control" autocomplete="current-password" placeholder="Needed to save any change">
            </div>
            <div class="form-group">
              <label>Role</label>
              <input type="text" class="form-control" value="{{ \App\Support\AdminAccess::user()->role_name ?? '—' }}" disabled>
            </div>
            <div class="clearfix"></div>
            <div id="wordCnt" style="text-align:center"></div>
            <div class="al-product-btn">
              <input type="button" onclick="window.location.href='{{ url('/admin/dashboard') }}'" class="al-attribute" value="Back">
              <input type="submit" id="btnSubmit" class="al-attribute" value="Save">
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
@include('Admin::common-file.footer')
<script type="text/javascript">
function saveAccount() {
  var msg = $('#wordCnt').css('color', '#ff0000');
  if ($('#password').val() !== $('#password2').val()) { msg.text('The two new passwords do not match.'); return false; }
  if ($.trim($('#current_password').val()) === '') { msg.text('Please enter your current password.'); return false; }
  $('#btnSubmit').prop('disabled', true);
  $.ajax({
    headers: {'X-CSRF-Token': '{{ csrf_token() }}'},
    type: 'POST',
    url: "{{ url('/admin/account/save') }}",
    data: {name: $('#name').val(), email: $('#email').val(), password: $('#password').val(), current_password: $('#current_password').val()},
    success: function (r) {
      if (r.status == '200') {
        msg.css('color', 'green').text(r.msg);
        setTimeout(function () { window.location.reload(); }, 1200);
      } else { msg.text(r.msg); $('#btnSubmit').prop('disabled', false); }
    },
    error: function (x) { msg.text(x.status == 419 ? 'This page has expired. Please reload it and try again.' : 'Something went wrong, please try again.'); $('#btnSubmit').prop('disabled', false); }
  });
  return false;
}
</script>
