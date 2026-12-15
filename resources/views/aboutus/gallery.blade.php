@include("Header::header")
<section class="blog-banner hero-banner" style="background-image: url('{{ url('/assets/upload/bannervideo/' . $data['banner']->image) }}');">
        @if(!empty($data['banner']->video_path))
            <video width="100%" height="100%" autoplay muted loop playsinline class="video-element" oncanplaythrough="if (this.previousElementSibling) this.previousElementSibling.style.display='none'">
                <source src="{{ url('/assets/upload/bannervideo/' . $data['banner']->video_path) }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        @else
      <div class="blue-overlay">
        <img src="{{url('/')}}/assets/images/apca-pattern.png" alt="">
      </div>
      <div class="container position-relative banner-content inner-banner-content">
          <div class="row align-items-center min-vh-75">
              <div class="col-lg-6">
                  <div class="content-wrapper" data-aos="fade-right">
                      <h1 class="page-h1 faculty-title">Candid Moments of chefs in action</h1>
                      <p class="faculty-subtitle">Capture candid shots of chefs during service, showcasing their skills and passion in the kitchen.</p>
                  </div>
              </div>
          </div>
      </div>
      <div class="background-letter" id="backgroundLetter">
        <img src="{{url('/')}}/assets/images/apca-a.png" alt="">
      </div>
      @endif
    </section>

    <section class="py-12">
      <div class="container px-10">
        <div class="filter-buttons ">
          <button class="filter-btn active" data-category="all">ALL</button>
          <button class="filter-btn" data-category="culinary">CULINARY</button>
          <button class="filter-btn" data-category="pastery">PASTRY</button>
          <button class="filter-btn" data-category="events">EVENT</button>
          @if(count($data['videos']) > 0)
          <button class="filter-btn" data-category="videos">VIDEOS</button>
          @endif
        </div>
  
         <!-- Gallery -->
        <main class="achivement-gallery pt-md-10">
          @foreach($data['gallery'] as $item)
            <div class="item" data-category="{{ strtolower($item->category) }}">
                <a href="{{ url('assets/upload/photogallery/' . $item->image) }}" data-fancybox="gallery">
                    <img class="img" src="{{ url('assets/upload/photogallery/' . $item->image) }}" alt="{{ $item->title ?? 'Gallery image' }}">
                </a>
                <div class="caption">
                    <p>{{ $item->caption ?? 'No caption provided.' }}</p>
                </div>
            </div>
            @endforeach
        </main>

        @if(count($data['videos']) > 0)
        <!-- Videos tab: YouTube videos from Admin > Gallery (category "Videos") -->
        <div class="row g-5" id="videoGallery" style="display:none">
          @foreach($data['videos'] as $video)
          <div class="col-md-4 col-sm-6">
            <a href="https://www.youtube-nocookie.com/embed/{{ $video->videourl }}?autoplay=1" data-fancybox="videos" data-type="iframe" class="video-card" aria-label="Play video: {{ $video->caption }}">
              <img src="https://img.youtube.com/vi/{{ $video->videourl }}/hqdefault.jpg" alt="{{ $video->caption }}" loading="lazy">
              <span class="video-play" aria-hidden="true"></span>
            </a>
            <p class="video-caption">{{ $video->caption }}</p>
          </div>
          @endforeach
          <div class="col-12 text-center">
            <a href="https://www.youtube.com/channel/UC0clnyOhgPGIYMmVgI8dN8Q" target="_blank" rel="noopener" class="btn btn-primary see-more-btn blue-btn">View more on YouTube</a>
          </div>
        </div>
        <style>
          .video-card { position: relative; display: block; aspect-ratio: 16 / 9; overflow: hidden; background: #000; }
          .video-card img { width: 100%; height: 100%; object-fit: cover; display: block; }
          .video-play { position: absolute; top: 50%; left: 50%; width: 64px; height: 64px; margin: -32px 0 0 -32px; border-radius: 50%; background: rgba(17, 31, 144, .85); }
          .video-play::after { content: ""; position: absolute; top: 20px; left: 26px; border-style: solid; border-width: 12px 0 12px 19px; border-color: transparent transparent transparent #fff; }
          .video-card:hover .video-play { background: #ff671d; }
          .video-caption { margin: 10px 0 0; font-size: 15px; }
        </style>
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            var videos = document.getElementById('videoGallery');
            document.querySelectorAll('.filter-btn').forEach(function (btn) {
              btn.addEventListener('click', function () {
                videos.style.display = this.getAttribute('data-category') === 'videos' ? 'flex' : 'none';
              });
            });
            if (window.Fancybox) { Fancybox.bind('[data-fancybox=videos]', {}); }
          });
        </script>
        @endif
      </div>
    </section>

@include('Home::partners')
@include('Footer::footer')