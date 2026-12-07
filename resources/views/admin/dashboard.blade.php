@include('Admin::common-file.header')
@include('Admin::common-file.sidebar')
@php
    // Dashboard (rebuilt 2026-12-07): leads first, visits, quick actions, recent enquiries, top pages, content counts.
    // Data: Admin\AuthController::dashboard(). No external chart library (the old Chart.js bar chart came from a CDN
    // and put unrelated counts on one scale).
    $adminName = session('sessionadmin')['name'] ?? '';
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $viewsChange = $viewsPrev30 > 0 ? round(($views30 - $viewsPrev30) / $viewsPrev30 * 100) : null;
    $weekMax = max(1, $enquiryWeeks->max('count'));
    $pageMax = max(1, optional($topPages->first())->count ?? 1);
    // Roles: enquiry numbers and names only with enquiries.view; quick actions and tiles per module permission.
    $canLeads = \App\Support\AdminAccess::can('enquiries.view');
    $can = fn ($href) => \App\Support\AdminAccess::can(\App\Support\AdminAccess::permissionForPath($href) ?? 'users.edit');
    $content = [
        ['Blogs', $blogsCount, 'fa-pencil-square-o', '/admin/blog/bloglisting'],
        ['News & Events', $newsCount, 'fa-newspaper-o', '/admin/news/listing'],
        ['Testimonials', $testimonial, 'fa-quote-left', '/admin/testimonial/listing'],
        ['Chef Educators', $chefeducators, 'fa-cutlery', '/admin/chefeducators/listing'],
        ['Alumni', $alumni, 'fa-graduation-cap', '/admin/alumni/listing'],
        ['Placement Partners', $placementpartners, 'fa-handshake-o', '/admin/placementpartners/listing'],
        ['Supporting Brands', $supportingbrands, 'fa-building-o', '/admin/supportingbrands/listing'],
        ['International Programs', $intprogram, 'fa-globe', '/admin/intprogram/listing'],
    ];
@endphp
<div class="content-wrapper">
    <section class="content-header dash-head">
        <div>
            <h1 class="info-box-text">{{ $greeting }}{{ $adminName !== '' ? ', '.$adminName : '' }}</h1>
            <p class="dash-date">{{ now()->format('l, j F Y') }}</p>
        </div>
        <div class="dash-actions">
            @if($can('/admin/blog/createnewblog'))<a href="{{ url('/admin/blog/createnewblog') }}" class="dash-btn"><i class="fa fa-plus"></i> Add Blog</a>@endif
            @if($can('/admin/news/create'))<a href="{{ url('/admin/news/create') }}" class="dash-btn"><i class="fa fa-plus"></i> Add News</a>@endif
            @if($can('/admin/seo/listing'))<a href="{{ url('/admin/seo/listing') }}" class="dash-btn dash-btn-ghost"><i class="fa fa-search"></i> SEO</a>@endif
        </div>
    </section>

    <section class="content dash">
        {{-- Key numbers --}}
        <div class="dash-kpis{{ $canLeads ? '' : ' dash-kpis-single' }}">
            @if($canLeads)
            <a href="{{ url('/admin/contactus') }}" class="dash-kpi dash-kpi-accent">
                <span class="dash-kpi-label">New enquiries <small>last {{ \App\Http\Controllers\Admin\ContactEnquiryController::NEW_DAYS }} days</small></span>
                <span class="dash-kpi-value">{{ number_format($enquiriesNew) }}</span>
                <span class="dash-kpi-foot">Open Enquiries <i class="fa fa-arrow-right"></i></span>
            </a>
            <a href="{{ url('/admin/contactus') }}?from={{ now()->startOfMonth()->format('Y-m-d') }}" class="dash-kpi">
                <span class="dash-kpi-label">Enquiries this month</span>
                <span class="dash-kpi-value">{{ number_format($enquiriesMonth) }}</span>
                <span class="dash-kpi-foot">{{ now()->format('F Y') }}</span>
            </a>
            <a href="{{ url('/admin/contactus') }}" class="dash-kpi">
                <span class="dash-kpi-label">All enquiries</span>
                <span class="dash-kpi-value">{{ number_format($contactus) }}</span>
                <span class="dash-kpi-foot">Every site form</span>
            </a>
            @endif
            <div class="dash-kpi">
                <span class="dash-kpi-label">Site visits <small>last 30 days</small></span>
                <span class="dash-kpi-value">{{ number_format($views30) }}</span>
                <span class="dash-kpi-foot">
                    @if($viewsChange === null) &nbsp;
                    @elseif($viewsChange >= 0)<span class="dash-up"><i class="fa fa-caret-up"></i> {{ $viewsChange }}%</span> vs previous 30 days
                    @else<span class="dash-down"><i class="fa fa-caret-down"></i> {{ abs($viewsChange) }}%</span> vs previous 30 days
                    @endif
                </span>
            </div>
        </div>

        @if($canLeads)
        <div class="dash-grid">
            {{-- Enquiries trend --}}
            <div class="dash-card">
                <div class="dash-card-head"><h3>Enquiries per week</h3><span>last 8 weeks</span></div>
                <div class="dash-bars">
                    @foreach($enquiryWeeks as $w)
                        <div class="dash-bar" title="{{ $w['count'] }} enquiries, week of {{ $w['label'] }}">
                            <span class="dash-bar-num">{{ $w['count'] }}</span>
                            <span class="dash-bar-fill" style="height: {{ max(3, round($w['count'] / $weekMax * 100)) }}%"></span>
                            <span class="dash-bar-label">{{ $w['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Latest enquiries --}}
            <div class="dash-card">
                <div class="dash-card-head"><h3>Latest enquiries</h3><a href="{{ url('/admin/contactus') }}">View all</a></div>
                @forelse($recentEnquiries as $e)
                    <div class="dash-row">
                        <span class="dash-avatar">{{ strtoupper(mb_substr(trim($e->full_name) ?: '?', 0, 1)) }}</span>
                        <span class="dash-row-main">
                            <strong>{{ $e->full_name }}</strong>
                            <small>{{ $e->program ?: $e->page_name }}</small>
                        </span>
                        <span class="dash-row-side">{{ \Carbon\Carbon::parse($e->created_at)->diffForHumans(null, true) }} ago</span>
                    </div>
                @empty
                    <p class="dash-empty">No enquiries yet.</p>
                @endforelse
            </div>
        </div>
        @endif

        <div class="dash-grid">
            {{-- Top pages --}}
            <div class="dash-card">
                <div class="dash-card-head"><h3>Top pages</h3><span>last 30 days</span></div>
                @forelse($topPages as $page)
                    <div class="dash-page">
                        <div class="dash-page-line">
                            <a href="{{ url($page->url) }}" target="_blank" rel="noopener">{{ $page->friendly_name }}</a>
                            <span>{{ number_format($page->count) }}</span>
                        </div>
                        <div class="dash-page-track"><span style="width: {{ round($page->count / $pageMax * 100) }}%"></span></div>
                    </div>
                @empty
                    <p class="dash-empty">No page views in the last 30 days.</p>
                @endforelse
            </div>

            {{-- Content --}}
            <div class="dash-card">
                <div class="dash-card-head"><h3>Website content</h3><span>published</span></div>
                <div class="dash-tiles">
                    @foreach($content as [$label, $count, $icon, $href])
                        @php $tileTag = $can($href) ? 'a' : 'div'; @endphp
                        <{{ $tileTag }} @if($tileTag === 'a') href="{{ url($href) }}" @endif class="dash-tile">
                            <i class="fa {{ $icon }}"></i>
                            <span class="dash-tile-num">{{ number_format($count) }}</span>
                            <span class="dash-tile-label">{{ $label }}</span>
                        </{{ $tileTag }}>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>

@include('Admin::common-file.footer')
