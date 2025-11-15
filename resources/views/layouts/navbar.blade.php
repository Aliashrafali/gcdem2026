<!-- Scroll Indicator -->
  <div class="scroll-indicator" id="scrollIndicator"></div>

  <!-- Navbar -->
  <nav class="navbar" id="navbar">
    <div class="nav-container">
      <a href="#home" class="logo">
        <img src="{{  asset('storage/image/white_logo_new.png')}}" alt="GCDM Logo">
      </a>

      <ul class="nav-menu">
        <li class="nav-item"><a href="#home" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="#themes" class="nav-link">Themes</a></li>
        <li class="nav-item">
          <a href="#" class="nav-link">Speaker</a>
          <div class="dropdown">
            <a href="#plenary-speakers" class="dropdown-item">Plenary Speakers</a>
            <a href="#invited-speakers" class="dropdown-item">Invited Speakers</a>
            <a href="#early-career" class="dropdown-item">Early Career Invited Talk</a>
          </div>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">Awards</a>
          <div class="dropdown">
            <a href="#distinguished-young" class="dropdown-item">Distinguished / Young</a>
            <a href="#empowering-women" class="dropdown-item">Empowering Women</a>
            <a href="#industry-excellence" class="dropdown-item">Industry Excellence Award</a>
          </div>
        </li>
        <li class="nav-item"><a href="#publications" class="nav-link">Publications</a></li>
        <li class="nav-item"><a href="#sponsorship" class="nav-link">Sponsorship</a></li>
        <li class="nav-item"><a href="#abstract" class="nav-link">Abstract Submission</a></li>
        <li class="nav-item">
          <a href="#" class="nav-link">More</a>
          <div class="dropdown">
            <a href="#venue" class="dropdown-item">Venue</a>
            <a href="#organizing-committee" class="dropdown-item">Organizing Committee</a>
            <a href="#payment" class="dropdown-item">Payment</a>
          </div>
        </li>
      </ul>

      <div class="nav-actions">
        <button class="cta-btn"onclick="window.location.href='h1.html'">Registration</button>
      </div>

      <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      </button>
    </div>

    <div class="mobile-menu" id="mobileMenu">
      <div class="mobile-menu-content">
        <a href="#home" class="mobile-nav-item">Home</a>
        <a href="#themes" class="mobile-nav-item">Themes</a>
        <a href="#" class="mobile-nav-item">Speaker</a>
        <div class="mobile-sub-items">
          <a href="#plenary-speakers" class="mobile-sub-item">Plenary Speakers</a>
          <a href="#invited-speakers" class="mobile-sub-item">Invited Speakers</a>
          <a href="#early-career" class="mobile-sub-item">Early Career Invited Talk</a>
        </div>
        <a href="#" class="mobile-nav-item">Awards</a>
        <div class="mobile-sub-items">
          <a href="#distinguished-young" class="mobile-sub-item">Distinguished / Young</a>
          <a href="#empowering-women" class="mobile-sub-item">Empowering Women</a>
          <a href="#industry-excellence" class="mobile-sub-item">Industry Excellence Award</a>
        </div>
        <a href="#publications" class="mobile-nav-item">Publications</a>
        <a href="#sponsorship" class="mobile-nav-item">Sponsorship</a>
        <a href="#abstract" class="mobile-nav-item">Abstract Submission</a>
        <a href="#" class="mobile-nav-item">More</a>
        <div class="mobile-sub-items">
          <a href="#venue" class="mobile-sub-item">Venue</a>
          <a href="#organizing-committee" class="mobile-sub-item">Organizing Committee</a>
          <a href="#payment" class="mobile-sub-item">Payment</a>
        </div>
        <button class="cta-btn mobile-cta">Registration</button>
      </div>
    </div>
  </nav>
