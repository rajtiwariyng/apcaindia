@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
{{-- Roles & permissions (2026-12-07). Data: Admin\AdminRoleController::index(). --}}
<div class="content-wrapper moncord-navigator-main-container">
  <section class="content-header">
    <h1 class="info-box-text">Roles &amp; permissions</h1>
  </section>
  <section class="content">
    <div class="moncord-navigator-container">
      <div class="moncord-navi-main-container mnCreatReports Documents">
        <div class="row">
          <div class="Start_Transaction_container">
            <div class="documentsBox">
              <div class="documentsBoxTopFlex">
                <p class="seo-note" style="margin:0"><i class="fa fa-info-circle"></i> Super Admin always has every permission. Open a role to choose what it can view, add/edit, delete or download.</p>
                <div class="btn" onclick="gotopage('roles/create')">Add role</div>
              </div>
              <div class="documentTable">
                <div class="table-responsive">
                  <table class="table">
                    <thead>
                      <th>Role</th>
                      <th>Description</th>
                      <th>Permissions</th>
                      <th>Users</th>
                      <th>Action</th>
                    </thead>
                    @foreach($roles as $r)
                    @php $isSuper = (int) $r->is_system === 1; @endphp
                    <tr>
                      <td><span class="role-chip{{ $isSuper ? ' role-chip-super' : '' }}">{{ $r->name }}</span></td>
                      <td>{{ $r->description }}</td>
                      <td>{{ $isSuper ? 'All' : $r->perm_count.' of '.$total }}</td>
                      <td>{{ $r->users_count }}</td>
                      <td>
                        <div class="editDlt">
                          <a href="{{ url('/admin/roles/create/'.$r->id) }}" title="{{ $isSuper ? 'View' : 'Edit' }}"><i class="fa {{ $isSuper ? 'fa-eye' : 'fa-pencil' }} admin-action admin-action-edit" title="{{ $isSuper ? 'View' : 'Edit' }}"></i><span class="sr-only">Edit</span></a>
                          @if(! $isSuper)
                          <a href="javascript:void(0)" onclick="openDeleteModal({{ $r->id }}, @js('Delete the role "'.$r->name.'"?'))"><i class="fa fa-trash-o admin-action admin-action-delete" title="Delete"></i><span class="sr-only">Delete</span></a>
                          @endif
                        </div>
                      </td>
                    </tr>
                    @endforeach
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
@include('Admin::common-file.admin_delete_modal', ['deleteUrl' => url('/admin/roles/delete')])
@include('Admin::common-file.footer')
