@include("Header::header-fixed")
{{-- "Page not found" in the site theme (used when APP_DEBUG=false and for abort(404)). --}}
<section class="container py-lg-15 py-10" style="min-height: 50vh;">
    <div class="highlight-card text-center mx-auto" style="max-width: 720px;">
        <p class="orange fw-semibold mb-2">404</p>
        <h1 class="title blue fw-medium mb-5">Page not found</h1>
        <p class="fs-6 mb-8">The page you are looking for does not exist or has moved.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ url('/') }}" class="btn btn-primary see-more-btn blue-btn">Home</a>
            <a href="{{ url('/apca-programs') }}" class="btn btn-primary see-more-btn blue-btn">Courses</a>
            <a href="{{ url('/blog') }}" class="btn btn-primary see-more-btn blue-btn">Blog</a>
            <a href="{{ url('/contact-us') }}" class="btn btn-primary see-more-btn blue-btn">Contact Us</a>
        </div>
    </div>
</section>
@include('Footer::footer')
