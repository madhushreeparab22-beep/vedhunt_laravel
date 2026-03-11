@extends('frontend.layout.main')
@section('content')
<!-- ===== BANNER ===== -->
<section class="page-banner">
  <div class="container-fluid p-0">
    <img src="images/services.png" alt="Services Banner" class="img-fluid w-100">
  </div>
</section>

<!-- ===== SERVICES SECTION ===== -->
<section class="services-section py-5">
  <div class="container">
    <div class="row g-4">

      <!-- CARD 1 -->
      <div class="col-md-4">
        <div class="service-card">
          <div class="service-img">
            <img src="images/services-1.png" alt="Website Designing">
          </div>

          <div class="service-icon">
            <i class="fa-solid fa-comments"></i>
          </div>

          <h4>Website Designing</h4>

          <div class="service-footer">
            <a href="file:///D:/vedhunt-header-practice/website-design.html">Learn More</a>
            <span class="arrow-box">
              <i class="fa-solid fa-arrow-right"></i>
            </span>
          </div>
        </div>
      </div>

      <!-- CARD 2 -->
      <div class="col-md-4">
        <div class="service-card">
          <div class="service-img">
            <img src="images/services-2.png" alt="Mobile Applications">
          </div>

          <div class="service-icon">
            <i class="fa-solid fa-video"></i>
          </div>

          <h4>Mobile Applications</h4>

          <div class="service-footer">
            <a href="file:///D:/vedhunt-header-practice/mobile-app-development.html">Learn More</a>
            <span class="arrow-box">
              <i class="fa-solid fa-arrow-right"></i>
            </span>
          </div>
        </div>
      </div>

      <!-- CARD 3 -->
      <div class="col-md-4">
        <div class="service-card">
          <div class="service-img">
            <img src="images/services-3.png" alt="Digital Marketing">
          </div>

          <div class="service-icon">
            <i class="fa-solid fa-lightbulb"></i>
          </div>

          <h4>Digital Marketing</h4>

          <div class="service-footer">
            <a href="file:///D:/vedhunt-header-practice/digital-marketing.html">Learn More</a>
            <span class="arrow-box">
              <i class="fa-solid fa-arrow-right"></i>
            </span>
          </div>
        </div>
      </div>

      <!-- CARD 4 -->
<div class="col-md-4">
  <div class="service-card">
    <div class="service-img">
      <img src="images/services-4.png" alt="Logo Design">
    </div>

    <div class="service-icon">
      <i class="fa-solid fa-bullhorn"></i>
    </div>

    <h4>Logo Design</h4>

    <div class="service-footer">
      <a href="file:///D:/vedhunt-header-practice/logo-designing.html">Learn More</a>
      <span class="arrow-box">
        <i class="fa-solid fa-arrow-right"></i>
      </span>
    </div>
  </div>
</div>


<!-- CARD 5 -->
<div class="col-md-4">
  <div class="service-card">
    <div class="service-img">
      <img src="images/services-5.png" alt="SEO Service">
    </div>

    <div class="service-icon">
      <i class="fa-solid fa-clock"></i>
    </div>

    <h4>SEO Service</h4>

    <div class="service-footer">
      <a href="file:///D:/vedhunt-header-practice/seo-service.html">Learn More</a>
      <span class="arrow-box">
        <i class="fa-solid fa-arrow-right"></i>
      </span>
    </div>
  </div>
</div>


<!-- CARD 6 -->
<div class="col-md-4">
  <div class="service-card">
    <div class="service-img">
      <img src="images/services-6.png" alt="Accounting & Financial">
    </div>

    <div class="service-icon">
      <i class="fa-solid fa-bell"></i>
    </div>

    <h4>Accounting & Financial</h4>

    <div class="service-footer">
      <a href="file:///D:/vedhunt-header-practice/accounting-financial-services.html">Learn More</a>
      <span class="arrow-box">
        <i class="fa-solid fa-arrow-right"></i>
      </span>
    </div>
  </div>
</div>

    </div>
  </div>
</section>
@endsection