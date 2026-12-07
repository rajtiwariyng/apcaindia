{{-- Delete confirmation for the Users / Roles screens (2026-12-07). Needs $deleteUrl; POSTs id, reloads on success. --}}
<div id="adminDeleteModal" class="modal fade" role="dialog">
  <div class="modal-dialog" style="width:380px !important;max-width:94%">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Are you sure?</h4>
      </div>
      <div class="modal-body" style="text-align:center">
        <p id="adminDeleteText"></p>
        <button type="button" class="btn btn-danger" id="adminDeleteGo">Delete</button>&nbsp;&nbsp;
        <button type="button" class="btn btn-success" data-dismiss="modal">Cancel</button>
        <p id="adminDeleteMsg" style="margin:12px 0 0;color:#c62828"></p>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
var adminDeleteId = null;
function openDeleteModal(id, text) {
  adminDeleteId = id;
  document.getElementById('adminDeleteText').textContent = text;
  document.getElementById('adminDeleteMsg').textContent = '';
  $('#adminDeleteGo').prop('disabled', false);
  $('#adminDeleteModal').modal('show');
}
document.addEventListener('DOMContentLoaded', function () {
  $('#adminDeleteGo').on('click', function () {
    var btn = $(this).prop('disabled', true);
    $.ajax({
      headers: {'X-CSRF-Token': '{{ csrf_token() }}'},
      type: 'POST', url: @js($deleteUrl), data: {id: adminDeleteId},
      success: function (r) {
        if (r.status == '200') { window.location.reload(); return; }
        $('#adminDeleteMsg').text(r.msg); btn.prop('disabled', false);
      },
      error: function (x) {
        $('#adminDeleteMsg').text((x.responseJSON && x.responseJSON.msg) || 'Something went wrong, please try again.'); btn.prop('disabled', false);
      }
    });
  });
});
</script>
