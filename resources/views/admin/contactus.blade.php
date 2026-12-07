@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
@php
  // Enquiries / leads (table contactus = every site form). Filters since 2026-12-07; the download uses the same filters.
  $pagetitle = 'Enquiries / Leads';
  $query = array_filter($filters, fn ($v) => $v !== '');
@endphp
<style type="text/css">
  .enquiry-filters { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; margin-bottom: 18px; }
  .enquiry-filters .form-group { margin: 0; }
  .enquiry-filters label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 4px; color: #555; }
  .ILBody .content .enquiry-filters .form-control { height: 40px; min-width: 140px; }
  .ILBody .content .enquiry-filters .enquiry-search { min-width: 230px; }
  .ILBody .content .enquiry-filters select.form-control { width: 230px; }
  .ILBody .content-wrapper .enquiry-filters .btn { height: 40px; display: inline-flex; align-items: center; gap: 6px; }
  .ILBody .content-wrapper .enquiry-filters .btn-reset { background: #fff; border: 1px solid #dfe3ee; color: #5a6072; }
  /* 9 columns: tighter cells and dates on one line */
  .ILBody .content .enquiry-table > thead > tr > th, .ILBody .content .enquiry-table > tbody > tr > td { padding: 11px 10px; font-size: 13px; }
  .ILBody .content .enquiry-table td:nth-child(5), .ILBody .content .enquiry-table td:last-child { white-space: nowrap; color: #5a6072; }
  .enquiry-summary { margin-bottom: 12px; color: #555; }
  .enquiry-summary .label { font-size: 12px; }
  .badge-new { background: #ff671d; color: #fff; font-size: 11px; padding: 2px 7px; border-radius: 10px; margin-left: 6px; }
</style>
<div class="content-wrapper moncord-navigator-main-container">
  <section class="content-header">
    <h1 class="info-box-text">{{ $pagetitle }}
      <small>All site forms</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="{{ url('/admin/dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
      <li class="active">{{ $pagetitle }}</li>
    </ol>
  </section>
  <section class="content">
    <div class="moncord-navigator-container">
        <div class="moncord-navi-main-container mnCreatReports Documents">
          <div class="row">
            <div class="Start_Transaction_container">
              <div class="documentsBox">
                <form method="GET" action="{{ url('/admin/contactus') }}" class="enquiry-filters">
                  <div class="form-group">
                    <label for="search">Search</label>
                    <input class="form-control enquiry-search" id="search" name="search" type="text" value="{{ $filters['search'] }}" placeholder="Name, email, phone or question" autocomplete="off">
                  </div>
                  <div class="form-group">
                    <label for="form">Form / page</label>
                    <select class="form-control" id="form" name="form">
                      <option value="">All forms</option>
                      @foreach($forms as $f)
                        <option value="{{ $f->page_name }}" @selected($filters['form'] === $f->page_name)>{{ $f->page_name }} ({{ $f->total }})</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="from">From</label>
                    <input class="form-control" id="from" name="from" type="date" value="{{ $filters['from'] }}">
                  </div>
                  <div class="form-group">
                    <label for="to">To</label>
                    <input class="form-control" id="to" name="to" type="date" value="{{ $filters['to'] }}">
                  </div>
                  <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                  @if($query)
                    <a href="{{ url('/admin/contactus') }}" class="btn btn-reset">Reset</a>
                  @endif
                  <a href="{{ url('/admin/contact-download').($query ? '?'.http_build_query($query) : '') }}" class="btn btn-success" style="margin-left:auto"><i class="fa fa-download"></i> Download{{ $query ? ' filtered' : '' }} ({{ $bannerifo->total() }})</a>
                </form>

                <p class="enquiry-summary">
                  Showing <strong>{{ $bannerifo->total() }}</strong> of {{ $allCount }} enquiries
                  · <span class="badge-new" style="margin-left:0">New</span> {{ $newCount }} in the last {{ \App\Http\Controllers\Admin\ContactEnquiryController::NEW_DAYS }} days
                </p>

                <div class="documentTable" id="content">
                  @include('Admin::ajaxcontact')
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
