@extends('frontend.layout.main')
@section('content')
<!-- ===== SLIDER START ===== -->
<div id="bannerSlider" class="carousel slide" data-bs-ride="carousel">

  <div class="carousel-inner">

    <div class="carousel-item active">
    <img src="images/slide1.webp" class="d-block w-100" alt="Slide 1">
  </div>

    <div class="carousel-item">
      <img src="images/slide2.webp" class="d-block w-100" alt="Slide 2">
    </div>

    <div class="carousel-item">
      <img src="images/slide3.webp" class="d-block w-100" alt="Slide 3">
    </div>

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


    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#bannerSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#bannerSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>



<!-- ABOUT SECTION START -->
 
<section class="about-section" id="about-us ">
  <div class="about-container">

    <!-- LEFT IMAGE -->
    <div class="about-image">
      <img src="images/about_us.webp" alt="About Vedhunt">
    </div>

    <!-- RIGHT CONTENT -->
    <div class="about-content">
      <span class="about-tag">About Our Company</span>

      <h2>The Best Choice For Your<br>Successful Business!</h2>

      <p class="about-text">
        Vedhunt InfoTech provides successful business solutions to its clients
        to scale their profitability. It’s a trusted agency which provides
        customized services to businesses across India.
      </p>

      <div class="about-services">
        <div class="service-item">
          <span class="icon">🖥️</span>
          <h4>Website Designing and Development</h4>
        </div>

        <div class="service-item">
          <span class="icon">📱</span>
          <h4>Android and iOS Apps Development</h4>
        </div>
      </div>

      <p class="about-text small">
        Vedhunt InfoTech specializes in developing the most productive lead
        generation strategies that transform your website into a lead-building tool.
      </p>

      <a href="#about-us" class="about-btn">Get Free Quote</a>
    </div>

  </div>
</section>
<!-- ABOUT SECTION END -->


<!-- ===== GROW YOUR BUSINESS SECTION START ===== -->
<section class="grow-section">
  <div class="grow-container">

    <!-- LEFT POSTER -->
    <div class="grow-left">
      <img src="images/about us_2.webp" alt="Grow Your Business" class="grow-poster">

      <div class="learn-wrap">
        <a href="#" class="learn-btn">Learn More</a>
        <span class="arrows">❯❯❯</span>
      </div>
    </div>

    <!-- RIGHT CONTENT -->
    <div class="grow-right">
      <span class="section-tag">About The Company</span>

      <p>
        We’re a company of committed and curious people, we focus end to end
        digital marketing solutions and help our brand to grow in the market
        and achieve success.
      </p>

      <hr>

      <p>
        A group of diverse and expert minds, data-driven growth marketers,
        digital advertising experts, and user acquisition strategists that
        pleasure to market companies that range from the size of early-stage
        startups to established multinational companies.
      </p>

      <p>
        We are not just a digital strategy company. We help you at all stages,
        from drafting a strategy, executing the same, and pivoting when needed.
      </p>

      <a href="#" class="video-link">
        ▶ Watch Our <br> Two Minute Intro
      </a>
    </div>

  </div>
</section>
<!-- ===== GROW YOUR BUSINESS SECTION END ===== -->

<!-- ===== CONTACT / FREE QUOTE SECTION START ===== -->
<section class="contact-section" id="contact-us">
  <div class="contact-container">

    <!-- LEFT IMAGE -->
    <div class="contact-image">
      <img src="images/contact-girl.webp" alt="Free Consultation">
    </div>

    <!-- RIGHT FORM -->
    <div class="contact-form">
      <h2>Contact Us Today and Get a<br>Free Online Quote Now!</h2>

      <form>
        <div class="form-row">
          <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="text" placeholder="Your Name" required>
          </div>

          <div class="input-box">
            <i class="fa fa-envelope"></i>
            <input type="email" placeholder="Email ID" required>
          </div>
        </div>

        <div class="form-row">
          <div class="input-box">
            <i class="fa fa-phone"></i>
            <input type="tel" placeholder="Phone No." required>
          </div>

          <div class="input-box">
            <i class="fa fa-pen"></i>
            <select required>
              <option value="">Service Looking For</option>
              <option>Website Development</option>
              <option>Digital Marketing</option>
              <option>SEO Services</option>
              <option>Mobile App Development</option>
            </select>
          </div>
        </div>

        <div class="input-box full">
          <i class="fa fa-comment"></i>
          <textarea rows="1" placeholder="Your Message"></textarea>
        </div>

        <button type="submit">Book Free Consultation</button>
      </form>
    </div>

  </div>
</section>
<!-- ===== CONTACT SECTION END ===== -->

<!-- ===== TESTIMONIAL SLIDER START ===== -->
<section class="testimonial-section" id="testimonials">
  <div class="testimonial-container">
    


    <!-- ===== TESTIMONIAL INTRO SECTION ===== -->
<div class="testimonial-intro">

  <!-- LEFT -->
  <div class="testimonial-intro-left">
    <span class="intro-tag">Our Clients Testimonials</span>
    <h2>What People Say</h2>
  </div>

  <!-- RIGHT -->
  <div class="testimonial-intro-right">
    <p>
      “It really met my requirements. You guys were very patient even though there were
      delays from my side. The price was competitive and all our requirements were met.
      If somebody were to ask me for something similar, I would definitely recommend
      you guys!”
    </p>
  </div>

</div>


    <div id="testimonialSlider" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">

        <!-- ===== SLIDE 1 ===== -->
        <div class="carousel-item active">
          <div class="testimonial-grid">

            <!-- TESTIMONIAL 1 -->
            <div class="testimonial-item">
              <div class="testimonial-card">
                <div class="quote-icon orange">
                  <i class="fa-solid fa-quote-right"></i>
                </div>
                <p>
                  “It really met our requirements. You guys were very patient and 
                  supportive even though there were delays from our side. The price 
                  was competitive and all our requirements were met. If somebody were 
                  to ask me for something similar services, I would definitely recommend
                  you guys!!”
              </div>

              <div class="testimonial-user">
                <div class="user-icon orange">
                  <i class="fa-solid fa-user"></i>
                </div>
                <h4>Reshma</h4>
                <span>Owner</span>
                <div class="stars">★★★★★</div>
              </div>
            </div>

            <!-- TESTIMONIAL 2 -->
            <div class="testimonial-item">
              <div class="testimonial-card">
                <div class="quote-icon yellow">
                  <i class="fa-solid fa-quote-right"></i>
                </div>
                <p>
                  “One of the best Pricing in the marketing for digital Marketing or 
                  website development and greate customer servcice. Keep up the good work 
                  Team.” “It has been a pleasure working with Vedhunt InfoTech. 
                  I appreciate your dedication to the projects. Never thought I will be
                   ever able to get a perfect website for my business”
                </p>
              </div>

              <div class="testimonial-user">
                <div class="user-icon blue">
                  <i class="fa-solid fa-user-tie"></i>
                </div>
                <h4>Ajay Sharma</h4>
                <span>Owner</span>
                <div class="stars">★★★★★</div>
              </div>
            </div>

            <!-- TESTIMONIAL 3 -->
            <div class="testimonial-item">
              <div class="testimonial-card">
                <div class="quote-icon red">
                  <i class="fa-solid fa-quote-right"></i>
                </div>
                <p>
                  "We have a great business relationship with Vedhunt InfoTech. We had 
                  worked with several other marketing companies in the past who didn't 
                  deliver results and I'm happy to say Vedhunt InfoTech is doing that for us. They help bring our vision to life in a way that makes sense."
                </p>
              </div>

              <div class="testimonial-user">
                <div class="user-icon green">
                  <i class="fa-solid fa-user"></i>
                </div>
                <h4>Shweta</h4>
                <span>Owner</span>
                <div class="stars">★★★★☆</div>
              </div>
            </div>

          </div>
        </div>

        <!-- ===== SLIDE 2 ===== -->
        <div class="carousel-item">
          <div class="testimonial-grid">

            <div class="testimonial-item">
              <div class="testimonial-card">
                <div class="quote-icon red">
                  <i class="fa-solid fa-quote-right"></i>
                </div>
                <p>
                  “These guys have been impressive, good team and support, 
                  very prompt in responding to queries and respect time. They provide 
                  good ideas and are they are very practical. They provide you insights 
                  and suggestions, which you otherwise don’t think of. My experience 
                  has been amazing !!”
                </p>
              </div>

              <div class="testimonial-user">
                <div class="user-icon orange">
                  <i class="fa-solid fa-user"></i>
                </div>
                <h4>Piyush</h4>
                <span>Owner</span>
                <div class="stars">★★★★★</div>
              </div>
            </div>

            <div class="testimonial-item">
              <div class="testimonial-card">
                <div class="quote-icon orange">
                  <i class="fa-solid fa-quote-right"></i>
                </div>
                <p>
                  "The Vedhunt InfoTech team has been a solid partner for a variety of 
                  needs as my business has evolved. From web strategy, to social media 
                  management and paid campaigns.We also utilize their marketing automation 
                  offering and appreciate the assistance provided with the execution of our 
                  campaigns.”	
                </p>
              </div>

              <div class="testimonial-user">
                <div class="user-icon blue">
                  <i class="fa-solid fa-user-tie"></i>
                </div>
                <h4>Akash Bansal</h4>
                <span>Owner</span>
                <div class="stars">★★★★★</div>
              </div>
            </div>

          </div>
        </div>

      </div>

      <!-- CONTROLS -->
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>

      <button class="carousel-control-next" type="button" data-bs-target="#testimonialSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>

  </div>
</section>
<!-- ===== TESTIMONIAL SLIDER END ===== -->
@endsection