@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
@php
    // Add / edit a role and its permissions (2026-12-07). Modules and actions: App\Support\AdminAccess::MODULES.
    $isEdit = $role !== null;
    $isSuper = $isEdit && (int) $role->is_system === 1;
    $A = \App\Support\AdminAccess::class;
@endphp
<div class="content-wrapper">
  <section class="content-header">
    <h1 class="info-box-text">{{ $isSuper ? 'Super Admin' : ($isEdit ? 'Edit role' : 'Add role') }}</h1>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box box-info">
          <form action="" onsubmit="return saveRole()">
            <input type="hidden" id="id" value="{{ $isEdit ? $role->id : '' }}">
            <div class="form-group">
              <label for="name">Role name<span class="astric">*</span></label>
              <input type="text" id="name" class="form-control" maxlength="100" value="{{ $isEdit ? $role->name : '' }}" @disabled($isSuper)>
            </div>
            <div class="form-group">
              <label for="description">Description</label>
              <input type="text" id="description" class="form-control" maxlength="255" value="{{ $isEdit ? $role->description : '' }}" @disabled($isSuper)>
            </div>
            <div class="form-group perm-group">
              <label>Permissions</label>
              @if($isSuper)<div class="seo-note"><i class="fa fa-lock"></i> Super Admin always has every permission. This cannot be changed.</div>@endif
              <div class="table-responsive">
                <table class="table perm-table">
                  <thead>
                    <th>Section</th>
                    @foreach($A::ACTION_LABELS as $actionLabel)<th class="text-center">{{ $actionLabel }}</th>@endforeach
                  </thead>
                  @foreach($A::MODULES as $module => [$label, $actions])
                  <tr>
                    <td>{{ $label }}</td>
                    @foreach(array_keys($A::ACTION_LABELS) as $action)
                      <td class="text-center">
                        @if(in_array($action, $actions, true))
                          @php $perm = $module.'.'.$action; @endphp
                          <input type="checkbox" class="perm-box" name="permissions[]" value="{{ $perm }}" data-module="{{ $module }}" data-action="{{ $action }}"
                                 aria-label="{{ $label }}: {{ $A::ACTION_LABELS[$action] }}" @checked(in_array($perm, $granted, true)) @disabled($isSuper)>
                        @else
                          <span class="text-muted">–</span>
                        @endif
                      </td>
                    @endforeach
                  </tr>
                  @endforeach
                </table>
              </div>
              <div class="seo-note">Ticking Add / Edit, Delete or Download also ticks View for that section. "Add / Edit" includes the on/off switch in lists.</div>
            </div>
            <div class="clearfix"></div>
            <div id="wordCnt" style="text-align:center"></div>
            <div class="al-product-btn">
              <input type="button" onclick="window.location.href='{{ url('/admin/roles/listing') }}'" class="al-attribute" value="Back">
              @unless($isSuper)<input type="submit" id="btnSubmit" class="al-attribute" value="{{ $isEdit ? 'Update' : 'Add' }}">@endunless
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
@include('Admin::common-file.footer')
<script type="text/javascript">
$(document).on('change', '.perm-box', function () {
  var m = $(this).data('module');
  if (this.checked && $(this).data('action') !== 'view') { $('.perm-box[data-module="' + m + '"][data-action="view"]').prop('checked', true); }
  if (!this.checked && $(this).data('action') === 'view') { $('.perm-box[data-module="' + m + '"]').prop('checked', false); }
});
function saveRole() {
  var msg = $('#wordCnt').css('color', '#ff0000');
  var perms = $('.perm-box:checked').map(function () { return this.value; }).get();
  $('#btnSubmit').prop('disabled', true);
  $.ajax({
    headers: {'X-CSRF-Token': '{{ csrf_token() }}'},
    type: 'POST',
    url: "{{ url('/admin/roles/save') }}",
    data: {id: $('#id').val(), name: $('#name').val(), description: $('#description').val(), permissions: perms},
    success: function (r) {
      if (r.status == '200') {
        msg.css('color', 'green').text(r.msg);
        setTimeout(function () { window.location.href = "{{ url('/admin/roles/listing') }}"; }, 900);
      } else { msg.text(r.msg); $('#btnSubmit').prop('disabled', false); }
    },
    error: function (x) { msg.text((x.responseJSON && x.responseJSON.msg) || 'Something went wrong, please try again.'); $('#btnSubmit').prop('disabled', false); }
  });
  return false;
}
</script>
