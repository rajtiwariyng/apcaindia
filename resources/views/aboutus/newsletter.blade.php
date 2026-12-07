@include("Header::header")
{{-- Newsletter page (2026-12-07), laid out like the live newsletter.html: one section per issue with the PDF inline.
     Items: tbl_news rows with category "Newsletter" (admin > News; PDF upload or a link to the PDF). --}}
<section class="blog-banner hero-banner" style="background-image: url('{{ url('/') }}/assets/images/blog/layer_3.jpg')">
      <div class="blue-overlay">
        <img src="{{ url('/') }}/assets/images/apca-pattern.png" alt="">
      </div>
      <div class="container position-relative banner-content inner-banner-content">
          <div class="row align-items-center min-vh-75">
              <div class="col-lg-6">
                  <div class="content-wrapper" data-aos="fade-right">
                      <h1 class="page-h1 faculty-title">NEWSLETTER</h1>
                      <p class="faculty-subtitle">Stories, achievements and updates from APCA India.</p>
                  </div>
              </div>
          </div>
      </div>
      <div class="background-letter" id="backgroundLetter">
        <img src="{{ url('/') }}/assets/images/apca-a.png" alt="">
      </div>
    </section>

    <section class="newsletter-page py-15">
      <div class="container">
        <p class="mb-5"><a href="{{ url('/news') }}">&larr; All news &amp; events</a></p>
        @forelse($data['newsletters'] as $item)
          @php $issue = $item->news_date ? \Carbon\Carbon::parse($item->news_date)->format('F Y') : $item->title; @endphp
          <div class="newsletter-issue" id="{{ $item->slug }}">
            <h2 class="newsletter-heading">{{ $issue }}</h2>
            <iframe class="newsletter-viewer" src="{{ $item->pdf_url }}#navpanes=0&view=FitH" title="{{ $item->title }}" loading="lazy"></iframe>
            <div class="newsletter-actions">
              <a href="{{ $item->pdf_url }}" class="btn btn-primary blue-btn" target="_blank" rel="noopener">Open / download PDF<span class="visually-hidden"> – {{ $item->title }} (opens in a new tab)</span></a>
            </div>
          </div>
        @empty
          <p class="text-center">Newsletters will be published here soon.</p>
        @endforelse
      </div>
    </section>
@include('Home::partners')
@include('Footer::footer')
