@extends('layouts.app')
@section('content')
<section class="hero" id="hero">
  <div class="hero-content">
    <h1>GLOBAL CONFERENCE FOR DECARBONIZATION OF ENERGY AND MATERIALS</h1>
    <!-- Keep button element, navigate on click -->
    <button class="hero-btn" onclick="window.location.href='h1.html'">
      Register Now
    </button>

    <div class="hero-logo">
      <img src="{{ asset('storage/image/white_logo_new.png') }}" alt="Conference Logo">
    </div>
  </div>
</section>
<!-- Home Section -->
<section class="home-section">
  <div class="home-content">
    <h1 class="animate-fade">OCTOBER 16 – 19, 2026</h1>
    <h3 class="animate-slide">HYBRID MODE (PHYSICAL / ONLINE)</h3>
    <h2 class="animate-rise">NTU ALUMNI @ ONE NORTH – SINGAPORE</h2>
    <a href=".//File/Abstract-Submission.doc" class="btn animate-pop">Abstract Submission</a>
    <p class="animate-fade">
      <a href="{{  asset('storage/File/Abstract-Submission.doc')}}" class="download-link">Click here to download Abstract Submission</a>
    </p>
  </div>
</section>
<!-- End Home Section -->
<!-- chairs welcome start -->
<section class="chair-section">
<!-- 15 Bubbles -->
  <div class="bubble-1"></div>
  <div class="bubble-2"></div>
  <div class="bubble-3"></div>
  <div class="bubble-4"></div>
  <div class="bubble-5"></div>
  <div class="bubble-6"></div>
  <div class="bubble-7"></div>
  <div class="bubble-8"></div>
  <div class="bubble-9"></div>
  <div class="bubble-10"></div>
  <div class="bubble-11"></div>
  <div class="bubble-12"></div>
  <div class="bubble-13"></div>
  <div class="bubble-14"></div>
  <div class="bubble-15"></div>
  <!-- Water Ripple -->
  <div class="water-ripple"></div>
  <div class="chair-container">
    <div class="chair-text animate-left">
      <h2>Chair’s Welcome</h2>
      <h4>Prof. Seeram Ramakrishna</h4>
      <p>
        Welcome to the Global Conference for Decarbonization of Energy and Materials (GC-DEM 2025).
        For millennia, humans have harnessed knowledge to secure survival, comfort, and prosperity.
        As we progress, it is essential to decarbonize energy and materials to sustain life and
        ensure the well-being of our planet’s ecosystems.
      </p>
      <p>
        GC-DEM provides a platform for sharing innovations, disseminating research, and promoting
        global collaboration to achieve sustainable transformation. Let us work together toward
        shaping a cleaner, smarter, and more equitable future for humanity.
      </p>
    </div>
    <div class="chair-image animate-right">
      <img src="{{  asset('storage/image/img.png') }}" alt="Prof. Seeram Ramakrishna" />
    </div>
  </div>
</section>
<!-- chairs welcome end here -->
<!-- start plenary speaker -->
    <section>
     <div class="container">
        <h1>Plenary Speaker</h1>

        <div class="cards-grid">
            <div class="card">
                <div class="image-container">
                    <img src="{{ asset('storage/image/pl2.png') }}" alt="Prof. Manish Chhowalla" class="speaker-image">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <div class="speaker-name">Prof. Manish Chhowalla</div>
                    <div class="speaker-title">Department of Materials Science and Metallurgy, University of Cambridge, UK</div>
                    <div class="social-icons">
                        <div class="social-icon"><i class="fab fa-linkedin-in"></i></div>
                        <div class="social-icon"><i class="fab fa-twitter"></i></div>
                        <div class="social-icon"><i class="fas fa-envelope"></i></div>
                        <div class="social-icon"><i class="fas fa-globe"></i></div>
                    </div>
                    <div class="badge"><i class="fas fa-award"></i> Keynote Speaker</div>
                </div>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="{{  asset('storage/image/pl3.png') }}" alt="Prof. Ibrahim Dincer" class="speaker-image">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <div class="speaker-name">Prof. Ibrahim Dincer</div>
                    <div class="speaker-title">Ontario Tech University, Canada<br>Automotive, Mechanical and Manufacturing Engineering<br>Faculty of Engineering and Applied Science</div>
                    <div class="social-icons">
                        <div class="social-icon"><i class="fab fa-linkedin-in"></i></div>
                        <div class="social-icon"><i class="fab fa-twitter"></i></div>
                        <div class="social-icon"><i class="fas fa-envelope"></i></div>
                        <div class="social-icon"><i class="fas fa-globe"></i></div>
                    </div>
                    <div class="badge"><i class="fas fa-star"></i> Featured Speaker</div>
                </div>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="{{  asset('storage/image/pl4.png') }}" alt="Prof. Mohini Sain" class="speaker-image">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <div class="speaker-name">Prof. Mohini Sain</div>
                    <div class="speaker-title">Director, Centre for Biocomposites and Biomaterials Processing<br>University of Toronto, Canada</div>
                    <div class="social-icons">
                        <div class="social-icon"><i class="fab fa-linkedin-in"></i></div>
                        <div class="social-icon"><i class="fab fa-twitter"></i></div>
                        <div class="social-icon"><i class="fas fa-envelope"></i></div>
                        <div class="social-icon"><i class="fas fa-globe"></i></div>
                    </div>
                    <div class="badge"><i class="fas fa-certificate"></i> Director</div>
                </div>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="{{ asset('storage/image/pl5.png') }}" alt="Prof. Hongjin Fan" class="speaker-image">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <div class="speaker-name">Prof. Hongjin Fan</div>
                    <div class="speaker-title">School of Chemistry, Chemical Engineering and Biotechnology, Nanyang Technological University, Singapore</div>
                    <div class="social-icons">
                        <div class="social-icon"><i class="fab fa-linkedin-in"></i></div>
                        <div class="social-icon"><i class="fab fa-twitter"></i></div>
                        <div class="social-icon"><i class="fas fa-envelope"></i></div>
                        <div class="social-icon"><i class="fas fa-globe"></i></div>
                    </div>
                    <div class="badge"><i class="fas fa-graduation-cap"></i> Professor</div>
                </div>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="{{ asset('storage/image/pl8.png') }}" alt="Prof. Rajesh Kumar" class="speaker-image">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <div class="speaker-name">Prof. Kanishka Biswas</div>
                    <div class="speaker-title">International Centre of Materials Science (ICMS) Jawaharlal Nehru Centre for Advanced Scientific Research (JNCASR), India</div>
                    <div class="social-icons">
                        <div class="social-icon"><i class="fab fa-linkedin-in"></i></div>
                        <div class="social-icon"><i class="fab fa-twitter"></i></div>
                        <div class="social-icon"><i class="fas fa-envelope"></i></div>
                        <div class="social-icon"><i class="fas fa-globe"></i></div>
                    </div>
                    <div class="badge"><i class="fas fa-medal"></i> Plenary Speaker</div>
                </div>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="{{ asset('storage/image/pl7.png') }}" alt="Prof. Anita Sharma" class="speaker-image">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <div class="speaker-name">Prof. Zafar Said</div>
                    <div class="speaker-title">Department of Mechanical and Aerospace Engineering United Arab Emirates University (UAEU), UAE</div>
                    <div class="social-icons">
                        <div class="social-icon"><i class="fab fa-linkedin-in"></i></div>
                        <div class="social-icon"><i class="fab fa-twitter"></i></div>
                        <div class="social-icon"><i class="fas fa-envelope"></i></div>
                        <div class="social-icon"><i class="fas fa-globe"></i></div>
                    </div>
                    <div class="badge"><i class="fas fa-globe"></i> Environmental Expert</div>
                </div>
            </div>

            <div class="card">
                <div class="image-container">
                    <img src="{{ asset('storage/image/pl6.png') }}" alt="Prof. David Patterson" class="speaker-image">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <div class="speaker-name">Prof. Sanjib Kumar Panda</div>
                    <div class="speaker-title">Department of Electrical and Computer Engineering National University of Singapore</div>
                    <div class="social-icons">
                        <div class="social-icon"><i class="fab fa-linkedin-in"></i></div>
                        <div class="social-icon"><i class="fab fa-twitter"></i></div>
                        <div class="social-icon"><i class="fas fa-envelope"></i></div>
                        <div class="social-icon"><i class="fas fa-globe"></i></div>
                    </div>
                    <div class="badge"><i class="fas fa-trophy"></i> Distinguished Speaker</div>
                </div>
            </div>
        </div>
    </div>
 </section>
@endsection
@section('script')
@endsection
