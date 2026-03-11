@extends('frontend.layout.main')
@section('content')
<!-- ===== BANNER ===== -->
<section class="page-banner">
  <img src="images/FAQ's.png" alt="Banner">
</section>

<!-- ===== FAQ SECTION ===== -->
<section class="service-section py-5 faq-section">
  <div class="container">

    <!-- Heading Row -->
    <div class="row">
      <div class="col-12 text-center">

        <h2 class="faq-title">FAQ's</h2>
        <p class="faq-subtitle">
          Everything you need to know about our services and how we can help your business grow
        </p>

        <!-- Tabs -->
        <div class="faq-tabs">
          <button class="faq-tab active" data-tab="general">General</button>
          <button class="faq-tab" data-tab="technology">Technology</button>
          <button class="faq-tab" data-tab="development">Development</button>
          <button class="faq-tab" data-tab="marketing">Marketing</button>
          <button class="faq-tab" data-tab="reporting">Reporting</button>
          <button class="faq-tab" data-tab="services">Services</button>
          <button class="faq-tab" data-tab="automation">Automation</button>
          <button class="faq-tab" data-tab="ecommerce">E-Commerce</button>
          <button class="faq-tab" data-tab="management">Management</button>
        </div>

      </div>
    </div>

    <!-- Content Row -->
    <div class="row justify-content-center mt-4">
      <div class="col-lg-10">

        <!-- ================= GENERAL ================= -->
        <div class="faq-content active" id="general">
          <div class="accordion" id="faqAccordion">

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq1">
                  What does Vedhunt InfoTech do?
                </button>
              </h2>

              <div id="faq1"
                   class="accordion-collapse collapse show"
                   data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  <ul class="faq-list">
                    <li>Website & App Development</li>
                    <li>Digital Marketing</li>
                    <li>Accounting & MIS Reporting</li>
                    <li>Automation & Business Intelligence</li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- ================= TECHNOLOGY ================= -->
        <div class="faq-content" id="technology">
          <div class="accordion" id="technologyAccordion">

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button"
                        data-bs-toggle="collapse"
                        data-bs-target="#techFaq1">
                  What kind of automation services does Vedhunt provide?
                </button>
              </h2>

              <div id="techFaq1"
                   class="accordion-collapse collapse show"
                   data-bs-parent="#technologyAccordion">
                <div class="accordion-body">
                  <ul class="faq-list">
                    <li>Report Automation</li>
                    <li>Workflow Automation</li>
                    <li>ETL Processes</li>
                    <li>KPI & SLA Tracking</li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- ================= DEVELOPMENT ================= -->
        <div class="faq-content" id="development">
          <div class="accordion" id="developmentAccordion">

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button"
                        data-bs-toggle="collapse"
                        data-bs-target="#devFaq1">
                  What types of websites and apps does Vedhunt develop?
                </button>
              </h2>

              <div id="devFaq1"
                   class="accordion-collapse collapse show"
                   data-bs-parent="#developmentAccordion">
                <div class="accordion-body">
                  <ul class="faq-list">
                    <li>Corporate Websites</li>
                    <li>E-commerce Platforms</li>
                    <li>Mobile Apps</li>
                    <li>Custom Web Portals</li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- ================= MARKETING ================= -->
        <div class="faq-content" id="marketing">
          <div class="accordion" id="marketingAccordion">

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button"
                        data-bs-toggle="collapse"
                        data-bs-target="#marketingFaq1">
                  What digital marketing services do you offer?
                </button>
              </h2>

              <div id="marketingFaq1"
                   class="accordion-collapse collapse show"
                   data-bs-parent="#marketingAccordion">
                <div class="accordion-body">
                  <ul class="faq-list">
                    <li>SEO</li>
                    <li>Google Ads / PPC</li>
                    <li>Social Media Marketing</li>
                    <li>Content Marketing</li>
                    <li>Analytics & Optimization</li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- ================= REPORTING ================= -->
<div class="faq-content" id="reporting">

  <div class="accordion mt-4" id="reportingAccordion">

    <!-- FAQ 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button"
                data-bs-toggle="collapse"
                data-bs-target="#reportingFaq1">

          What is MIS reporting and why is it important?

        </button>
      </h2>

      <div id="reportingFaq1"
           class="accordion-collapse collapse show"
           data-bs-parent="#reportingAccordion">

        <div class="accordion-body">

          <p>
            <strong>MIS (Management Information System)</strong> reporting provides
            decision-makers with real-time insights across operations, finance,
            and performance.
          </p>

          <p>
            Vedhunt automates MIS dashboards in <strong>Power BI</strong>,
            offering instant visibility and reducing manual reporting dependency.
          </p>

        </div>
      </div>
    </div>

    <!-- FAQ 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#reportingFaq2">

          What tools does Vedhunt use for analytics and dashboards?

        </button>
      </h2>

      <div id="reportingFaq2"
           class="accordion-collapse collapse"
           data-bs-parent="#reportingAccordion">

        <div class="accordion-body">

          <p>We primarily use:</p>

          <ul class="faq-list">
            <li><strong>Power BI</strong> for data visualization</li>
            <li><strong>SQL</strong> for data processing</li>
            <li><strong>Python</strong> for automation & machine learning</li>
            <li><strong>Excel VBA / API Integrations</strong> for specialized automation</li>
          </ul>

          <p>
            Our dashboards are tailored for <strong>accuracy, speed, and executive clarity.</strong>
          </p>

        </div>
      </div>
    </div>

  </div>

</div>

<!-- ================= SERVICES ================= -->
<div class="faq-content" id="services">

  <div class="accordion mt-4" id="servicesAccordion">

    <!-- FAQ 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button"
                data-bs-toggle="collapse"
                data-bs-target="#servicesFaq1">

          How does Vedhunt support financial teams?

        </button>
      </h2>

      <div id="servicesFaq1"
           class="accordion-collapse collapse show"
           data-bs-parent="#servicesAccordion">

        <div class="accordion-body">

          <p>
            We help businesses streamline accounting and reporting by:
          </p>

          <ul class="faq-list">
            <li>Automating <strong>P&L, Cash Flow, and Forecast Reports</strong></li>
            <li>Integrating Accounting Systems with BI Tools</li>
            <li>Building <strong>Budget vs Actual Dashboards</strong></li>
            <li>Generating Auto MIS Reports & KPI Trackers</li>
          </ul>

          <p>
            We ensure full transparency and audit-readiness through automation.
          </p>

        </div>
      </div>
    </div>

    <!-- FAQ 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#servicesFaq2">

          Can Vedhunt handle multi-entity or multi-location reporting?

        </button>
      </h2>

      <div id="servicesFaq2"
           class="accordion-collapse collapse"
           data-bs-parent="#servicesAccordion">

        <div class="accordion-body">

          <p>
            Yes — we design <strong>consolidated dashboards</strong> that unify
            data from multiple locations, departments, or entities into
            one centralized Power BI view.
          </p>

        </div>
      </div>
    </div>

  </div>

</div>

<!-- ================= AUTOMATION ================= -->
<div class="faq-content" id="automation">

  <div class="accordion mt-4" id="automationAccordion">

    <!-- FAQ 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button"
                data-bs-toggle="collapse"
                data-bs-target="#automationFaq1">

          How does Vedhunt help healthcare vendors or insurance intermediaries?

        </button>
      </h2>

      <div id="automationFaq1"
           class="accordion-collapse collapse show"
           data-bs-parent="#automationAccordion">

        <div class="accordion-body">

          <p>
            We automate the entire reporting and analytics ecosystem for
            healthcare vendors, including:
          </p>

          <ul class="faq-list">
            <li>Daily Production & Intraday Reports</li>
            <li>Lab Capture & Claim Accuracy Reports</li>
            <li>SLA & Performance Dashboards</li>
            <li>Auto-Generated Reports Delivered via sFTP</li>
          </ul>

          <p>
            Our frameworks improve <strong>data accuracy, compliance, and client transparency.</strong>
          </p>

        </div>
      </div>
    </div>

    <!-- FAQ 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#automationFaq2">

          Is patient or insurance data handled securely?

        </button>
      </h2>

      <div id="automationFaq2"
           class="accordion-collapse collapse"
           data-bs-parent="#automationAccordion">

        <div class="accordion-body">

          <p>
            Yes.
          </p>

          <p>
            We maintain strict <strong>HIPAA and GDPR compliance</strong> standards,
            with <strong>encrypted data transfer and restricted access</strong>
            for sensitive information.
          </p>

        </div>
      </div>
    </div>

  </div>

</div>

<!-- ================= E-COMMERCE ================= -->
<div class="faq-content" id="ecommerce">

  <div class="accordion mt-4" id="ecommerceAccordion">

    <!-- FAQ 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button"
                data-bs-toggle="collapse"
                data-bs-target="#ecommerceFaq1">

          What can Vedhunt do for E-Commerce businesses?

        </button>
      </h2>

      <div id="ecommerceFaq1"
           class="accordion-collapse collapse show"
           data-bs-parent="#ecommerceAccordion">

        <div class="accordion-body">

          <p>
            We provide <strong>end-to-end solutions</strong> including:
          </p>

          <ul class="faq-list">
            <li>Website Development (Shopify, WooCommerce, Custom)</li>
            <li>Digital Marketing (Google, Meta, LinkedIn)</li>
            <li>Automation (Inventory, Sales, Marketing Reports)</li>
            <li>Accounting & MIS Integration</li>
          </ul>

          <p>
            Our goal: convert data into <strong>profitable growth insights.</strong>
          </p>

        </div>
      </div>
    </div>

    <!-- FAQ 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#ecommerceFaq2">

          Can you integrate Power BI with E-Commerce platforms?

        </button>
      </h2>

      <div id="ecommerceFaq2"
           class="accordion-collapse collapse"
           data-bs-parent="#ecommerceAccordion">

        <div class="accordion-body">

          <p>
            Yes. We integrate <strong>Power BI</strong> with Shopify, Magento,
            WooCommerce, or custom APIs — enabling live dashboards for
            sales, ROI, and fulfillment metrics.
          </p>

        </div>
      </div>
    </div>

  </div>

</div>

<!-- ================= MANAGEMENT ================= -->
<div class="faq-content" id="management">

  <div class="accordion mt-4" id="managementAccordion">

    <!-- FAQ 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button"
                data-bs-toggle="collapse"
                data-bs-target="#managementFaq1">

          How does Vedhunt begin a new project?

        </button>
      </h2>

      <div id="managementFaq1"
           class="accordion-collapse collapse show"
           data-bs-parent="#managementAccordion">

        <div class="accordion-body">

          <p>We follow a structured engagement process:</p>

          <ol class="faq-list">
            <li><strong>Discovery Call:</strong> Understand your business and goals.</li>
            <li><strong>Proposal:</strong> Define scope, deliverables, and timelines.</li>
            <li><strong>Development & Implementation:</strong> Design and execution.</li>
            <li><strong>Testing & Review:</strong> Quality assurance and refinements.</li>
            <li><strong>Go Live + Ongoing Support.</strong></li>
          </ol>

        </div>
      </div>
    </div>

    <!-- FAQ 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#managementFaq2">

          What post-implementation support do you provide?

        </button>
      </h2>

      <div id="managementFaq2"
           class="accordion-collapse collapse"
           data-bs-parent="#managementAccordion">

        <div class="accordion-body">

          <p>We offer comprehensive support including:</p>

          <ul class="faq-list">
            <li>Ongoing maintenance and bug fixes</li>
            <li>Dashboard refresh monitoring</li>
            <li>Data accuracy audits</li>
            <li>Continuous process optimization</li>
            <li>Optional monthly retainer for automation & analytics upkeep</li>
          </ul>

        </div>
      </div>
    </div>

  </div>

</div>

      </div>
    </div>

  </div>
</section>

<section class="contact-cta-section">
  <div class="container-fluid p-0">
    <div class="row g-0">

      <!-- LEFT SIDE -->
      <div class="col-lg-6 contact-left">
        <div class="contact-left-content">
          <h2><i class="fa-solid fa-phone"></i> Still Have Questions?</h2>

          <h5>Contact us for more information</h5>

          <p>
            Our team is happy to help you understand how automation,
            analytics, and marketing can simplify your business operations.
          </p>

          <ul class="contact-info">
            <li><i class="fa-solid fa-envelope"></i> Email: <span>info@vedhunt.in</span></li>
            <li><i class="fa-solid fa-phone"></i> Call: +91 86524 10289</li>
            <li><i class="fa-solid fa-globe"></i> Website: <span>www.vedhunt.in</span></li>
          </ul>

          <p class="tagline">
            Vedhunt InfoTech — Your Partner in Smart, Scalable, and Ethical Digital Transformation.
          </p>
        </div>
      </div>

      <!-- RIGHT SIDE FORM -->
      <div class="col-lg-6 contact-right">
        <div class="form-box">

          <p class="mini-title">DON’T HESITATE TO ASK</p>
          <h2>Any Other Question?</h2>

          <form>
            <div class="form-group">
              <input type="text" placeholder="Your Name">
            </div>

            <div class="form-group">
              <input type="email" placeholder="Your Email">
            </div>

            <div class="form-group">
              <textarea rows="3" placeholder="Your Question"></textarea>
            </div>

            <button type="submit" class="submit-btn">SUBMIT NOW</button>
          </form>

        </div>
      </div>

    </div>
  </div>
</section>

@endsection