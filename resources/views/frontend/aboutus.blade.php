@extends('frontend.layout.main')
@section('content')
<!-- ===== BANNER IMAGE START ===== -->
<section class="page-banner">
  <img src="images/about-us.png" alt="About Us Banner">
</section>
<!-- ===== BANNER IMAGE END ===== -->

<!-- ===== ABOUT SECTION ===== -->
<section class="about-section">

  <div class="about-container">

    <!-- LEFT TEXT -->
    <div class="about-left">

      <div class="about-tag">
        About Our Company
        <span class="tag-line"></span>
      </div>

      <h2>
        Empowering Businesses<br>
        Through Smart<br>
        Technology and Ethical<br>
        Strategy
      </h2>

      <p>
        At Vedhunt InfoTech, we believe technology 
        isn’t just about code — it’s about creating meaningful impact.
      </p>

      <p>
        We are a next-generation IT, Digital Marketing, and 
        Automation solutions company helping businesses streamline operations, 
        boost digital presence, and accelerate growth through intelligent, ethical, and scalable solutions.
      </p>

      <p>
        Founded with a vision to bridge the gap between technology and business success, 
        Vedhunt InfoTech has evolved into a trusted partner for 
        startups, SMEs, and enterprises across multiple industries.
      </p>

      <p>
        Our team of innovators, strategists, and engineers work together to
         design and deliver end-to-end digital solutions that transform how 
         organizations operate and grow.
      </p>

      <a href="#" class="about-btn">Get Free Quote</a>

    </div>


    <!-- RIGHT IMAGE -->
    <div class="about-right">
      <img src="images/about-us-1.png" alt="About Image">
    </div>

  </div>

</section>


<!-- ===== VISION & MISSION ===== -->
<section class="vision-mission py-5">

  <div class="container">

    <div class="row">

      <!-- LEFT SIDE -->
      <div class="col-md-6">
        <div class="vm-box">
          <h3>💡 Our Vision</h3>
          <p>
            To become a globally recognized technology partner that empowers
            organizations to <strong>grow smarter, faster, and more ethically.</strong>
          </p>
        </div>
      </div>

      <!-- RIGHT SIDE -->
      <div class="col-md-6">
        <div class="vm-box">
          <h3>🎯 Our Mission</h3>
          <p>
            To deliver innovative, result-driven solutions using modern technologies
            that simplify business processes, enhance productivity, and maximize client success.
          </p>
        </div>
      </div>

    </div>

  </div>

</section>

<!-- ===== WHY CHOOSE SECTION ===== -->

<section class="why-choose py-5">

  <div class="container">

    <!-- Heading -->
    <h2 class="why-title">
      🚀 Why Choose Vedhunt InfoTech?
    </h2>

    <!-- Points -->
    <ul class="why-list">

      <li>Dedicated experts in IT, Marketing & Automation under one roof.</li>

      <li>End-to-end project ownership — from concept to deployment.</li>

      <li>Custom strategies aligned with your unique business needs.</li>

      <li>Proven experience across multiple industries and digital platforms.</li>

      <li>Ethical and transparent working process.</li>

    </ul>

  </div>

</section>

<!-- ===== CTA SECTION ===== -->

<section class="cta-section">

  <div class="container text-center">

    <!-- Heading -->
    <h2 class="cta-title">
      🚀 Ready to take your business to the next level?
    </h2>

    <!-- Sub text -->
    <p class="cta-text">
      Let’s create technology that works for you — not against you.
    </p>

    <!-- Button -->
    <a href="#" class="cta-btn">Get in Touch</a>

    <!-- Contact info -->
    <div class="cta-contact">

      <a href="mailto:info@vedhunt.in">
        📧 info@vedhunt.in
      </a>

      <span class="divider">|</span>

      <a href="tel:+918652410289">
        📞 +91 86524 10289
      </a>

    </div>

  </div>

</section>

<!-- ===== CORE VALUES SECTION ===== -->

<section class="core-values py-5">

  <div class="container text-center">

    <!-- Heading -->
    <h2 class="core-title">🤝 Our Core Values</h2>

    <!-- CENTER THIS ROW -->
    <div class="row justify-content-center mt-4">

      <!-- CARD 1 -->
      <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
        <div class="core-card">
          <div class="core-icon">💡</div>
          <h4>Innovation</h4>
          <p>We constantly evolve with emerging technologies.</p>
        </div>
      </div>

      <!-- CARD 2 -->
      <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
        <div class="core-card">
          <div class="core-icon">🤝</div>
          <h4>Integrity</h4>
          <p>We operate transparently with every client and partner.</p>
        </div>
      </div>

      <!-- CARD 3 -->
      <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
        <div class="core-card">
          <div class="core-icon">🏆</div>
          <h4>Excellence</h4>
          <p>We commit to precision and quality in every project.</p>
        </div>
      </div>

      <!-- CARD 4 -->
      <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
        <div class="core-card">
          <div class="core-icon">⚖️</div>
          <h4>Ethics</h4>
          <p>We believe in responsible and fair digital practices.</p>
        </div>
      </div>

      <!-- CARD 5 -->
      <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
        <div class="core-card">
          <div class="core-icon">🤝</div>
          <h4>Partnership</h4>
          <p>Your success is our success.</p>
        </div>
      </div>

    </div>

  </div>

</section>
@endsection