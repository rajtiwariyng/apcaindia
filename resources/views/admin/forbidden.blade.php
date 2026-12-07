@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
{{-- Shown by the admin.can middleware (App\Http\Middleware\AuthorizeAdmin) when the role does not allow a page. --}}
<div class="content-wrapper">
    <section class="content">
        <div class="admin-forbidden">
            <i class="fa fa-lock"></i>
            <h1>Not allowed</h1>
            <p>Your role does not give access to this page. If you need it, ask a Super Admin to change your role.</p>
            <a href="{{ url('/admin/dashboard') }}" class="dash-btn"><i class="fa fa-arrow-left"></i> Back to dashboard</a>
        </div>
    </section>
</div>
@include('Admin::common-file.footer')
