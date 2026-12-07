@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
{{-- Users who can sign in to the admin (2026-12-07). Data: Admin\AdminUserController::index(). --}}
<div class="content-wrapper moncord-navigator-main-container">
  <section class="content-header">
    <h1 class="info-box-text">Users</h1>
  </section>
  <section class="content">
    <div class="moncord-navigator-container">
      <div class="moncord-navi-main-container mnCreatReports Documents">
        <div class="row">
          <div class="Start_Transaction_container">
            <div class="documentsBox">
              <div class="documentsBoxTopFlex">
                <p class="seo-note" style="margin:0"><i class="fa fa-info-circle"></i> Each user has one role. Roles decide which sections they can see and change.</p>
                <div class="btn" onclick="gotopage('users/create')">Add user</div>
              </div>
              <div class="documentTable">
                <div class="table-responsive">
                  <table class="table">
                    <thead>
                      <th>Name</th>
                      <th>E-mail</th>
                      <th>Role</th>
                      <th>Status</th>
                      <th>Last sign-in</th>
                      <th>Action</th>
                    </thead>
                    @forelse($users as $u)
                    <tr>
                      <td><strong>{{ $u->name }}</strong>@if((int) $u->id === $meId) <span class="role-chip role-chip-me">You</span>@endif</td>
                      <td>{{ $u->email }}</td>
                      <td>@if($u->role_name)<span class="role-chip{{ (int) $u->role_system === 1 ? ' role-chip-super' : '' }}">{{ $u->role_name }}</span>@else<span class="text-muted">No role</span>@endif</td>
                      <td>@if((int) $u->is_active === 1)<span class="status-pill status-on">Active</span>@else<span class="status-pill status-off">Switched off</span>@endif</td>
                      <td>{{ $u->last_login_at ? \Carbon\Carbon::parse($u->last_login_at)->format('j M Y, g:i a') : 'Never' }}</td>
                      <td>
                        <div class="editDlt">
                          <a href="{{ url('/admin/users/create/'.$u->id) }}" title="Edit"><i class="fa fa-pencil admin-action admin-action-edit" title="Edit"></i><span class="sr-only">Edit</span></a>
                          @if((int) $u->id !== $meId)
                          <a href="javascript:void(0)" onclick="deleteUser({{ $u->id }}, @js($u->name))"><i class="fa fa-trash-o admin-action admin-action-delete" title="Delete"></i><span class="sr-only">Delete</span></a>
                          @endif
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr><td colspan="6"><h5>No users.</h5></td></tr>
                    @endforelse
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@include('Admin::common-file.admin_delete_modal', ['deleteUrl' => url('/admin/users/delete')])
@include('Admin::common-file.footer')
<script type="text/javascript">
function deleteUser(id, name) { openDeleteModal(id, 'Delete the user "' + name + '"? They will no longer be able to sign in.'); }
</script>
