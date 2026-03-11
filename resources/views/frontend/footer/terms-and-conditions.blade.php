@extends('frontend.layout.main')
@section('content')
<!-- ===== BANNER ===== -->
<section class="page-banner">
  <img src="images/terms-and-condition.png" alt="Banner">
</section>

<section class="service-section py-5">

  <div class="container">

    <div class="row align-items-center">

      <!-- LEFT SIDE -->
      <div class="col-lg-6">

        <div class="policy-date mb-2">
          Effective Date: 01-Jan-2021  
          Last Updated: 16-Oct-2025
        </div>

        <h1 class="policy-title mb-4">
          Terms & Conditions
        </h1>

      </div>


      <!-- RIGHT SIDE -->
      <div class="col-lg-6">

        <div class="policy-text">

          <p>
            Vedhunt InfoTech (“we,” “our,” or “us”) By accessing our website
             www.vedhunt.in, using our services, or accessing the Vedhunt Client Portal, 
             you agree to comply with and be bound by these Terms & Conditions.
          </p>

          <p>
            Please read them carefully before using any of our services.
            If you do not agree to these Terms, you may not access or use our website or services.
          </p>

        </div>

      </div>

    </div>

  </div>

</section>


<section class="service-section py-5">
  <div class="container">
    
    <div class="row justify-content-center">
      <div class="col-lg-10">

        <div class="accordion" id="termsAccordion">

          <!-- 1 -->
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapseOne">
                1. Legal Entity & Applicability
              </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show"
                 data-bs-parent="#termsAccordion">
              <div class="accordion-body">
                <p><strong>Vedhunt InfoTech is an Information Technology and Business Process 
                  Solutions provider operating under Indian law.These Terms govern:</strong></p>
                <ul>
                  <li>The use of our website and digital platforms.</li>
                  <li>The engagement of our services, including website/app development, 
                    digital marketing, automation, analytics, MIS reporting, and accounting-related solutions.</li>
                  <li>Access to the Vedhunt Client Portal and any associated systems.</li>
                </ul>
                <p>
                  These Terms apply to all users — clients, visitors, employees, 
                  contractors, and partners — who access or use Vedhunt InfoTech’s resources.
                </p>
              </div>
            </div>
          </div>

          <!-- 2. Acceptance of Terms -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingTwo">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseTwo"
            aria-expanded="false"
            aria-controls="collapseTwo">
      2. Acceptance of Terms
    </button>
  </h2>

  <div id="collapseTwo"
       class="accordion-collapse collapse"
       aria-labelledby="headingTwo"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">
      <p><strong>By using this website, registering for services, or signing a project agreement, you acknowledge that:</strong></p>

      <ul>
        <li>You have read, understood, and agreed to these Terms.</li>
        <li>You are authorized to act on behalf of the entity you represent (if applicable).</li>
        <li>You consent to the collection and processing of data as per our Privacy Policy.</li>
      </ul>

      <p>If you are entering into this agreement on behalf of a company or organization, you represent that you have the authority to bind such entity.</p>
    </div>

  </div>
</div>

<!-- 3. Services Overview -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingThree">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseThree"
            aria-expanded="false"
            aria-controls="collapseThree">
      3. Services Overview
    </button>
  </h2>

  <div id="collapseThree"
       class="accordion-collapse collapse"
       aria-labelledby="headingThree"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">
      <p><strong>Vedhunt InfoTech provides:</strong></p>

      <ul>
        <li>Website & App Development</li>
        <li>Digital Marketing and Social Media Management</li>
        <li>Automation (SQL, Power BI, Python) and Data Analytics</li>
        <li>MIS & Reporting Services</li>
        <li>Accounting & Financial Analytics</li>
        <li>Business Process Optimization and Consultation</li>
      </ul>

      <p>
        Each service may have its own scope, deliverables, timelines, and payment terms 
        defined in a separate agreement or proposal.
      </p>
    </div>

  </div>
</div>

<!-- 4. Client Responsibilities -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingFour">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseFour"
            aria-expanded="false"
            aria-controls="collapseFour">
      4. Client Responsibilities
    </button>
  </h2>

  <div id="collapseFour"
       class="accordion-collapse collapse"
       aria-labelledby="headingFour"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">
      <p><strong>Clients are responsible for:</strong></p>

      <ul>
        <li>Providing accurate and complete project-related data, credentials, and documentation.</li>
        <li>Ensuring that shared information, files, and content do not infringe upon any intellectual property rights or laws.</li>
        <li>Maintaining confidentiality of login credentials and client portal access.</li>
        <li>Reviewing and approving deliverables within agreed timelines.</li>
        <li>Complying with applicable laws, including data protection and privacy regulations.</li>
      </ul>

      <p>
        Failure to cooperate or provide required inputs may result in project delays 
        or additional charges.
      </p>
    </div>

  </div>
</div>

<!-- 5. Intellectual Property Rights -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingFive">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseFive"
            aria-expanded="false"
            aria-controls="collapseFive">
      5. Intellectual Property Rights
    </button>
  </h2>

  <div id="collapseFive"
       class="accordion-collapse collapse"
       aria-labelledby="headingFive"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p><strong>1. Ownership of Work:</strong></p>
      <ul>
        <li>
          All source code, designs, documents, dashboards, and related deliverables 
          created by Vedhunt InfoTech remain the company’s intellectual property 
          until full payment is received.
        </li>
        <li>
          Upon payment completion, ownership of final deliverables (as per the agreement) 
          transfers to the client, excluding pre-existing code, frameworks, or proprietary tools.
        </li>
      </ul>

      <p><strong>2. Trademarks and Branding:</strong></p>
      <ul>
        <li>
          Vedhunt InfoTech trademarks, logos, and brand assets cannot be used 
          without prior written consent.
        </li>
      </ul>

      <p><strong>3. Client Data:</strong></p>
      <ul>
        <li>Client-provided content and data remain the property of the client.</li>
        <li>
          Vedhunt only uses such data to deliver services or as legally required.
        </li>
      </ul>

    </div>
  </div>
</div>

<!-- 6. Confidentiality -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingSix">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseSix"
            aria-expanded="false"
            aria-controls="collapseSix">
      6. Confidentiality
    </button>
  </h2>

  <div id="collapseSix"
       class="accordion-collapse collapse"
       aria-labelledby="headingSix"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">
      <p><strong>Both Vedhunt InfoTech and the Client agree to:</strong></p>

      <ul>
        <li>
          Maintain strict confidentiality of all proprietary, personal, 
          and business data shared during the engagement.
        </li>
        <li>
          Use such information solely for the purpose of project execution.
        </li>
        <li>
          Prevent unauthorized access, duplication, or disclosure.
        </li>
      </ul>

      <p>
        Confidentiality obligations remain in effect even after the 
        termination of the business relationship.
      </p>
    </div>
  </div>
</div>

<!-- 7. Data Protection & Compliance -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingSeven">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseSeven"
            aria-expanded="false"
            aria-controls="collapseSeven">
      7. Data Protection & Compliance
    </button>
  </h2>

  <div id="collapseSeven"
       class="accordion-collapse collapse"
       aria-labelledby="headingSeven"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">
      <ul>
        <li>
          Vedhunt InfoTech follows reasonable security practices and procedures 
          under Section 43A of the Information Technology Act, 2000, and other 
          applicable Indian data protection laws.
        </li>
        <li>
          Sensitive or personal data is processed only for service delivery 
          and managed with strict access controls.
        </li>
        <li>
          Vedhunt complies with client-specific data confidentiality requirements, 
          NDAs, and international data transfer standards (GDPR-aligned where applicable).
        </li>
      </ul>

      <p>
        For more information, please refer to our Privacy Policy.
      </p>
    </div>
  </div>
</div>

<!-- 8. Payments and Billing -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingEight">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseEight"
            aria-expanded="false"
            aria-controls="collapseEight">
      8. Payments and Billing
    </button>
  </h2>

  <div id="collapseEight"
       class="accordion-collapse collapse"
       aria-labelledby="headingEight"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">
      <ul>
        <li>
          All fees and payment schedules are outlined in the respective 
          service agreement or invoice.
        </li>
        <li>
          Payments are to be made as per agreed terms 
          (advance, milestone-based, or monthly).
        </li>
        <li>
          Any delay in payment may result in service suspension 
          or late payment charges.
        </li>
        <li>
          All fees are exclusive of applicable taxes (GST or otherwise), 
          which shall be borne by the client.
        </li>
      </ul>

      <p>
        Refunds, if applicable, are processed in accordance with 
        the refund policy stated in the service contract.
      </p>
    </div>
  </div>
</div>

<!-- 9. Warranties and Limitations -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingNine">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseNine"
            aria-expanded="false"
            aria-controls="collapseNine">
      9. Warranties and Limitations
    </button>
  </h2>

  <div id="collapseNine"
       class="accordion-collapse collapse"
       aria-labelledby="headingNine"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p>
        Vedhunt InfoTech provides services on a best-effort and professional basis, 
        without guaranteeing outcomes beyond the defined scope.
      </p>

      <ul>
        <li>
          We do not warrant uninterrupted, error-free, or 100% bug-free services.
        </li>
        <li>
          We are not responsible for issues caused by third-party tools, 
          hosting providers, APIs, or client-side data errors.
        </li>
        <li>
          The client is responsible for reviewing and verifying deliverables 
          before production deployment.
        </li>
      </ul>

      <p><strong>Limitation of Liability:</strong></p>
      <p>
        To the fullest extent permitted by law, Vedhunt InfoTech’s liability 
        for any damages (direct, indirect, incidental, or consequential) 
        shall not exceed the total fees paid by the client for the specific 
        service within the last 6 months.
      </p>

    </div>
  </div>
</div>

<!-- 10. Prohibited Activities -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingTen">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseTen"
            aria-expanded="false"
            aria-controls="collapseTen">
      10. Prohibited Activities
    </button>
  </h2>

  <div id="collapseTen"
       class="accordion-collapse collapse"
       aria-labelledby="headingTen"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p><strong>You agree not to:</strong></p>

      <ul>
        <li>
          Use the website or client portal for any unlawful, fraudulent, 
          or malicious purpose.
        </li>
        <li>
          Upload or transmit viruses, scripts, or harmful code.
        </li>
        <li>
          Attempt unauthorized access to systems, networks, 
          or other user accounts.
        </li>
        <li>
          Copy, modify, or distribute any Vedhunt proprietary content 
          without permission.
        </li>
      </ul>

      <p>
        Violation of these terms may result in suspension of access 
        and potential legal action.
      </p>

    </div>
  </div>
</div>

<!-- 11. Termination of Services -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingEleven">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseEleven"
            aria-expanded="false"
            aria-controls="collapseEleven">
      11. Termination of Services
    </button>
  </h2>

  <div id="collapseEleven"
       class="accordion-collapse collapse"
       aria-labelledby="headingEleven"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p><strong>Vedhunt InfoTech reserves the right to:</strong></p>

      <ul>
        <li>
          Suspend or terminate services if payments are overdue, 
          data misuse is identified, or terms are violated.
        </li>
        <li>
          Terminate access to the Client Portal for inactive 
          or non-compliant accounts.
        </li>
      </ul>

      <p>
        Clients may also terminate engagements by providing written notice, 
        as per project agreement terms.
      </p>

      <p><strong>Upon termination:</strong></p>

      <ul>
        <li>
          Client data will be retained or deleted as per mutual agreement 
          and legal requirements.
        </li>
        <li>
          Pending invoices must be cleared before final data handover.
        </li>
      </ul>

    </div>
  </div>
</div>

<!-- 12. Third-Party Services -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingTwelve">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseTwelve"
            aria-expanded="false"
            aria-controls="collapseTwelve">
      12. Third-Party Services
    </button>
  </h2>

  <div id="collapseTwelve"
       class="accordion-collapse collapse"
       aria-labelledby="headingTwelve"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p>
        Our solutions may integrate with third-party tools 
        (e.g., Power BI, Google Ads, LinkedIn, Meta, AWS, Azure).
      </p>

      <p><strong>Vedhunt InfoTech is not responsible for:</strong></p>

      <ul>
        <li>
          Service interruptions, data loss, or downtime 
          caused by third-party providers.
        </li>
        <li>
          The content, policies, or performance 
          of external links or applications.
        </li>
      </ul>

      <p>
        Clients are encouraged to review third-party terms 
        and policies independently.
      </p>

    </div>
  </div>
</div>

<!-- 13. Indemnification -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingThirteen">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseThirteen"
            aria-expanded="false"
            aria-controls="collapseThirteen">
      13. Indemnification
    </button>
  </h2>

  <div id="collapseThirteen"
       class="accordion-collapse collapse"
       aria-labelledby="headingThirteen"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p>
        You agree to indemnify, defend, and hold harmless Vedhunt InfoTech 
        and its employees, directors, and affiliates from any claims, 
        damages, or liabilities arising from:
      </p>

      <ul>
        <li>Breach of these Terms or applicable laws.</li>
        <li>Violation of intellectual property rights or misuse of the services.</li>
        <li>Submission of false, unlawful, or harmful content.</li>
      </ul>

    </div>
  </div>
</div>

<!-- 14. Governing Law & Jurisdiction -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingFourteen">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseFourteen"
            aria-expanded="false"
            aria-controls="collapseFourteen">
      14. Governing Law & Jurisdiction
    </button>
  </h2>

  <div id="collapseFourteen"
       class="accordion-collapse collapse"
       aria-labelledby="headingFourteen"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p>
        These Terms shall be governed by and construed in accordance 
        with the laws of India, without regard to conflict of law principles.
      </p>

      <p>
        All disputes shall be subject to the exclusive jurisdiction 
        of the courts of Pune, Maharashtra, India.
      </p>

    </div>
  </div>
</div>

<!-- 15. Force Majeure -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingFifteen">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseFifteen"
            aria-expanded="false"
            aria-controls="collapseFifteen">
      15. Force Majeure
    </button>
  </h2>

  <div id="collapseFifteen"
       class="accordion-collapse collapse"
       aria-labelledby="headingFifteen"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p>
        Vedhunt InfoTech shall not be liable for any delay or failure 
        in performance resulting from causes beyond reasonable control, 
        including natural disasters, government actions, cyber incidents, 
        or internet outages.
      </p>

    </div>
  </div>
</div>

<!-- 16. Updates to Terms -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingSixteen">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseSixteen"
            aria-expanded="false"
            aria-controls="collapseSixteen">
      16. Updates to Terms
    </button>
  </h2>

  <div id="collapseSixteen"
       class="accordion-collapse collapse"
       aria-labelledby="headingSixteen"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p>
        We may revise these Terms periodically to reflect changes 
        in business or law.
      </p>

      <p>
        The updated version will be posted on this page with the 
        “Last Updated” date revised accordingly.
      </p>

      <p>
        Continued use of our website or services constitutes 
        acceptance of the updated Terms.
      </p>

    </div>
  </div>
</div>

<!-- 17. Contact Information -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingSeventeen">
    <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapseSeventeen"
            aria-expanded="false"
            aria-controls="collapseSeventeen">
      17. Contact Information
    </button>
  </h2>

  <div id="collapseSeventeen"
       class="accordion-collapse collapse"
       aria-labelledby="headingSeventeen"
       data-bs-parent="#termsAccordion">

    <div class="accordion-body">

      <p>For questions or clarifications about these Terms:</p>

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

<section class="terms-closing py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 text-center">

        <p class="closing-text">
          <strong>Vedhunt InfoTech</strong> operates with integrity, transparency, and compliance.
        </p>

        <p class="closing-subtext">
          By using our services, you acknowledge your understanding of these Terms 
          and agree to work collaboratively under lawful, ethical, and professional standards.
        </p>

      </div>
    </div>
  </div>
</section>
@endsection