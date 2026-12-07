@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
@php
    // Add / edit an admin user (2026-12-07). Saves via POST /admin/users/save (Admin\AdminUserController::save).
    $isEdit = $user !== null;
    $isMe = $isMe ?? false;
@endphp
<div class="content-wrapper">
  <section class="content-header">
    <h1 class="info-box-text">{{ $isEdit ? 'Edit user' : 'Add user' }}</h1>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box box-info">
          <form action="" onsubmit="return saveUser()" autocomplete="off">
            <input type="hidden" id="id" value="{{ $isEdit ? $user->id : '' }}">
            <div class="form-group">
              <label for="name">Name<span class="astric">*</span></label>
              <input type="text" id="name" class="form-control" maxlength="100" value="{{ $isEdit ? $user->name : '' }}">
            </div>
            <div class="form-group">
              <label for="email">E-mail (used to sign in)<span class="astric">*</span></label>
              <input type="email" id="email" class="form-control" value="{{ $isEdit ? $user->email : '' }}" autocomplete="off">
            </div>
            <div class="form-group">
              <label for="role_id">Role<span class="astric">*</span></label>
              <select id="role_id" class="form-control" @disabled($isMe)>
                <option value="">Choose a role</option>
                @foreach($roles as $r)
                  <option value="{{ $r->id }}" @selected($isEdit && (int) $user->role_id === (int) $r->id)>{{ $r->name }}{{ $r->description ? ' — '.$r->description : '' }}</option>
                @endforeach
              </select>
              @if($isMe)<div class="seo-note">You cannot change your own role.</div>@endif
            </div>
            <div class="form-group">
              <label for="is_active">Status</label>
              <select id="is_active" class="form-control" @disabled($isMe)>
                <option value="1" @selected(! $isEdit || (int) $user->is_active === 1)>Active (can sign in)</option>
                <option value="0" @selected($isEdit && (int) $user->is_active !== 1)>Switched off (cannot sign in)</option>
              </select>
            </div>
            <div class="form-group">
              <label for="password">{{ $isEdit ? 'New password' : 'Password' }}@unless($isEdit)<span class="astric">*</span>@endunless</label>
              <input type="password" id="password" class="form-control" autocomplete="new-password" placeholder="{{ $isEdit ? 'Leave empty to keep the current password' : 'At least 8 characters' }}">
            </div>
            <div class="form-group">
              <label for="password2">Repeat password</label>
              <input type="password" id="password2" class="form-control" autocomplete="new-password">
            </div>
            <div class="clearfix"></div>
            <div id="wordCnt" style="text-align:center"></div>
            <div class="al-product-btn">
              <input type="button" onclick="window.location.href='{{ url('/admin/users/listing') }}'" class="al-attribute" value="Back">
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
function saveUser() {
  var msg = $('#wordCnt').css('color', '#ff0000');
  if ($('#password').val() !== $('#password2').val()) { msg.text('The two passwords do not match.'); return false; }
  $('#btnSubmit').prop('disabled', true);
  $.ajax({
    headers: {'X-CSRF-Token': '{{ csrf_token() }}'},
    type: 'POST',
    url: "{{ url('/admin/users/save') }}",
    data: {id: $('#id').val(), name: $('#name').val(), email: $('#email').val(), role_id: $('#role_id').val(),
           is_active: $('#is_active').val(), password: $('#password').val()},
    success: function (r) {
      if (r.status == '200') {
        msg.css('color', 'green').text(r.msg);
        setTimeout(function () { window.location.href = "{{ url('/admin/users/listing') }}"; }, 900);
      } else { msg.text(r.msg); $('#btnSubmit').prop('disabled', false); }
    },
    error: function (x) { msg.text((x.responseJSON && x.responseJSON.msg) || 'Something went wrong, please try again.'); $('#btnSubmit').prop('disabled', false); }
  });
  return false;
}
</script>
