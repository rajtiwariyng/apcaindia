@include("Header::header-fixed")
{{-- Industrial Visit & Educational Tour. Text and photos from the live page apcaindia.com/pastry-culinary-institute.html (2026-12-07). --}}
@php
    $photos = ['img_0471.jpg', 'img_0473.jpg', 'img_0474.jpg', 'img_0475.jpg', 'img_2158.jpg', 'img_2689.jpg', 'img_2711.jpg',
               '1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg', '6.jpg', '7.jpg', '8.jpg', '9.jpg', '10.jpg',
               '11.jpg', '12.jpg', '13.jpg', '14.jpg', '15.jpg', '16.jpg', '17.jpg', '18.jpg', '19.jpg'];
@endphp

<style>
.iv-gallery img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block; }
</style>

<section class="course-banner hero-banner" style="background-image: url('{{ url('/') }}/assets/images/industrial-visit/img_2689.jpg');">
      <div class="blue-overlay">
        <img src="{{url('/')}}/assets/images/apca-pattern.png" alt="">
      </div>
      <div class="container position-relative banner-content">
          <div class="row align-items-center min-vh-75">
              <div class="col-lg-9">
                  <div class="content-wrapper" data-aos="fade-right">
                      <div class="banner-title-container">
                        <h1 class="faculty-title">Industrial Visit</h1>
                      </div>
                      <div class="text-white">
                        <p>Hands-on exposure to professional kitchens and the food industry for APCA culinary students.</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
</section>

<section class="container py-lg-15 py-10">
    <div class="highlight-card">
        <h2 class="title orange fw-medium">Industrial Visit &amp; Educational Tour</h2>
        <div class="fs-6">
            <p>The academy offers industrial visits to students enrolled in culinary arts courses in India. These visits provide hands-on learning experiences that help students gain practical knowledge about the food industry and understand the day-to-day operations of professional kitchens. This invaluable exposure to real-world settings helps to supplement the theoretical knowledge gained in the classroom and prepares students for successful careers in the culinary arts. By participating in industrial visits, students can meet industry professionals, observe their techniques, and ask questions to further their understanding of the culinary arts.</p>
        </div>
    </div>
</section>

<section class="courses-section py-lg-15 py-10 iv-gallery">
    <div class="container">
        <h2 class="title orange mb-5 fw-medium">Gallery</h2>
        <div class="row g-4 mt-5">
            @foreach($photos as $i => $photo)
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="{{ url('/') }}/assets/images/industrial-visit/{{ $photo }}" data-fancybox="gallery">
                        <img src="{{ url('/') }}/assets/images/industrial-visit/{{ $photo }}" alt="APCA industrial visit photo {{ $i + 1 }}" loading="lazy">
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('Home::partners')
@include('Footer::footer')
