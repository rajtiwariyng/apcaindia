@include("Header::header")
<?php $segment = Request::segment(1); ?>
<section class="achievment-banner hero-banner" style="background-image: url('./assets/images/achivements/rectangle_1.png')">
      <div class="blue-overlay">
        <img src="{{url('/')}}/assets/images/apca-pattern.png" alt="">
      </div>
      <div class="container position-relative">
          <div class="row align-items-center min-vh-75">
              <div class="col-lg-6">
                  <div class="content-wrapper" data-aos="fade-right">
                      <h1 class="page-h1 faculty-title">THE HERITAGE OF BAKING.. REVERED BY US</h1>
                      <p class="faculty-subtitle">Learn from a highly experienced culinary team, in state-of-the-art facilities in India.</p>
                  </div>
              </div>
          </div>
      </div>
      <div class="background-letter" id="backgroundLetter">
        <img src="{{url('/')}}/assets/images/apca-a.png" alt="">
      </div>
    </section>
    <style>
      .award-row .image-fullwidth { width: 100%; height: auto; max-height: 560px; object-fit: contain; }
    </style>
    <section>
      <div class="container-fluid py-15">
        {{-- Entries: config/achievements.php (same data as /achivements-gallery) --}}
        @foreach(config('achievements') as $award)
          <div class="row g-4 pb-10 award-row align-items-center {{ $loop->even ? 'flex-md-row-reverse' : '' }}">
            <div class="col-md-6 order-2 order-md-1 ps-md-15 pe-10">
              <div class="highlight-card">
                <span class="tag">{{ $award['date'] }}</span>
                <h2 class="orange faqUnderline">{{ $award['title'] }}</h2>
                @foreach($award['lines'] as $line)
                  <p class="mb-2">{{ $line }}</p>
                @endforeach
                @if(count($award['photos']) > 1)
                  <a href="{{ url('achivements-gallery') }}#award-{{ $loop->iteration }}" class="btn blue-btn mt-3">VIEW HIGHLIGHTS</a>
                @endif
              </div>
            </div>
            <div class="col-md-6 order-1 order-md-2 p-0">
              <img src="{{ url('/assets/upload/achievements/'.$award['photos'][0]) }}" alt="{{ $award['title'] }}" class="img-fluid image-fullwidth" loading="lazy">
            </div>
          </div>
        @endforeach
      </div>
    </section>

    @include('Home::partners')
@include('Footer::footer')