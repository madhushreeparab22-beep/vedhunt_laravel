@extends('frontend.layout.main')
@section('content')
<!-- ===== SLIDER START ===== -->
<div id="bannerSlider" class="carousel slide" data-bs-ride="carousel">

  <div class="carousel-inner">

    <div class="carousel-item active">
    <img src="images/vedhunt contact us.webp" class="d-block w-100" alt="Slide 1">
  </div>

    <div class="carousel-item">
      <img src="images/vedhunt contact us1.webp" class="d-block w-100" alt="Slide 2">
    </div>

<button class="carousel-control-prev" type="button" data-bs-target="#bannerSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#bannerSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

</div>
<!-- ===== SLIDER END ===== -->

<!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#bannerSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#bannerSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

</div>

<!-- ===== CONTACT SECTION START ===== -->
<section class="contact-section py-5">
  <div class="container">

    <!-- Contact Us Heading -->
    <div class="mb-4">
      <h2 class="fw-bold" style="color:#ff6a00;">
        <i class="fa-solid fa-phone"></i> Contact Us
      </h2>

      <h4 class="fw-bold mt-3">
        Let’s Build the Future of Your Business Together.
      </h4>

      <p class="text-muted mt-3">
        Whether you're looking to automate your processes, build your digital presence,
        or explore data-driven solutions — <strong>Vedhunt InfoTech</strong> is here to help.
        Our experts are ready to listen, understand your goals, and deliver solutions that make an impact.
      </p>

      <!-- Button -->
      <a href="#contact-form" class="btn btn-warning text-white fw-bold mt-3 px-4 py-2">
        Book a Free Consultation
      </a>
    </div>


    <!-- Get in Touch -->
    <div class="mt-5">

      <h3 class="fw-bold" style="color:#ff6a00;">
        <i class="fa-solid fa-location-crosshairs"></i> Get in Touch with Us
      </h3>

      <div class="mt-4">

        <p>
          <i class="fa-solid fa-envelope text-primary"></i>
          <strong>Email:</strong>
          <a href="mailto:info@vedhunt.in">info@vedhunt.in</a>
        </p>

        <p>
          <i class="fa-solid fa-phone text-danger"></i>
          <strong>Call / WhatsApp:</strong>
          <a href="tel:+918652410289">+91 86524 10289</a>
        </p>

        <p>
          <i class="fa-solid fa-globe text-success"></i>
          <strong>Website:</strong>
          <a href="https://www.vedhunt.in" target="_blank">www.vedhunt.in</a>
        </p>

        <p>
          <i class="fa-solid fa-location-dot text-warning"></i>
          <strong>Office Address:</strong><br>
          702, Everest Nivara Infotech Park,<br>
          Indira Nagar, MIDC Industrial Area,<br>
          Turbhe, Navi Mumbai, Maharashtra 400703
        </p>

      </div>

    </div>

  </div>
</section>
<!-- ===== CONTACT SECTION END ===== -->

<!-- ===== HOW CAN WE HELP SECTION START ===== -->
<section class="help-section py-5">
  <div class="container">

    <!-- Heading -->
    <h2 class="help-heading mb-4">
      <i class="fa-solid fa-puzzle-piece text-success"></i>
      How Can We Help You Today?
    </h2>

    <!-- Services List -->
    <div class="help-list">

      <div class="help-item">
        <i class="fa-solid fa-pen"></i>
        <span>Website & App Development</span>
      </div>

      <div class="help-item">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Digital Marketing & SEO</span>
      </div>

      <div class="help-item">
        <i class="fa-solid fa-circle-dot"></i>
        <span>Automation (SQL, Power BI, Python)</span>
      </div>

      <div class="help-item">
        <i class="fa-solid fa-file-lines"></i>
        <span>MIS & Reporting Solutions</span>
      </div>

      <div class="help-item">
        <i class="fa-solid fa-calculator"></i>
        <span>Accounting & Financial Analytics</span>
      </div>

      <div class="help-item">
        <i class="fa-solid fa-house-medical"></i>
        <span>Healthcare or Vendor Automation</span>
      </div>

      <div class="help-item">
        <i class="fa-solid fa-gear"></i>
        <span>Enterprise Process Optimization</span>
      </div>

      <div class="help-item">
        <i class="fa-solid fa-credit-card"></i>
        <span>Startup or SME Digital Setup</span>
      </div>

    </div>

  </div>
</section>
<!-- ===== HOW CAN WE HELP SECTION END ===== -->

<!-- ===== GET IN TOUCH FORM WITH MAP START ===== -->
<section class="contact-form-map py-5">
  <div class="container">
    <div class="row">

      <!-- LEFT SIDE FORM -->
      <div class="col-lg-6">

        <h2 class="form-heading mb-4">Get in Touch</h2>

        <form>

          <div class="row">

            <div class="col-md-6 mb-3">
              <input type="text" class="form-control custom-input" placeholder="Your Name">
            </div>

            <div class="col-md-6 mb-3">
              <input type="text" class="form-control custom-input" placeholder="Company / Organization">
            </div>

            <div class="col-md-6 mb-3">
              <input type="email" class="form-control custom-input" placeholder="Email ID">
            </div>

            <div class="col-md-6 mb-3">
              <input type="tel" class="form-control custom-input" placeholder="Phone No.">
            </div>

            <div class="col-md-6 mb-3">
              <select class="form-control custom-input">
                <option>Service Looking For</option>
                <option>Website Development</option>
                <option>Mobile App Development</option>
                <option>Digital Marketing</option>
                <option>Automation</option>
                <option>Accounting Services</option>
                <option>MIS & Reporting</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <input type="file" class="form-control custom-input">
            </div>

            <div class="col-12 mb-3">
              <textarea class="form-control custom-input" rows="4"
                placeholder="Share your requirements or questions"></textarea>
            </div>

          </div>

          <button type="submit" class="btn btn-warning text-white px-4 py-2 fw-bold">
            Book Free Consultation
          </button>

        </form>

      </div>


      <!-- RIGHT SIDE GOOGLE MAP -->
      <div class="col-lg-6">

        <div class="map-container">

          <iframe
            src="https://www.google.com/maps?q=Everest%20Nivara%20Infotech%20Park%20Navi%20Mumbai&output=embed"
            width="100%"
            height="500"
            style="border:0;"
            allowfullscreen=""
            loading="lazy">
          </iframe>

        </div>

      </div>

    </div>
  </div>
</section>
<!-- ===== GET IN TOUCH FORM WITH MAP END ===== -->

<!-- ===== PARTNER + SUPPORT + WHY CONTACT SECTION START ===== -->
<section class="partner-support-section py-5">
  <div class="container">

    <!-- ROW 1 -->
    <div class="row mb-5">

      <!-- Partner with Us -->
      <div class="col-lg-6 mb-4">
        <h3 class="section-title">
          🤝 Partner with Us
        </h3>

        <p>
          We believe in long-term partnerships – not one-time projects.
        </p>

        <p>
          If you're looking to collaborate, outsource, or co-develop solutions,
          we're open to business alliances globally.
        </p>

        <p>
          📩 Write to:
          <a href="mailto:partnership@vedhunt.in">
            partnership@vedhunt.in
          </a>
        </p>
      </div>


      <!-- Need Instant Support -->
      <div class="col-lg-6 mb-4">
        <h3 class="section-title">
          💬 Need Instant Support?
        </h3>

        <p>
          For urgent inquiries or active project communication:
        </p>

        <p>
          📞 Call / WhatsApp us at
          <a href="tel:+918652410289">
            +91 86524 10289
          </a>
        </p>

        <p>
          Our support team is available Monday–Saturday,
          10:00 AM – 7:00 PM IST.
        </p>
      </div>

    </div>


    <!-- ROW 2 WHY CONTACT -->
    <div class="row">
      <div class="col-12">

        <h3 class="section-title mb-4">
          ⭐ Why Contact Vedhunt InfoTech?
        </h3>

        <div class="why-list">

          <div class="why-item">
            ✅ Expert-led consulting for IT, Marketing, and Automation
          </div>

          <div class="why-item">
            ✅ Transparent project scope and timelines
          </div>

          <div class="why-item">
            ✅ Global delivery experience (Finance, Healthcare, E-Commerce, BPO)
          </div>

          <div class="why-item">
            ✅ Dedicated project manager for every engagement
          </div>

          <div class="why-item">
            ✅ Scalable and ethical technology solutions
          </div>

        </div>

      </div>
    </div>

  </div>
</section>
<!-- ===== PARTNER + SUPPORT + WHY CONTACT SECTION END ===== -->

<!-- ===== CTA SECTION START ===== -->
<section class="cta-section">
  <div class="container text-center">

    <h2 class="cta-title">
      Vedhunt InfoTech — Turning Ideas into Digital Reality.
    </h2>

    <p class="cta-subtitle">
      Ready to transform your business with smart technology?<br>
      Let’s start the conversation today.
    </p>

    <a href="tel:+918652410289" class="btn-consult">
      <i class="fa-solid fa-pen"></i>
      Book a Free Consultation Call
    </a>

  </div>
</section>
<!-- ===== CTA SECTION END ===== -->
@endsection