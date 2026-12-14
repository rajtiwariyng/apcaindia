@include("Header::header")
<?php $segment = Request::segment(1); ?>
<section class="banner">
      <img src="{{url('/')}}/assets/images/blog/layer_3.jpg" alt="" class="img-fluid" />
    </section>

    <style>
      article[id^="award-"] { scroll-margin-top: 110px; }
      .award-photos img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 6px; }
    </style>
    <section class="py-15">
      <div class="container">
        <h1 class="page-h1 orange mb-10">Awards &amp; Achievements Gallery</h1>
        {{-- Entries: config/achievements.php (copied from the live site's award pages) --}}
        @foreach(config('achievements') as $award)
          <article class="mb-15" id="award-{{ $loop->iteration }}">
            <p class="orange fw-semibold mb-2">{{ $award['date'] }}</p>
            <h2 class="blue fs-3 fw-medium">{{ $award['title'] }}</h2>
            @foreach($award['lines'] as $line)
              <p class="mb-1">{{ $line }}</p>
            @endforeach
            <div class="row g-3 award-photos mt-3">
              @foreach($award['photos'] as $photo)
                <div class="col-6 col-md-4 col-lg-3">
                  <a href="{{ url('/assets/upload/achievements/'.$photo) }}" data-fancybox="gallery" data-caption="{{ $award['title'] }}">
                    <img src="{{ url('/assets/upload/achievements/'.$photo) }}" alt="{{ $award['title'] }}" loading="lazy">
                  </a>
                </div>
              @endforeach
            </div>
          </article>
        @endforeach
      </div>
    </section>

    @include('Home::partners')
@include('Footer::footer')
