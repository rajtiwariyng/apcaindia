@include("Header::header")
{{-- One news item with its own page (no external link / PDF), e.g. an event photo gallery. Since 2026-12-07. --}}
    {{-- Same banner as the blog detail page (the header expects a dark banner under it). --}}
    <section class="blog-banner hero-banner" style="background-image: url('{{ $news->image ? url('assets/upload/news/'.rawurlencode($news->image)) : url('assets/images/blog/layer_3.jpg') }}')"></section>

    <section class="blog-detail-page news-detail-page py-15">
      <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
          <a href="{{ url('news') }}">&larr; All News &amp; Events</a>
        </nav>
        <div class="row">
          <div class="col-lg-8">
            <h1 class="page-h1 blog-detail-title">{{ $news->title }}</h1>
            <div class="d-flex gap-4 align-items-center flex-wrap">
              <p class="news-detail-meta mb-0">
                @if($news->news_date){{ \Carbon\Carbon::parse($news->news_date)->format('d F, Y') }}@endif
                @if($news->source) &middot; {{ $news->source }}@endif
              </p>
              <div class="blog-categories">
                <span class="category-tag">#{{ str_replace(' ', '', ucwords($news->category)) }}</span>
              </div>
            </div>
            @if($news->short_desc)
              <p class="lead mt-4">{{ $news->short_desc }}</p>
            @endif
            @if($news->image && ! str_contains((string) $news->description, $news->image))
              <img src="{{ url('assets/upload/news/'.rawurlencode($news->image)) }}" alt="{{ $news->img_alt ?: $news->title }}" class="img-fluid mt-4">
            @endif
            <div class="blog-detail-description mt-10">
              {!! $news->description !!}
            </div>
          </div>
          <div class="col-lg-4">
            @if($data['latestNews']->isNotEmpty())
            <div class="recent-blogs blog-page mt-10 mt-lg-0">
              <h2 class="h5">Latest News</h2>
              @foreach($data['latestNews'] as $item)
                @php
                  $link = $item->pdf ? url('assets/upload/news/pdf/'.rawurlencode($item->pdf)) : ($item->external_url ?: url('news/'.$item->slug));
                  $external = $item->pdf || $item->external_url;
                @endphp
                <div class="blog-card news-card">
                  <div class="blog-image">
                    @if($item->image)
                      <img src="{{ url('assets/upload/news/'.rawurlencode($item->image)) }}" alt="{{ $item->img_alt ?: $item->title }}" class="img-fluid" loading="lazy">
                    @else
                      <img src="{{ url('/') }}/assets/images/apca-india-blue.png" alt="" class="img-fluid news-placeholder" loading="lazy">
                    @endif
                  </div>
                  <div class="blog-content">
                    <div class="blog-meta">
                      <span class="date">{{ $item->news_date ? \Carbon\Carbon::parse($item->news_date)->format('d F, Y') : '' }}</span>
                      @if($item->source)<span class="news-source">{{ $item->source }}</span>@endif
                    </div>
                    <h3 class="blog-title">{{ Str::limit($item->title, 70) }}</h3>
                    <a href="{{ $link }}" class="btn btn-primary blue-btn" @if($external) target="_blank" rel="noopener" @endif>{{ $external ? 'Read more' : 'Know more' }}</a>
                  </div>
                </div>
              @endforeach
            </div>
            @endif
          </div>
        </div>
      </div>
    </section>

@include('Home::partners')
@include('Footer::footer')
