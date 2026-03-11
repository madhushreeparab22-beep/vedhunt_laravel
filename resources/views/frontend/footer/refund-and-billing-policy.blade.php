@extends('frontend.layout.main')
@section('content')
<!-- ===== BANNER ===== -->
<section class="page-banner">
  <img src="images/refund.png" alt="Banner">
</section>

<!-- Refund & Billing Policy Section -->
<section class="policy-section py-5">
  <div class="container">

    <div class="row align-items-start">

      <!-- Left Side -->
      <div class="col-lg-6">
        <p class="small text-orange mb-2">
          Effective Date: 01-Jan-2021 | Last Updated: 16-Oct-2025
        </p>

        <h1 class="policy-title">
          Refund & Billing Policy
        </h1>
      </div>

      <!-- Right Side -->
      <div class="col-lg-6">
        <p>
          At <strong>Vedhunt InfoTech</strong>, we are committed to delivering 
          high-quality, customized solutions that add measurable value 
          to our clients’ businesses.
        </p>

        <p>
          Our services are <strong>intellectual and time-based</strong>, 
          meaning they involve professional expertise, research, planning, 
          and effort invested from the moment a project begins.
        </p>

        <p>
          For this reason, our billing and refund policy is designed to 
          maintain fairness, transparency, and mutual respect between 
          Vedhunt InfoTech and our clients.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Scope Section -->
<div class="container mt-5">
  <div class="accordion" id="refundAccordion">

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#scopeRefund">
          1. Scope
        </button>
      </h2>

      <div id="scopeRefund"
        class="accordion-collapse collapse show">

        <div class="accordion-body">

          <p>
            This policy applies to all professional services offered by 
            Vedhunt InfoTech, including:
          </p>

          <ul class="policy-list">
            <li>Website & App Development</li>
            <li>Digital Marketing & Social Media Management</li>
            <li>Automation (SQL / Power BI / Python)</li>
            <li>MIS & Reporting Services</li>
            <li>Accounting & Financial Services</li>
            <li>Data Analytics, AI, and Consulting Projects</li>
          </ul>

        </div>
      </div>
    </div>

    <!-- 2. Billing Terms -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#billingTerms">
      2. Billing Terms
    </button>
  </h2>

  <div id="billingTerms"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <h6 class="fw-bold">1. Quotation & Agreement</h6>
      <ul class="policy-list">
        <li>Every project or engagement is initiated after a written quotation, proposal, or agreement is mutually approved.</li>
        <li>The scope of work, timeline, and payment schedule are clearly defined before commencement.</li>
      </ul>

      <h6 class="fw-bold mt-3">2. Advance Payment</h6>
      <ul class="policy-list">
        <li>Projects typically begin with an advance payment (as mentioned in the quotation or agreement).</li>
        <li>The advance is considered a confirmation of engagement and allocation of dedicated resources.</li>
      </ul>

      <h6 class="fw-bold mt-3">3. Milestone-Based Billing</h6>
      <ul class="policy-list">
        <li>Depending on the project type, billing may occur at key milestones, deliverable completion, or on a monthly retainer basis.</li>
        <li>All invoices are shared electronically, inclusive of applicable taxes (GST or others).</li>
      </ul>

      <h6 class="fw-bold mt-3">4. Accepted Payment Methods</h6>
      <ul class="policy-list">
        <li>Bank Transfer (NEFT / RTGS / IMPS)</li>
        <li>UPI / Payment Gateway</li>
        <li>International Wire Transfer (for overseas clients)</li>
      </ul>

    </div>
  </div>
</div>

<!-- 3. No Refund Policy -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#noRefund">
      3. No Refund Policy
    </button>
  </h2>

  <div id="noRefund"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <p>
        Vedhunt InfoTech follows a <strong>strict No Refund Policy</strong> for all its professional services.
      </p>

      <p>
        This is because our services involve significant intellectual effort, skilled manpower, and time investments that begin 
        <strong>immediately upon project initiation.</strong>
      </p>

      <h6 class="fw-bold mt-3">We do not offer refunds for:</h6>
      <ul class="policy-list">
        <li>Projects where any stage of design, development, or setup has commenced.</li>
        <li>Completed milestones, approved deliverables, or ongoing work-in-progress.</li>
        <li>Retainer, subscription, or maintenance plans once service has started.</li>
        <li>Third-party costs (e.g., domain, hosting, ad spend, software licenses, API integrations).</li>
      </ul>

      <h6 class="fw-bold mt-3">However, we assure you that:</h6>
      <ul class="policy-list">
        <li>Every project is executed with clear communication and transparency.</li>
        <li>In case of dissatisfaction, Vedhunt will work collaboratively to review, revise, or realign deliverables within the agreed scope.</li>
        <li>If a delay or issue arises due to our side, we will <strong>rectify or adjust timelines</strong> — instead of processing refunds.</li>
      </ul>

      <p class="fst-italic mt-3">
        Our priority is long-term client satisfaction, not one-time transactions.
      </p>

    </div>
  </div>
</div>

<!-- 4. Project Cancellation -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#projectCancellation">
      4. Project Cancellation
    </button>
  </h2>

  <div id="projectCancellation"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <p>
        Clients may request cancellation by written notice 
        (email to <strong>info@vedhunt.in</strong>).
      </p>

      <p>In such cases:</p>

      <ul class="policy-list">
        <li>Work completed up to the date of cancellation will be <strong>billed in full.</strong></li>
        <li>Advance payments already received are <strong>non-refundable</strong>.</li>
        <li>If any external vendor costs have been incurred (e.g., ads, hosting, tools), these will also be chargeable.</li>
      </ul>

      <p>
        Vedhunt may, at its discretion, pause or reschedule the project rather than cancel it, depending on the client’s circumstances.
      </p>

    </div>
  </div>
</div>

<!-- 5. Billing Disputes -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#billingDisputes">
      5. Billing Disputes
    </button>
  </h2>

  <div id="billingDisputes"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <p>
        We value transparency. If you notice any discrepancy or have a concern regarding your invoice:
      </p>

      <ul class="policy-list">
        <li>Please inform us within <strong>7 business days</strong> of invoice issuance.</li>
        <li>Our accounts team will review and respond within <strong>5 business days.</strong></li>
        <li>Any approved credit or adjustment (if applicable) will appear in the next billing cycle.</li>
      </ul>

    </div>
  </div>
</div>

<!-- 6. Project Scope & Additional Work -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#projectScope">
      6. Project Scope & Additional Work
    </button>
  </h2>

  <div id="projectScope"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <ul class="policy-list">
        <li>Any change in requirements or additional requests beyond the agreed scope will be treated as a <strong>Change Request (CR)</strong>.</li>
        <li>A revised quotation will be shared before proceeding.</li>
      </ul>

      <p>
        New timelines or billing will be confirmed in writing to ensure transparency.
      </p>

    </div>
  </div>
</div>

<!-- 7. Non-Payment & Service Suspension -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#nonPayment">
      7. Non-Payment & Service Suspension
    </button>
  </h2>

  <div id="nonPayment"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <ul class="policy-list">
        <li>Payments not received within the due date may result in temporary suspension of services or client portal access.</li>
        <li>Services will resume once the outstanding amount is settled.</li>
        <li>Repeated non-payment may lead to permanent termination of services and forfeiture of data or access credentials.</li>
      </ul>

    </div>
  </div>
</div>

<!-- 8. Taxes & Compliance -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#taxCompliance">
      8. Taxes & Compliance
    </button>
  </h2>

  <div id="taxCompliance"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <ul class="policy-list">
        <li>All invoices are issued in accordance with the <strong>GST Act, 2017 (India)</strong>.</li>
        <li>TDS (Tax Deducted at Source) must be deposited by the client as per Income Tax guidelines.</li>
        <li>International clients are billed in USD or INR, and bank or conversion fees are borne by the client.</li>
      </ul>

    </div>
  </div>
</div>

<!-- 9. International Clients -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#internationalClients">
      9. International Clients
    </button>
  </h2>

  <div id="internationalClients"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <p>For overseas clients:</p>

      <ul class="policy-list">
        <li>Payments are accepted via secure channels (Wire Transfer / PayPal / Authorized Gateways).</li>
        <li>No refunds are permitted once the project begins, irrespective of currency or jurisdiction.</li>
        <li>In case of unavoidable disputes, Vedhunt will review on a goodwill basis but not as a liability.</li>
      </ul>

    </div>
  </div>
</div>

<!-- 10. Commitment to Fairness -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#commitmentFairness">
      10. Commitment to Fairness
    </button>
  </h2>

  <div id="commitmentFairness"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <p>
        While refunds are not possible due to the nature of our work,
        <strong>Vedhunt InfoTech</strong> is committed to maintaining transparency and fairness:
      </p>

      <ul class="policy-list">
        <li>All project efforts and deliverables are traceable and documented.</li>
        <li>Clients are updated at every milestone for clarity.</li>
        <li>If any genuine concern arises, our management team personally reviews it to find a practical, fair solution.</li>
      </ul>

      <p class="fst-italic mt-3">
        We don’t process refunds — we solve problems, fix gaps, and deliver value until you're satisfied.
      </p>

    </div>
  </div>
</div>

<!-- 11. Contact for Billing Support -->
<div class="accordion-item">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#billingSupport">
      11. Contact for Billing Support
    </button>
  </h2>

  <div id="billingSupport"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <p>For any billing, payment, or cancellation-related queries, please reach out to:</p>

      <ul class="policy-list">
        <li><strong>Email:</strong> info@vedhunt.in</li>
        <li><strong>Phone:</strong> +91 86524 10289</li>
        <li><strong>Address:</strong> Vedhunt InfoTech, Pune, Maharashtra, India</li>
      </ul>

    </div>
  </div>
</div>

<!-- 12. Final Statement -->
<div class="accordion-item mb-5">
  <h2 class="accordion-header">
    <button class="accordion-button collapsed"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#finalStatement">
      12. Final Statement
    </button>
  </h2>

  <div id="finalStatement"
    class="accordion-collapse collapse show">

    <div class="accordion-body">

      <p>
        By engaging with <strong>Vedhunt InfoTech</strong>, you acknowledge and agree to this Refund & Billing Policy.
      </p>

      <p>
        This approach ensures fairness to all — respecting the time, skill, and dedication invested by our team while maintaining transparency for our clients.
      </p>

      <p class="fw-bold mt-3">
        Vedhunt InfoTech — Committed to building value-driven partnerships, not just projects.
      </p>

      <p>
        Every hour we spend is invested in your success.
      </p>

    </div>
  </div>
</div>

  </div>
</div>
@endsection