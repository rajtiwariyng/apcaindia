@include("Header::header")

    <section class="hero-banner" style="background-image: url('{{ url('/assets/upload/bannervideo/' . $data['banner']->image) }}');">
        @if(!empty($data['banner']->video_path))
            <video width="100%" height="100%" autoplay muted loop playsinline class="video-element" oncanplaythrough="if (this.previousElementSibling) this.previousElementSibling.style.display='none'">
                <source src="{{ url('/assets/upload/bannervideo/' . $data['banner']->video_path) }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        @else
            <div class="blue-overlay">
                <img src="{{ url('/assets/images/apca-pattern.png') }}" alt="">
            </div>
            <div class="container position-relative banner-content inner-banner-content">
                <div class="row align-items-center min-vh-75">
                    <div class="col-lg-6">
                        <div class="content-wrapper" data-aos="fade-right">
                            <h1 class="page-h1 faculty-title">Contact Us</h1>
                            <p class="faculty-subtitle">Learn from a highly experienced culinary team, in state-of-the-art facilities at India</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="background-letter" id="backgroundLetter">
                <img src="{{ url('/assets/images/apca-a.png') }}" alt="">
            </div>
        @endif
    </section>

    
    <section class="contact-us py-lg-15 py-10">
      <div class="container">
        <!-- Header -->
        <h2 class="appointment-title mb-8">APPOINTMENT WITH COUNSELLOR</h2>
        
        <!-- Description -->
        <!-- <p class="description-text mb-5">Enter details:</p> -->

        <!-- Form -->
        
        @include("Footer::apform")

        <!-- Centers Section -->
        <div class="row g-4 pt-md-15">
          <!-- First Card -->
            <div class="col-md-4">
            <div class="contact-box center-card left">
            <div class="card-image">
              <img src="{{url('/')}}/assets/images/box-img.png" alt="">
            </div>
            <div class="contact-info">
                <h3 class="text-center mb-4">Gurgaon Campus</h3>
                <div class="info-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>Plot No. 37-38, Udyog Vihar Phase IV, Gurgaon, Haryana</div>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-mobile-screen"></i>
                    <div>+91-844 844 9002</div>
                </div>
                <div class="info-item">
                    <i class="fa-regular fa-envelope"></i>
                    <div>info@apcaindia.com</div>
                </div>
            </div>
            </div>
            </div>

            <div class="col-md-4">
            <div class="contact-box center-card right">
              <div class="card-image">
                <img src="{{url('/')}}/assets/images/box-img.png" alt="">
              </div>
              <div class="contact-info">
                  <h3 class="text-center mb-4">Mumbai Campus</h3>
                  <div class="info-item">
                      <i class="fa-solid fa-location-dot"></i>
                      <div>A Wing, Ground & First Floor, Litolier Chambers, Adjacent to Marol Metro Station, Andheri East, Mumbai</div>
                  </div>
                  <div class="info-item">
                      <i class="fa-solid fa-mobile-screen"></i>
                      <div>+91-844 844 9002</div>
                  </div>
                  <div class="info-item">
                      <i class="fa-regular fa-envelope"></i>
                      <div>info@apcaindia.com</div>
                  </div>
              </div>
            </div>
            </div>

            <div class="col-md-4">
            <div class="contact-box center-card left">
            <div class="card-image">
              <img src="{{url('/')}}/assets/images/box-img.png" alt="">
            </div>
            <div class="contact-info">
                <h3 class="text-center mb-4">Bangluru Campus</h3>
                <div class="info-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>No. 18/2A, Khata No 629/1, Ambalipura, Bellandur Gate, Sarjapur Main Road, Bengaluru East, Karnataka-560102</div>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-mobile-screen"></i>
                    <div>+91-844 844 9002</div>
                </div>
                <div class="info-item">
                    <i class="fa-regular fa-envelope"></i>
                    <div>info@apcaindia.com</div>
                </div>
            </div>
            </div>
            </div>

            <div class="col-md-4">
            <div class="contact-box center-card right">
            <div class="card-image">
              <img src="{{url('/')}}/assets/images/box-img.png" alt="">
            </div>
            <div class="contact-info">
                <h3 class="text-center mb-4">Indonesia Campus</h3>
                <div class="info-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>The Flavor Bliss, Unit FB2 No. 19-20, Jl. Alam Sutera Boulevard, Pakulonan, Serpong Utara, Tangerang Selatan, Banten, 15325, Indonesia.</div>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-mobile-screen"></i>
                    <div>+6221-2531 9064</div>
                </div>
                <div class="info-item">
                    <i class="fa-regular fa-envelope"></i>
                    <div>info@apcaindonesia.com</div>
                </div>
            </div>
            </div>
            </div>

            <div class="col-md-4">
            <div class="contact-box center-card left">
            <div class="card-image">
            <img src="{{url('/')}}/assets/images/box-img.png" alt="">
            </div>
            <div class="contact-info">
              <h3 class="text-center mb-4">Phillipines Campus</h3>
              <div class="info-item">
                  <i class="fa-solid fa-location-dot"></i>
                  <div>Treston International College, University Parkway District, 32nd St. corner C-5 Road, Bonifacio Global City, Taguig, Philippines</div>
              </div>
              <div class="info-item">
                  <i class="fa-solid fa-mobile-screen"></i>
                  <div>+63995 620 1822</div>
              </div>
              <div class="info-item">
                  <i class="fa-regular fa-envelope"></i>
                  <div>info@apcaphilippines.com</div>
              </div>
            </div>
            </div>
            </div>
            <div class="col-md-4">
            <div class="contact-box center-card left">
              <div class="card-image">
                <img src="{{url('/')}}/assets/images/box-img.png" alt="">
              </div>
              <div class="contact-info">
                  <h3 class="text-center mb-4">Malaysia Campus</h3>
                  <div class="info-item">
                      <i class="fa-solid fa-location-dot"></i>
                      <div>No. 16, Jalan 51A/223, 46100, Petaling Jaya, Malaysia</div>
                  </div>
                  <div class="info-item">
                      <i class="fa-solid fa-mobile-screen"></i>
                      <div>+603-79603846/45</div>
                  </div>
                  <div class="info-item">
                      <i class="fa-regular fa-envelope"></i>
                      <div>info@apcamalaysia.com</div>
                  </div>
              </div>
            </div>
            </div>
            </div>
    
      </div>
    </section>

@include('Home::partners')
    @include('Footer::footer')
