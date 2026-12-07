@include("Header::header")
{{-- Dynamic since 2026-12-07: items from tbl_news (admin > News). Card link: newsletter -> /newsletter#{slug}; else PDF, else external link, else /news/{slug}. --}}
<section class="blog-banner hero-banner" style="background-image: url('{{ url('/') }}/assets/images/blog/layer_3.jpg')">
      <div class="blue-overlay">
        <img src="{{ url('/') }}/assets/images/apca-pattern.png" alt="">
      </div>
      <div class="container position-relative banner-content inner-banner-content">
          <div class="row align-items-center min-vh-75">
              <div class="col-lg-6">
                  <div class="content-wrapper" data-aos="fade-right">
                      <h1 class="page-h1 faculty-title">NEWS &amp; EVENTS</h1>
                      <p class="faculty-subtitle">APCA India in the news, highlights from our events, and our newsletters.</p>
                  </div>
              </div>
          </div>
      </div>
      <div class="background-letter" id="backgroundLetter">
        <img src="{{ url('/') }}/assets/images/apca-a.png" alt="">
      </div>
    </section>

    <section class="blog-section blog-page news-page py-15">
      <div class="container">
        @if($data['news']->isEmpty())
          <p class="text-center">News will be published here soon.</p>
        @else
          @if($data['newsCategories']->count() > 1)
          <div class="filter-menu mb-5">
            <button class="filter-btn active" data-category="all">All</button>
            @foreach($data['newsCategories'] as $category)
              <button class="filter-btn" data-category="{{ Str::slug($category) }}">{{ $category }}</button>
            @endforeach
          </div>
          @endif

          <div class="row g-4" id="blogGrid">
            @foreach($data['news'] as $item)
              @php
                if ($item->category === 'Newsletter' && ($item->pdf || $item->external_url)) {
                    $link = url('newsletter').'#'.$item->slug; $external = false; $label = 'View newsletter';
                } elseif ($item->pdf) {
                    $link = url('assets/upload/news/pdf/'.rawurlencode($item->pdf)); $external = true; $label = 'View newsletter';
                } elseif ($item->external_url) {
                    $link = $item->external_url; $external = true;
                    $label = str_ends_with(strtolower(parse_url($item->external_url, PHP_URL_PATH) ?? ''), '.pdf') ? 'View newsletter' : 'Read more';
                } else {
                    $link = url('news/'.$item->slug); $external = false; $label = 'Know more';
                }
              @endphp
              <div class="col-lg-4 col-md-6 blog-item" data-category="{{ Str::slug($item->category) }}">
                <div class="blog-card news-card">
                  <div class="blog-image">
                    <a href="{{ $link }}" @if($external) target="_blank" rel="noopener" @endif tabindex="-1" aria-hidden="true">
                    @if($item->image)
                      <img src="{{ url('assets/upload/news/'.rawurlencode($item->image)) }}" alt="{{ $item->img_alt ?: $item->title }}" class="img-fluid" loading="lazy">
                    @else
                      <img src="{{ url('/') }}/assets/images/apca-india-blue.png" alt="" class="img-fluid news-placeholder" loading="lazy">
                    @endif
                    </a>
                  </div>
                  <div class="blog-content">
                    <div class="blog-meta">
                      <span class="date">{{ $item->news_date ? \Carbon\Carbon::parse($item->news_date)->format($item->category === 'Newsletter' ? 'F Y' : 'd F, Y') : '' }}</span>
                      @if($item->source)<span class="news-source">{{ $item->source }}</span>@endif
                    </div>
                    <h3 class="blog-title">{{ $item->title }}</h3>
                    @if($item->short_desc)
                      <p class="blog-excerpt">{{ Str::limit($item->short_desc, 160) }}</p>
                    @endif
                    <div class="blog-categories">
                      <span class="category-tag">#{{ str_replace(' ', '', ucwords($item->category)) }}</span>
                    </div>
                    <a href="{{ $link }}" class="btn btn-primary blue-btn" @if($external) target="_blank" rel="noopener" @endif>{{ $label }}@if($external)<span class="visually-hidden"> (opens in a new tab)</span>@endif</a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>
@include('Home::partners')
@include('Footer::footer')
