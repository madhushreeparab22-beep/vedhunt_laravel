@extends('frontend.layout.main')
@section('content')
<!-- ===== BANNER ===== -->
<section class="page-banner">
  <img src="images/blogs.png" alt="Banner">
</section>

<section class="service-section py-5 blog-intro-section">
  <div class="container">
    <div class="row justify-content-center text-center">

      <div class="col-lg-10">
        <h2 class="blog-title">
          📰 Vedhunt InfoTech Blog
        </h2>

        <p class="blog-subtitle">
          <em>Insights, Innovation & Ideas That Empower Digital Growth.</em>
        </p>

        <p class="blog-text mt-4">
          Welcome to the <strong>Vedhunt InfoTech Blog</strong> — your destination 
          for the latest insights on <strong>technology, digital marketing, automation, 
          analytics, and business process transformation.</strong>
        </p>

        <p class="blog-text">
          Here, we share knowledge, success stories, and expert opinions to help 
          startups, SMEs, and enterprises <strong>embrace smart technology and ethical strategy</strong> — 
          the core of Vedhunt’s mission.
        </p>

        <p class="blog-text">
          Whether you’re an entrepreneur, business leader, or tech enthusiast, 
          our blog brings you <strong>actionable advice, thought leadership, and emerging trends</strong> 
          that drive real business growth.
        </p>

      </div>

    </div>
  </div>
</section>

<section class="service-section py-5 blog-category-section">
  <div class="container">
    <div class="row">

      <!-- Left Column -->
      <div class="col-lg-6 mb-4">
        <h3 class="blog-cat-title">
          💻 Technology & Development
        </h3>

        <p class="blog-cat-text">
          Stay updated with the latest in web and app development, frameworks, and tech innovations.
        </p>

        <p class="blog-cat-subtitle"><strong>Topics include:</strong></p>

        <ul class="blog-list">
          <li>Website Performance Optimization</li>
          <li>Choosing the Right Tech Stack (React, Node, Python)</li>
          <li>Best Practices in App UI/UX</li>
          <li>Future of Cloud & Scalable Architecture</li>
        </ul>
      </div>

      <!-- Right Column -->
      <div class="col-lg-6 mb-4">
        <h3 class="blog-cat-title">
          📈 Digital Marketing & Growth
        </h3>

        <p class="blog-cat-text">
          Discover proven digital strategies that help businesses grow online.
        </p>

        <p class="blog-cat-subtitle"><strong>Topics include:</strong></p>

        <ul class="blog-list">
          <li>SEO Trends for 2025</li>
          <li>How to Run Google Ads That Convert</li>
          <li>The Power of LinkedIn for B2B Lead Generation</li>
          <li>Building a Data-Driven Marketing Strategy</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<section class="service-section py-5 blog-category-section">
  <div class="container">
    <div class="row">

      <!-- Automation & Analytics -->
      <div class="col-lg-6 mb-5">
        <h3 class="blog-cat-title">🤖 Automation & Analytics</h3>
        <p class="blog-cat-text">
          Learn how automation can save hours of manual work and deliver better insights.
        </p>
        <p><strong>Topics include:</strong></p>
        <ul class="blog-list">
          <li>How Power BI Dashboards Transform Business Decisions</li>
          <li>SQL Automation for Non-Tech Teams</li>
          <li>Using Python for Workflow Optimization</li>
          <li>RPA vs Traditional Automation: What Works for SMEs</li>
        </ul>
      </div>

      <!-- Finance & Business Intelligence -->
      <div class="col-lg-6 mb-5">
        <h3 class="blog-cat-title">💰 Finance & Business Intelligence</h3>
        <p class="blog-cat-text">
          Get insights on automation and analytics for financial processes and corporate management.
        </p>
        <p><strong>Topics include:</strong></p>
        <ul class="blog-list">
          <li>Financial Dashboards for Real-Time Reporting</li>
          <li>How to Automate MIS in Finance Teams</li>
          <li>Understanding Forecasting Models with AI</li>
          <li>Data Accuracy & Compliance in Accounting Automation</li>
        </ul>
      </div>

      <!-- Healthcare & Industry Solutions -->
      <div class="col-lg-6 mb-5">
        <h3 class="blog-cat-title">🏥 Healthcare & Industry Solutions</h3>
        <p class="blog-cat-text">
          Explore how smart automation and analytics are reshaping healthcare and related industries.
        </p>
        <p><strong>Topics include:</strong></p>
        <ul class="blog-list">
          <li>Digital Transformation in Healthcare</li>
          <li>Data Security & HIPAA Compliance in Automation</li>
          <li>Improving Patient Experience Through Technology</li>
        </ul>
      </div>

      <!-- Success Stories -->
      <div class="col-lg-6 mb-5">
        <h3 class="blog-cat-title">🌟 Success Stories & Case Studies</h3>
        <p class="blog-cat-text">
          Read how Vedhunt InfoTech has helped businesses streamline processes and accelerate growth.
        </p>
        <p><strong>Topics include:</strong></p>
        <ul class="blog-list">
          <li>How Automation Saved 50+ Hours per Month for a Client</li>
          <li>Case Study: Power BI Implementation for a Global Brand</li>
          <li>Case Study: Digital Marketing That Tripled ROI</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<section class="service-section py-5 blog-category-section">
  <div class="container">
    <div class="row">

      <div class="col-lg-8">
        <h3 class="blog-cat-title">
          🧭 Thought Leadership
        </h3>

        <p class="blog-cat-text">
          Ideas and perspectives from Vedhunt’s leadership team on the future of tech, AI, and digital transformation.
        </p>

        <p><strong>Topics include:</strong></p>

        <ul class="blog-list">
          <li>The Future of AI-Driven Business Strategy</li>
          <li>Why Data Ethics Matter in Automation</li>
          <li>Balancing Technology and Human Intelligence</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<section class="service-section py-5 featured-section">
  <div class="container">
    <div class="row">

      <div class="col-12 text-center">

        <!-- Section Title -->
        <h2 class="featured-title">
          ✍️ Featured Articles
        </h2>

        <!-- Filter Buttons -->
        <div class="filter-wrapper">
          <button class="filter-btn active">All</button>
          <button class="filter-btn">Data Analytics</button>
          <button class="filter-btn">IT Management</button>
          <button class="filter-btn">Marketing</button>
          <button class="filter-btn">Social Media</button>
          <button class="filter-btn">Social Media Marketing</button>
          <button class="filter-btn">Software Development</button>
          <button class="filter-btn">Technology Trends</button>
          <button class="filter-btn">Web Design</button>
          <button class="filter-btn">Web Design and Development</button>
        </div>

      </div>

    </div>
  </div>
</section>

<section class="blog-section">
  <div class="container">
    <div class="blog-row">

      <!-- Blog Card 1 -->
      <div class="blog-card">
        <div class="blog-image">
          <img src="images/blog-1.png" alt="Blog Image">
        </div>

        <div class="blog-meta">
          <span>📅 February 17, 2026</span>
          <span>❤️ 1</span>
          <span>👁 90</span>
          <span>💬 0</span>
        </div>

        <h3>How Much Does Website Development Cost in Mumbai? (2026 Guide)</h3>

        <p>
          If you are planning to build a website for your business, one of the first
          questions that comes to mind...
        </p>

        <a href="blog-page-1.html" class="read-btn">Read More →</a>
      </div>


      <!-- Blog Card 2 -->
      <div class="blog-card">
        <div class="blog-image">
          <img src="images/blog-2.png" alt="Blog Image">
        </div>

        <div class="blog-meta">
          <span>📅 February 5, 2026</span>
          <span>❤️ 2</span>
          <span>👁 91</span>
          <span>💬 0</span>
        </div>

        <h3>Looking for MIS Reports & Automation Services?</h3>

        <p>
          Simplify your data with SQL, Power BI & Python if you're spending
          hours preparing MIS reports...
        </p>

        <a href="#" class="read-btn">Read More →</a>
      </div>


      <!-- Blog Card 3 -->
      <div class="blog-card">
        <div class="blog-image">
          <img src="images/blog-3.png" alt="Blog Image">
        </div>

        <div class="blog-meta">
          <span>📅 November 18, 2023</span>
          <span>❤️ 0</span>
          <span>👁 84</span>
          <span>💬 0</span>
        </div>

        <h3>Discovering the Potential and Value of Artificial Intelligence (AI)</h3>

        <p>
          The rise of Artificial Intelligence (AI) has been steadily transforming
          the landscape...
        </p>

        <a href="#" class="read-btn">Read More →</a>
      </div>

    

    </div>
  </div>

  
</section>


<section class="service-section py-5">
  <div class="container">
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="blog-card">
          <div class="blog-img">
            <img src="images/blog-4.png" class="img-fluid" alt="Blog Image">
          </div>

          <div class="blog-meta">
            <span><i class="fa fa-clock-o"></i> November 18, 2023</span>
            <span><i class="fa fa-heart-o"></i> 0</span>
            <span><i class="fa fa-eye"></i> 81</span>
            <span><i class="fa fa-comment-o"></i> 0</span>
          </div>

          <div class="blog-content">
            <h4>
              A Step-by-Step Guide: How to Build an SEO-Friendly Ecommerce Website in WordPress
            </h4>

            <p>
              Introduction: In the digital age, establishing a robust online presence 
              is essential for any business...
            </p>

            <a href="#" class="read-btn">Read More <i class="fa fa-angle-right"></i></a>
          </div>
        </div>
      </div>


      <!-- Card 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="blog-card">
          <div class="blog-img">
            <img src="images/blog-5.png" class="img-fluid" alt="Blog Image">
          </div>

          <div class="blog-meta">
            <span><i class="fa fa-clock-o"></i> November 1, 2023</span>
            <span><i class="fa fa-heart-o"></i> 0</span>
            <span><i class="fa fa-eye"></i> 72</span>
            <span><i class="fa fa-comment-o"></i> 0</span>
          </div>

          <div class="blog-content">
            <h4>
              The Art and Science of Website Design and Development
            </h4>

            <p>
              Are you planning to create a new website or redesign your existing one? 
              Whether you’re a small...
            </p>

            <a href="#" class="read-btn">Read More <i class="fa fa-angle-right"></i></a>
          </div>
        </div>
      </div>


      <!-- Card 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="blog-card">
          <div class="blog-img">
            <img src="images/blog-6.png" class="img-fluid" alt="Blog Image">
          </div>

          <div class="blog-meta">
            <span><i class="fa fa-clock-o"></i> June 23, 2023</span>
            <span><i class="fa fa-heart-o"></i> 0</span>
            <span><i class="fa fa-eye"></i> 67</span>
            <span><i class="fa fa-comment-o"></i> 0</span>
          </div>

          <div class="blog-content">
            <h4>
              The Importance of Digital Marketing for Business Growth
            </h4>

            <p>
              Introduction: Digital marketing has become an essential part of business 
              growth in today’s era...
            </p>

            <a href="#" class="read-btn">Read More <i class="fa fa-angle-right"></i></a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="service-section py-5">
  <div class="container">
    <div class="row">

      <div class="col-lg-4 col-md-6">
        <div class="blog-card">

          <!-- Image -->
          <div class="blog-img">
            <img src="images/blog-7.png" class="img-fluid" alt="Ecommerce Blog">
          </div>

          <!-- Meta -->
          <div class="blog-meta">
            <span><i class="fa fa-clock-o"></i> May 22, 2023</span>
            <span><i class="fa fa-heart-o"></i> 0</span>
            <span><i class="fa fa-eye"></i> 65</span>
            <span><i class="fa fa-comment-o"></i> 0</span>
          </div>

          <!-- Content -->
          <div class="blog-content">
            <h4>
              Navigating the World of E-commerce: Strategies for Success
            </h4>

            <p>
              <strong>Define Your Target Audience:</strong> Knowing who you want 
              to sell to is the foundation of every successful...
            </p>

            <a href="#" class="read-btn">
              Read More <i class="fa fa-angle-right"></i>
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>


<section class="service-section py-5 subscribe-section">
  <div class="container">
    <div class="row justify-content-center text-center">

      <div class="col-lg-8">
        <h2 class="main-title">
          📬 Subscribe for Updates
        </h2>

        <p class="sub-text">
          Don’t miss our latest articles and insights.<br>
          Subscribe to get updates delivered straight to your inbox.
        </p>
      </div>

    </div>

    <div class="row align-items-center justify-content-center mt-4">

      <div class="col-lg-5 col-md-6 text-md-end text-center mb-3 mb-md-0">
        <h3 class="newsletter-title">📩 Subscribe to Our Newsletter</h3>
        <p class="newsletter-desc">
          Stay informed. Stay inspired. Stay ahead – with Vedhunt InfoTech.
        </p>
      </div>

      <div class="col-lg-5 col-md-6">
        <form class="newsletter-form d-flex">
          <input type="email" class="form-control email-input" placeholder="Email ID">
          <button type="submit" class="btn subscribe-btn">
            Subscribe
          </button>
        </form>
      </div>

    </div>
  </div>
</section>


<!-- Contribute Section -->
<section class="service-section py-5 contribute-section">
  <div class="container">
    <div class="row justify-content-center text-center">

      <div class="col-lg-8">
        <h2 class="main-title">
          💬 Contribute or Collaborate
        </h2>

        <p class="sub-text">
          Are you passionate about technology, marketing, or analytics?<br>
          Write for us! Share your expertise with our global audience of digital leaders.
        </p>

        <p class="email-text">
          📧 Email your article pitch to:
          <a href="mailto:info@vedhunt.in">info@vedhunt.in</a>
        </p>
      </div>

    </div>
  </div>
</section>

  <section class="service-section py-5 follow-blog-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-10">

        <h2 class="follow-title">
          🌐 Why Follow the Vedhunt Blog?
        </h2>

        <ul class="follow-list">
          <li>Trusted insights from industry professionals</li>
          <li>Focus on real-world applications and results</li>
          <li>Blend of technology + business strategy</li>
          <li>No jargon, just clear, useful content</li>
        </ul>

        <p class="follow-footer">
          <strong>
            Vedhunt InfoTech Blog — Where Technology Meets Strategy, and Ideas Drive Growth.
          </strong>
        </p>

      </div>
    </div>
  </div>
</section>

@endsection