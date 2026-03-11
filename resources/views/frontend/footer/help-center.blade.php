@extends('frontend.layout.main')
@section('content')
<!-- ===== BANNER ===== -->
<section class="page-banner">
  <img src="images/help-center.png" alt="MIS Banner" style="width:100%;">
</section>

<!-- ===== HELP CENTER INTRO ===== -->
<section class="service-section py-5">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-10 text-center">

<div class="service-icon mb-3">🛠️</div>

<h2 class="service-title mb-3">
Help Center & Support
</h2>

<p class="service-subtitle mb-4">
We're Here to Help You — Anytime, Anywhere.
</p>

<p class="service-text">
At <strong>Vedhunt InfoTech</strong>, our relationship with clients doesn’t end after delivery — it begins there.
We provide <strong>end-to-end support</strong>, ensuring your systems, automation, dashboards, and digital platforms continue performing at their best.
</p>

<p class="service-text">
Whether you’re an existing client or exploring our services, this Help Center is your go-to destination.
</p>

</div>
</div>
</div>
</section>


<!-- ===== QUICK SUPPORT ===== -->
<section class="service-section py-5">

<div class="container">

<div class="row mb-4">
<div class="col-12 text-center">
<h2 class="support-title">🔎 Quick Support Categories</h2>
</div>
</div>


<div class="row">

<!-- LEFT ACCORDION -->
<div class="col-lg-6">

<div class="accordion" id="supportAccordion">


<!-- Item 1 -->
<div class="accordion-item">

  <h2 class="accordion-header">

    <button class="accordion-button"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#support1">

      Technical Support

    </button>

  </h2>

  <div id="support1"
    class="accordion-collapse collapse show"
    data-bs-parent="#supportAccordion">

    <div class="accordion-body">

      <p>
        For assistance with your IT solutions, website, app, or automation system.
      </p>

      <strong>Common Requests:</strong>

      <ul>
        <li>Power BI / SQL / Python automation issues</li>
        <li>Dashboard refresh or access problems</li>
        <li>System downtime or API integration queries</li>
        <li>Report delivery or sFTP connection issues</li>
        <li>Development / Hosting / Domain support</li>
      </ul>

      <!-- ADD THIS -->
      <p class="mt-3 mb-1">
        📩 Email: <span style="color:#ff6a00;font-weight:600;">info@vedhunt.in</span>
      </p>

      <p>
        🕐 Response Time: <strong>Within 24 business hours</strong>
      </p>

    </div>

  </div>

</div>

<!-- Item 2 -->
<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#support2">

MIS & Reporting Support

</button>

</h2>

<div id="support2"
class="accordion-collapse collapse"
data-bs-parent="#supportAccordion">

<div class="accordion-body">

<p>
  Get help with analytics dashboards, report accuracy, or data discrepancies.
  </p>

<p>
  <strong>We Help You With:</strong>
</p>

      <ul>
        <li>Data refresh or source connection issues</li>
        <li>Dashboard layout or filter modification</li>
        <li>Custom metric creation (KPIs / Forecasts)</li>
        <li>Export or scheduling assistance</li>
      </ul>

      <!-- ADD THIS -->
      <p class="mt-3 mb-1">
        📩 <strong>Dedicated MIS Helpdesk:</strong>  info@vedhunt.in
      </p>

</div>

</div>

</div>


<!-- Item 3 -->
<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#support3">

Automation & BI Assistance

</button>

</h2>

<div id="support3"
class="accordion-collapse collapse"
data-bs-parent="#supportAccordion">

<div class="accordion-body">

<strong>Facing issues with your automated workflows or 
  scripts? Our experts can assist.</strong>

  <p>
    <strong>Support Includes:</strong>
  </p>

   <ul>
        <li>SQL query errors or timeout issues</li>
        <li>Python script execution problems</li>
        <li>Power BI gateway setup or credential reset</li>
        <li>Auto-report delivery or scheduled job failures</li>
      </ul>

            <!-- ADD THIS -->
      <p class="mt-3 mb-1">
        📩 <strong>Dedicated Automation team:</strong>  info@vedhunt.in
      </p>

</div>

</div>

<!-- Item 4 -->
<div class="accordion-item">

  <h2 class="accordion-header">

    <button class="accordion-button"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#support4">

      Marketing & Media Support

    </button>

  </h2>

  <div id="support1"
    class="accordion-collapse collapse show"
    data-bs-parent="#supportAccordion">

    <div class="accordion-body">

      <p>
        <strong>Need help managing or updating your digital marketing campaigns?</strong>
      </p>

      <strong>Support Includes:</strong>

      <ul>
        <li>Google Ads / Meta Ads performance tracking</li>
        <li>Campaign setup or optimization requests</li>
        <li>Social media post scheduling</li>
        <li>Ad creative or content updates</li>

      </ul>

      <!-- ADD THIS -->
      <p class="mt-3 mb-1">
        📩 Email: <span style="color:#ff6a00;font-weight:600;">info@vedhunt.in</span>
      </p>

      <p>
        🕐 Response Time: <strong>Within 24 business hours</strong>
      </p>

    </div>

  </div>

</div>

<!--Item 5-->

<div class="accordion" id="supportAccordion"></div>
<div class="accordion-item">

  <h2 class="accordion-header">

    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#support5">

      Finance & Account Queries

    </button>

  </h2>

  <div id="support5"
    class="accordion-collapse collapse"
    data-bs-parent="#supportAccordion">

    <div class="accordion-body">

      <p>
        <strong>For invoices, billing clarifications, or payment-related support.</strong> 
      </p>

      <strong>Support Includes:</strong>

      <ul>
        <li>Invoice or contract details</li>
        <li>Payment confirmation or refund queries</li>
        <li>Tax documentation or vendor registration</li>
        <li>Retainer plan renewals</li>
      </ul>

      <p class="mt-3">
        📩 <strong>Email</strong>
        <span style="color:#ff6a00;font-weight:600;">
          info@vedhunt.in
        </span>
      </p>

    </div>

  </div>

</div>

<!--Item 6-->

<div class="accordion-item">

  <h2 class="accordion-header">

    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#support6">

      Client Onboarding & Training

    </button>

  </h2>

  <div id="support6"
    class="accordion-collapse collapse"
    data-bs-parent="#supportAccordion">

    <div class="accordion-body">

      <p>
        <strong>We ensure you're comfortable using your dashboards, automation tools, or digital platforms.</strong> 
      </p>

      <strong>We Provide:</strong>

      <ul>
        <li>Personalized product walkthroughs</li>
        <li>Video training sessions for Power BI / SQL usage</li>
        <li>Knowledge base documentation</li>
        <li>Post-deployment training for client teams</li>
      </ul>

      <p class="mt-3">
        📞 Schedule a training session:
        <span style="color:#ff6a00;font-weight:600;">
          info@vedhunt.in
        </span>
      </p>

    </div>

  </div>

</div>

<!--Item 7-->

<div class="accordion-item">

  <h2 class="accordion-header">

    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#support7">

      Knowledge Base

    </button>

  </h2>

  <div id="support7"
    class="accordion-collapse collapse"
    data-bs-parent="#supportAccordion">

    <div class="accordion-body">

      <p>
        <strong>Explore our growing repository of guides, FAQs, and step-by-step instructions.</strong>
      </p>

      <strong>Popular Topics:</strong>

      <ul>
        <li>“How to Access Your Power BI Dashboard”</li>
        <li>“How to Reset sFTP Credentials”</li>
        <li>“How to Automate Report Delivery”</li>
        <li>“Troubleshooting Python Automation Scripts”</li>
        <li>“How to Request a Dashboard Customization”</li>
      </ul>

      <p class="mt-3">
        📚 Visit:
        <a href="https://www.vedhunt.in/help-center/knowledgebase"
           style="color:#ff6a00;font-weight:600;text-decoration:none;">
           www.vedhunt.in/help-center/knowledgebase
        </a>
      </p>

    </div>

  </div>

</div>
</div>


</div>
</div>








<!-- RIGHT FORM -->
<div class="col-lg-6">

<form>

<div class="row">

<div class="col-md-6 mb-3">
<input type="text" class="form-control support-input" placeholder="Your Full Name">
</div>

<div class="col-md-6 mb-3">
<input type="text" class="form-control support-input" placeholder="Company Name">
</div>

<div class="col-md-6 mb-3">
<input type="email" class="form-control support-input" placeholder="Email">
</div>

<div class="col-md-6 mb-3">
<input type="text" class="form-control support-input" placeholder="Contact Number">
</div>

<div class="col-md-6 mb-3">
<select class="form-control support-input">
<option>Issue Category</option>
<option>Technical</option>
<option>MIS</option>
<option>Automation</option>
</select>
</div>

<div class="col-md-6 mb-3">
<select class="form-control support-input">
<option>Priority</option>
<option>High</option>
<option>Medium</option>
<option>Low</option>
</select>
</div>

<div class="col-12 mb-3">
<textarea class="form-control support-input"
rows="5"
placeholder="Issue Description"></textarea>
</div>

<div class="col-12">
<button class="support-btn">
Book Free Consultation
</button>
</div>

</div>

</form>

</div>

</div>
</div>

</section>

<!-- PRIORITY SLA TABLE -->

<section class="service-section py-5">

  <div class="container">

    <div class="row">

      <div class="col-lg-12">

        <h2 class="sla-heading">
          🔐 Support SLA (Service Level Agreement)
        </h2>

      </div>

    </div>

  </div>

</section>

<section class="support-sla py-5">
<div class="container">

<div class="table-responsive">
<table class="table sla-table">

<thead>
<tr>
<th>Priority Level</th>
<th>Example Issue</th>
<th>Response Time</th>
<th>Resolution Window</th>
</tr>
</thead>

<tbody>

<tr>
<td><strong>Critical (P1)</strong></td>
<td>Automation Failure / Dashboard Down</td>
<td>1 Hour</td>
<td>Within 4–6 Hours</td>
</tr>

<tr>
<td><strong>High (P2)</strong></td>
<td>Data Discrepancy / Script Delay</td>
<td>4 Hours</td>
<td>Within 1 Business Day</td>
</tr>

<tr>
<td><strong>Normal (P3)</strong></td>
<td>Report Format / Visual Enhancement</td>
<td>12 Hours</td>
<td>Within 2 Business Days</td>
</tr>

<tr>
<td><strong>Low (P4)</strong></td>
<td>Non-urgent Queries / Suggestions</td>
<td>24 Hours</td>
<td>Within 3 Business Days</td>
</tr>

</tbody>

</table>
</div>

</div>
</section>



<!-- WHY VEDHUNT SUPPORT -->
<section class="service-section py-5">

  <div class="container">

    <div class="row">

      <div class="col-lg-12">

        <h2 class="why-heading">
          🌟 Why Vedhunt Support?
        </h2>

        <div class="why-list">

          <div class="why-row">
            <i class="fa-solid fa-bullseye"></i>
            <span>Dedicated experts for each service vertical</span>
          </div>

          <div class="why-row">
            <i class="fa-solid fa-compass"></i>
            <span>Transparent escalation process</span>
          </div>

          <div class="why-row">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Clear SLAs and progress tracking</span>
          </div>

          <div class="why-row">
            <i class="fa-solid fa-plug"></i>
            <span>Secure issue handling via encrypted channels</span>
          </div>

          <div class="why-row">
            <i class="fa-solid fa-chart-simple"></i>
            <span>Continuous improvement through feedback</span>
          </div>

        </div>

        <p class="why-footer">
          <strong><em>We don’t just fix — we optimize.</em></strong>
        </p>

      </div>

    </div>

  </div>

</section>

<!-- NEED IMMEDIATE HELP -->
<section class="service-section py-5 urgent-help-section">

  <div class="container">

    <div class="row">

      <div class="col-lg-12 text-center">

        <h2 class="urgent-heading">
          📣 Need Immediate Help?
        </h2>

        <p class="urgent-subtext">
          For urgent issues or active projects:
        </p>

        <p class="urgent-contact">
          📞 Call / WhatsApp: 
          <strong>+91 86524 10289</strong>
        </p>

        <p class="urgent-contact">
          📧 Email: 
          <a href="mailto:info@vedhunt.in">info@vedhunt.in</a>
        </p>

      </div>

    </div>

  </div>

</section>



<!-- PARTNER SUPPORT -->
<section class="service-section py-5 partner-support-section">

  <div class="container">

    <div class="row">

      <div class="col-lg-12 text-center">

        <h2 class="partner-heading">
          🚀 Partner Support
        </h2>

        <p class="partner-subtext">
          For enterprise clients and strategic collaborations:
        </p>

        <p class="partner-contact">
          🤝 Contact: 
          <span>info@vedhunt.in</span>
        </p>

        <p class="partner-footer">
          Vedhunt InfoTech — Empowering Businesses with Reliable, 
          Scalable & Always-Active Support.
        </p>

      </div>

    </div>

  </div>

</section>

@endsection