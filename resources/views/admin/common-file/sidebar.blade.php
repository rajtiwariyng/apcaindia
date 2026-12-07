@php
    // Admin sidebar (rebuilt 2026-12-07): grouped sections instead of one flat list + 3 dropdowns,
    // plain names, one icon per item, and the highlight also on the add/edit pages of each module
    // ("match" = request()->is() patterns). Same links as before. Styles: admin_assets/css/custom.css.
    $sidebarNewEnquiries = \Illuminate\Support\Facades\DB::table('contactus')
        ->where('created_at', '>=', now()->subDays(\App\Http\Controllers\Admin\ContactEnquiryController::NEW_DAYS))->count();

    $sidebarSections = [
        '' => [
            ['Dashboard', 'fa-tachometer', '/admin/dashboard', ['admin/dashboard']],
            ['Enquiries / Leads', 'fa-envelope', '/admin/contactus', ['admin/contactus*', 'admin/contact-download*'], $sidebarNewEnquiries],
        ],
        'Home page' => [
            ['Home Slider', 'fa-image', '/admin/homeslider/listing', ['admin/homeslider/*']],
            ['Slider Content', 'fa-align-left', '/admin/homeslidercontent/create/236846c98e2b9d8', ['admin/homeslidercontent*']],
            ['Home Programs', 'fa-th-large', '/admin/homeprogram/listing', ['admin/homeprogram*']],
            ['Banners / Videos', 'fa-film', '/admin/bannervideo/listing', ['admin/bannervideo*']],
            ['Student Section', 'fa-users', '/admin/studentsection/listing', ['admin/studentsection*']],
        ],
        'Content' => [
            ['Blogs', 'fa-pencil-square-o', '/admin/blog/bloglisting', ['admin/blog/*']],
            ['Blog Categories', 'fa-tags', '/admin/blogcategory/listing', ['admin/blogcategory*']],
            ['News & Events', 'fa-newspaper-o', '/admin/news/listing', ['admin/news/*']],
            ['Gallery', 'fa-picture-o', '/admin/gallery/listing', ['admin/gallery*']],
            ['FAQs', 'fa-question-circle', '/admin/faqs/listing', ['admin/faqs*']],
            ['Pages', 'fa-file-text-o', '/admin/pages/listing', ['admin/pages*']],
        ],
        'Courses' => [
            ['Course Pages', 'fa-book', '/admin/coursepage/listing', ['admin/coursepage*']],
            ['Program Flyers', 'fa-file-pdf-o', '/admin/pdf/listing', ['admin/pdf*']],
            ['Intake Calendar', 'fa-calendar', '/admin/intakecalender/create/6855370d70414', ['admin/intakecalender*']],
        ],
        'People & partners' => [
            ['Chef Educators', 'fa-cutlery', '/admin/chefeducators/listing', ['admin/chefeducators*']],
            ['Alumni', 'fa-graduation-cap', '/admin/alumni/listing', ['admin/alumni*']],
            ['Testimonials', 'fa-quote-left', '/admin/testimonial/listing', ['admin/testimonial*']],
            ['Placement Partners', 'fa-handshake-o', '/admin/placementpartners/listing', ['admin/placementpartners*']],
            ['Supporting Brands', 'fa-building-o', '/admin/supportingbrands/listing', ['admin/supportingbrands*']],
        ],
        'International' => [
            ['International Programs', 'fa-globe', '/admin/intprogram/listing', ['admin/intprogram/*']],
            ['International Content', 'fa-align-left', '/admin/intcontent/create/4168554f2f3d787', ['admin/intcontent*']],
            ['Program Pages', 'fa-files-o', '/admin/intprogrampage/listing', ['admin/intprogrampage*']],
        ],
        'Settings' => [
            ['SEO (titles & descriptions)', 'fa-search', '/admin/seo/listing', ['admin/seo*']],
            ['Users', 'fa-user', '/admin/users/listing', ['admin/users*']],
            ['Roles & permissions', 'fa-lock', '/admin/roles/listing', ['admin/roles*']],
        ],
    ];

    // Roles (2026-12-07): only the modules this admin may open; empty sections disappear.
    foreach ($sidebarSections as $sectionKey => $sectionItems) {
        $sidebarSections[$sectionKey] = array_values(array_filter($sectionItems, function ($item) {
            $perm = \App\Support\AdminAccess::permissionForPath($item[2]);
            return $perm === null ? \App\Support\AdminAccess::isSuperAdmin() : \App\Support\AdminAccess::can($perm);
        }));
        if (! $sidebarSections[$sectionKey]) {
            unset($sidebarSections[$sectionKey]);
        }
    }
@endphp
<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu admin-sidebar">
            @foreach($sidebarSections as $sectionTitle => $items)
                @if($sectionTitle !== '')
                    <li class="header">{{ $sectionTitle }}</li>
                @endif
                @foreach($items as $item)
                    @php [$label, $icon, $href, $match] = $item; $badge = $item[4] ?? 0; @endphp
                    <li class="{{ request()->is(...$match) ? 'active' : '' }}">
                        <a href="{{ url($href) }}" title="{{ $label }}">
                            <i class="fa {{ $icon }}"></i> <span>{{ $label }}</span>
                            @if($badge > 0)
                                <span class="pull-right-container"><span class="sidebar-badge pull-right">{{ $badge }}</span></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            @endforeach
        </ul>
    </section>
</aside>
