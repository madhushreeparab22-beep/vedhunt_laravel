@extends('frontend.layout.main')
@section('content')
<!-- ===== BANNER ===== -->
<section class="page-banner">
  <img src="images/cookie-policy.png" alt="Banner">
</section>

<section class="service-section py-5">
  <div class="container">

    <!-- Top Row -->
    <div class="row align-items-start mb-5">
      
      <!-- Left Side -->
      <div class="col-lg-6">
        <p class="effective-date">
          Effective Date: 01-Jan-2021 
          <span class="ms-3">Last Updated: 16-Oct-2025</span>
        </p>

        <h1 class="cookie-title">Cookie Policy</h1>
      </div>

      <!-- Right Side -->
      <div class="col-lg-6">
        <p class="cookie-text">
          At <strong>Vedhunt InfoTech</strong>, we use cookies and similar technologies 
          to ensure our website functions efficiently, provide a better browsing 
          experience, analyze performance, and improve our services.
        </p>

        <p class="cookie-text">
          This Cookie Policy explains what cookies are, how we use them, 
          and how you can manage your preferences.
        </p>
      </div>

    </div>

    <!-- Accordion Section -->
<section class="service-section py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">

        <div class="accordion" id="cookieAccordion">

          <!-- 1. What Are Cookies -->
          <div class="accordion-item custom-accordion">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapseOne">
                1. What Are Cookies?
              </button>
            </h2>

            <div id="collapseOne"
              class="accordion-collapse collapse"
              data-bs-parent="#cookieAccordion">
              <div class="accordion-body">
                Cookies are small text files placed on your computer, tablet, or mobile device when you 
                visit a website.They help the site remember your preferences, track website performance, and personalize your experience.
              
                <P>
                  Cookies do not give us access to your personal files or any data stored on your device.
                </P>
              </div>
            </div>
          </div>

          <!-- 2. How We Use Cookies -->
          <div class="accordion-item custom-accordion">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapseTwo">
                2. How We Use Cookies
              </button>
            </h2>

            <div id="collapseTwo"
              class="accordion-collapse collapse"
              data-bs-parent="#cookieAccordion">
              <div class="accordion-body">

                <p>
                  Vedhunt InfoTech uses cookies only to improve user experience
                  and ensure our services work as intended.
                </p>

                <p>We use cookies for the following purposes:</p>

                <h6>a) <strong>Essential Cookies</strong></h6>
                <ul>
                  <li>Required for the operation of our website and client portal.</li>
                  <li>Enable core functions like login, page navigation, and security.</li>
                  <li>Without these cookies, the website may not function properly.</li>
                </ul>

                <h6>b) <strong>Performance and Analytics Cookies</strong></h6>
                <ul>
                  <li>Help us understand how visitors use our website.</li>
                  <li>Collected through tools like <strong>Google Analytics</strong> and <strong>Meta Pixel</strong>.</li>
                  <li>Used in aggregated form; no personal data is stored.</li>
                </ul>

                <h6>c) <strong>Functional Cookies</strong></h6>
                <ul>
                  <li>Remember user preferences such as language, login details, or region.</li>
                  <li>Provide enhanced and personalized functionality.</li>
                </ul>

                <h6>d) <strong>Advertising and Marketing Cookies</strong></h6>
<ul>
  <li>Used to deliver relevant ads and measure marketing performance.</li>
  <li>Examples include cookies from <strong>Google Ads</strong>, <strong>LinkedIn</strong>, and <strong>Meta</strong>.</li>
  <li>These may track user behavior across other websites for remarketing purposes.</li>
</ul>

<h6>e) <strong>Third-Party Cookies</strong></h6>
<ul>
  <li>
    Some cookies are placed by trusted third-party service providers for
    analytics, performance tracking, or embedded content (e.g., Power BI dashboards,
    YouTube videos).
  </li>
  <li>
    Vedhunt ensures all third-party providers comply with applicable data
    protection laws.
  </li>
</ul>

              </div>
            </div>
          </div>

          <!-- 3. Types of Cookies We Use -->
<div class="cookie-section-3 mt-5">

  <h3 class="cookie-heading">
    3. Types of Cookies We Use
  </h3>

  <div class="table-responsive cookie-table-wrapper">
    <table class="table cookie-table">
      <thead>
        <tr>
          <th>Type</th>
          <th>Purpose</th>
          <th>Duration</th>
          <th>Example</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Session Cookies</td>
          <td>Enable temporary login and navigation</td>
          <td>Expires after browser close</td>
          <td>PHPSESSID</td>
        </tr>
        <tr>
          <td>Persistent Cookies</td>
          <td>Remember user preferences and consent</td>
          <td>1–12 months</td>
          <td>UM_logged_in, wp-settings</td>
        </tr>
        <tr>
          <td>Analytics Cookies</td>
          <td>Track anonymous website usage</td>
          <td>1–2 years</td>
          <td>_ga, _gid, _fbp</td>
        </tr>
        <tr>
          <td>Marketing Cookies</td>
          <td>Display relevant ads and measure ROI</td>
          <td>Up to 6 months</td>
          <td>_gcl_au, _fbp</td>
        </tr>
      </tbody>
    </table>
  </div>

</div>

<!-- 4. Managing Your Cookie Preferences -->
<div class="accordion-item custom-accordion">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#collapseFour">
      4. Managing Your Cookie Preferences
    </button>
  </h2>

  <div id="collapseFour"
    class="accordion-collapse collapse"
    data-bs-parent="#cookieAccordion">
    <div class="accordion-body">

      <p>
        When you first visit our website, you will see a cookie consent banner.
      </p>

      <h6>a) Cookie Consent Banner</h6>
      <p>You can:</p>
      <ul>
        <li>Accept all cookies</li>
        <li>Reject non-essential cookies</li>
        <li>Customize your preferences</li>
      </ul>

      <p>
        You can change your cookie settings anytime by clicking the
        <strong>“Cookie Settings”</strong> link in the footer.
      </p>

      <h6>b) Browser Settings</h6>
      <p>You can also manage or delete cookies via your browser:</p>

      <ul>
        <li><strong>Google Chrome:</strong> Settings → Privacy and Security → Cookies</li>
        <li><strong>Mozilla Firefox:</strong> Options → Privacy → Cookies</li>
        <li><strong>Safari:</strong> Preferences → Privacy → Manage Website Data</li>
        <li><strong>Microsoft Edge:</strong> Settings → Cookies and Site Permissions</li>
      </ul>

      <p>
        Disabling cookies may affect certain features, such as login access
        or personalized settings.
      </p>

    </div>
  </div>
</div>

<!-- 5 -->
<div class="accordion-item custom-accordion">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#collapseFive">
      5. Third-Party Cookies and Tracking
    </button>
  </h2>

  <div id="collapseFive"
    class="accordion-collapse collapse"
    data-bs-parent="#cookieAccordion">
    <div class="accordion-body">

      <p>We may use the following third-party tools:</p>

      <ul>
        <li><strong>Google Analytics</strong> (for website performance insights)</li>
        <li><strong>Google Ads / Meta Pixel / LinkedIn Insights</strong> (for marketing performance)</li>
        <li><strong>Power BI Embed / AWS / Azure</strong> (for secure dashboard integrations)</li>
      </ul>

      <p>
        These third parties may collect anonymized information such as device type,
        location, browser version, and activity logs.
      </p>

      <p>
        They do not receive your personal identification details from Vedhunt InfoTech.
      </p>

    </div>
  </div>
</div>

<!-- 6 -->
<div class="accordion-item custom-accordion">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#collapseSix">
      6. Data Security and Confidentiality
    </button>
  </h2>

  <div id="collapseSix"
    class="accordion-collapse collapse"
    data-bs-parent="#cookieAccordion">
    <div class="accordion-body">

      <ul>
        <li>
          All cookies and analytics data are processed securely and are not linked
          to personal data unless voluntarily provided (e.g., via contact forms).
        </li>
        <li>
          We use <strong>HTTPS encryption</strong> and <strong>server-level firewalls</strong>
          to protect collected data.
        </li>
        <li>
          Data is stored securely in compliance with Indian IT regulations and GDPR.
        </li>
      </ul>

    </div>
  </div>
</div>

<!-- 7 -->
<div class="accordion-item custom-accordion">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#collapseSeven">
      7. Updates to This Policy
    </button>
  </h2>

  <div id="collapseSeven"
    class="accordion-collapse collapse"
    data-bs-parent="#cookieAccordion">
    <div class="accordion-body">

      <p>
        We may update this Cookie Policy periodically to reflect changes in
        technology, legislation, or service improvements.
      </p>

      <p>
        The latest version will always be available on this page with the
        updated <strong>“Effective Date.”</strong>
      </p>

    </div>
  </div>
</div>

<!-- 8 -->
<div class="accordion-item custom-accordion">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#collapseEight">
      8. Contact Us
    </button>
  </h2>

  <div id="collapseEight"
    class="accordion-collapse collapse"
    data-bs-parent="#cookieAccordion">
    <div class="accordion-body">

      <p>
        If you have questions about our use of cookies or this policy, please contact:
      </p>

      <ul>
        <li><strong>Email:</strong> info@vedhunt.in</li>
        <li><strong>Phone:</strong> +91 86524 10289</li>
        <li><strong>Address:</strong> Vedhunt InfoTech, Pune, Maharashtra, India</li>
      </ul>

    </div>
  </div>
</div>

        </div>

      </div>
    </div>
  </div>
</section>

  </div>
</section>
@endsection