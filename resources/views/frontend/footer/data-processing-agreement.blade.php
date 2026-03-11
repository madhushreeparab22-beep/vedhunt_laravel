@extends('frontend.layout.main')
@section('content')
<!-- ===== BANNER ===== -->
<section class="page-banner">
  <img src="images/dpa.png" alt="Banner">
</section>

<section class="dpa-section py-5">
  <div class="container">

    <!-- Top Row -->
    <div class="row align-items-start">

      <!-- Left Side -->
      <div class="col-lg-6">
        <p class="small text-orange mb-2">
          Effective Date: 01-Jan-2021 | Last Updated: 16-Oct-2025
        </p>

        <h1 class="dpa-title">
          Data Processing <br>
          Agreement (DPA)
        </h1>
      </div>

      <!-- Right Side -->
      <div class="col-lg-6">
        <p>
          This Agreement forms an integral part of the Service Agreement,
          Statement of Work (SOW), or Master Services Agreement.
          This Data Processing Agreement (“Agreement” or “DPA”) is entered into between:
        </p>

        <p>
          (1) Vedhunt InfoTech, a company incorporated under the laws of India,
          having its registered office in Pune, Maharashtra, India
          (“Processor” or “Service Provider”),
        </p>

        <p>and</p>

        <p>
          (2) The Client who engages Vedhunt InfoTech for IT, Digital Marketing,
          Automation, or Business Process Services (“Controller” or “Client”).
        </p>

        <p>
          Both parties are referred (MSA) executed between the Parties.
        </p>
      </div>
    </div>

    <!-- Accordion Section -->
    <div class="row mt-5">
      <div class="col-12">

        <div class="accordion" id="dpaAccordion">

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#purpose"
                aria-expanded="true">
                1. Purpose
              </button>
            </h2>

            <div id="purpose"
              class="accordion-collapse collapse show"
              data-bs-parent="#dpaAccordion">

              <div class="accordion-body">
                The purpose of this DPA is to ensure that any personal or
                sensitive data processed by Vedhunt InfoTech on behalf
                of the Client is handled in compliance with applicable
                data protection laws, including but not limited to the
                Information Technology Act, 2000, GDPR, and other
                international regulations.
              </div>

            </div>
          </div>

        </div>

      </div>
    </div>

    <!-- 2. Definitions Section -->
<div class="row mt-5">
  <div class="col-12">

    <div class="accordion" id="definitionsAccordion">

      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#definitions">
            2. Definitions
          </button>
        </h2>

        <div id="definitions"
          class="accordion-collapse collapse show">

          <div class="accordion-body p-0">

            <div class="table-responsive">
              <table class="table definitions-table mb-0">
                <thead>
                  <tr>
                    <th style="width:25%">Term</th>
                    <th>Meaning</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Personal Data</td>
                    <td>
                      Any information that identifies or can identify an individual
                      (e.g., name, ID, email, health data, IP address).
                    </td>
                  </tr>
                  <tr>
                    <td>Processing</td>
                    <td>
                      Any operation performed on data, such as collection,
                      storage, use, modification, or deletion.
                    </td>
                  </tr>
                  <tr>
                    <td>Controller</td>
                    <td>
                      The entity that determines the purposes and means of
                      processing personal data (the Client).
                    </td>
                  </tr>
                  <tr>
                    <td>Processor</td>
                    <td>
                      The entity that processes personal data on behalf of the
                      Controller (Vedhunt InfoTech).
                    </td>
                  </tr>
                  <tr>
                    <td>Sub-Processor</td>
                    <td>
                      Any third-party vendor engaged by Vedhunt InfoTech
                      to assist with processing data.
                    </td>
                  </tr>
                  <tr>
                    <td>Applicable Law</td>
                    <td>
                      Includes the Indian IT Act, GDPR, CCPA,
                      and other relevant data protection legislation.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

          </div>
        </div>

      </div>

    </div>

  </div>
</div>

<!-- 3. Scope of Processing -->
<div class="row mt-4">
  <div class="col-12">

    <div class="accordion" id="scopeAccordion">

      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#scopeProcessing">
            3. Scope of Processing
          </button>
        </h2>

        <div id="scopeProcessing"
          class="accordion-collapse collapse show">

          <div class="accordion-body">

            <p>
              Vedhunt InfoTech may process data solely for the following
              business purposes:
            </p>

            <ul class="scope-list">
              <li>Website & App development services</li>
              <li>Automation, Analytics, and Reporting (SQL, Power BI, Python, BI tools)</li>
              <li>Digital Marketing and Lead Management (Google, Meta, LinkedIn, etc.)</li>
              <li>Accounting & Financial MIS Automation</li>
              <li>Healthcare and Insurance Vendor Analytics (non-clinical data)</li>
              <li>Any additional service explicitly defined in the client’s project scope</li>
            </ul>

            <p class="mt-4">
              Vedhunt shall not process or use the Client’s data for any
              purpose other than what is contractually agreed.
            </p>

          </div>
        </div>

      </div>

    </div>

  </div>
</div>

<!-- 4. Roles and Responsibilities -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#rolesResponsibilities">
            4. Roles and Responsibilities
          </button>
        </h2>

        <div id="rolesResponsibilities"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <h5 class="fw-bold mb-3">4.1 Client (Data Controller)</h5>
            <p>The Client determines:</p>

            <ul class="scope-list">
              <li>The categories of data processed.</li>
              <li>The lawful basis for processing.</li>
              <li>Instructions provided to Vedhunt InfoTech.</li>
            </ul>

            <p>
              The Client ensures data shared is obtained lawfully and does not violate any third-party rights.
            </p>

            <h5 class="fw-bold mt-4 mb-3">4.2 Vedhunt InfoTech (Data Processor)</h5>
            <p>Vedhunt agrees to:</p>

            <ul class="scope-list">
              <li>Process data <strong>only on documented instructions</strong> from the Client.</li>
              <li>Implement <strong>technical and organizational measures</strong> to protect data.</li>
              <li>Ensure <strong>confidentiality</strong> of all personnel with access to data.</li>
              <li>Not engage any sub-processor without written consent.</li>
              <li>Assist the Client in ensuring compliance with applicable laws.</li>
            </ul>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 5. Categories of Data Processed -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#categoriesData">
            5. Categories of Data Processed
          </button>
        </h2>

        <div id="categoriesData"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>Depending on the service, Vedhunt may process:</p>

            <ul class="scope-list">
              <li>Contact details (name, email, phone, company info)</li>
              <li>Project data and reports</li>
              <li>Transaction or performance data</li>
              <li>System or log data (e.g., Power BI logs, SQL transactions)</li>
              <li>Non-clinical healthcare data (member IDs, claim reference IDs — anonymized)</li>
            </ul>

            <p class="fw-bold mt-4">
              Sensitive Personal Data (if applicable):
            </p>

            <p>
              In limited cases (e.g., healthcare vendors), only 
              <strong>pseudonymized or masked data</strong> is used,
              ensuring no direct identifiers are accessible.
            </p>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 6. Sub-Processors -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#subProcessors">
            6. Sub-Processors
          </button>
        </h2>

        <div id="subProcessors"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>
              Vedhunt may use third-party service providers
              (e.g., AWS, Azure, Google Cloud, Microsoft Power BI,
              Sendinblue, or Zoho) to perform specific functions.
            </p>

            <p>Vedhunt ensures that:</p>

            <ul class="scope-list">
              <li>Sub-processors are bound by written contracts ensuring equivalent data protection.</li>
              <li>Clients are informed and may object to specific sub-processors.</li>
            </ul>

            <p>
              Data transfers comply with international standards
              (Standard Contractual Clauses or similar).
            </p>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 7. Data Security -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#dataSecurity">
            7. Data Security
          </button>
        </h2>

        <div id="dataSecurity"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>
              Vedhunt InfoTech implements <strong>reasonable security practices</strong>
              under Indian IT Rules and <strong>industry-standard measures</strong>, including:
            </p>

            <ul class="scope-list">
              <li>SSL/TLS encryption for all transmissions</li>
              <li>Encrypted storage for client files and databases</li>
              <li>Role-based access control (RBAC)</li>
              <li>Regular security audits and firewall protection</li>
              <li>Daily backups and disaster recovery systems</li>
              <li>2FA and VPN-based access for internal operations</li>
            </ul>

            <p class="mt-4">
              If a data breach occurs, Vedhunt will promptly notify the Client
              (within 72 hours) with full details and corrective actions.
            </p>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 8. Confidentiality -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#confidentiality">
            8. Confidentiality
          </button>
        </h2>

        <div id="confidentiality"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <ul class="scope-list">
              <li>All data, project information, and deliverables are treated as confidential.</li>
              <li>Employees, contractors, and partners are bound by NDAs.</li>
              <li>Confidentiality obligations remain effective even after contract termination.</li>
            </ul>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 9. Data Retention and Deletion -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#dataRetention">
            9. Data Retention and Deletion
          </button>
        </h2>

        <div id="dataRetention"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>
              Vedhunt retains client data 
              <strong>only as long as necessary</strong> for the project 
              or as required by law.
            </p>

            <p class="mt-3">
              Upon completion or termination of the engagement:
            </p>

            <ul class="scope-list">
              <li>All personal data will be securely deleted, anonymized, or returned to the Client.</li>
              <li>Backup copies will be purged within <strong>30 to 60 days</strong> unless required for legal compliance.</li>
            </ul>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 10. Data Subject Rights -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#dataSubjectRights">
            10. Data Subject Rights
          </button>
        </h2>

        <div id="dataSubjectRights"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>
              Vedhunt assists the Client in fulfilling requests from data subjects, including:
            </p>

            <ul class="scope-list">
              <li>Access, correction, or deletion of their personal data.</li>
              <li>Restriction or objection to processing.</li>
              <li>Data portability (where applicable).</li>
            </ul>

            <p class="mt-3">
              Vedhunt shall not respond directly to such requests 
              without prior approval from the Client.
            </p>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 11. International Data Transfers -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#internationalTransfers">
            11. International Data Transfers
          </button>
        </h2>

        <div id="internationalTransfers"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>
              If data is transferred outside India (e.g., hosting or cloud services), Vedhunt ensures:
            </p>

            <ul class="scope-list">
              <li>The transfer complies with applicable legal safeguards.</li>
              <li>Only GDPR-compliant cloud providers (e.g., AWS, Azure, GCP) are used.</li>
              <li>Data remains encrypted during and after transfer.</li>
            </ul>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 12. Audit and Compliance -->
<div class="row mt-4 mb-5">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#auditCompliance">
            12. Audit and Compliance
          </button>
        </h2>

        <div id="auditCompliance"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <ul class="scope-list">
              <li>Vedhunt will make available all information necessary to demonstrate compliance.</li>
              <li>The Client may, upon reasonable notice, audit Vedhunt’s data handling procedures (once per year).</li>
              <li>Vedhunt will cooperate fully and correct any non-compliance promptly.</li>
            </ul>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 13. Data Breach Notification -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#dataBreach">
            13. Data Breach Notification
          </button>
        </h2>

        <div id="dataBreach"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>In the event of an actual or suspected breach:</p>

            <ol>
              <li>
                Vedhunt will notify the Client within 
                <strong>72 hours</strong>.
              </li>
              <li class="mt-2">
                The notice will include:
                <ul class="scope-list mt-2">
                  <li>Nature and scope of the breach.</li>
                  <li>Data affected.</li>
                  <li>Steps taken to mitigate risks.</li>
                </ul>
              </li>
              <li class="mt-2">
                Vedhunt will work closely with the Client to contain and remediate the issue.
              </li>
            </ol>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 14. Liability -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#liability">
            14. Liability
          </button>
        </h2>

        <div id="liability"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>
              Vedhunt InfoTech’s total liability arising out of data processing
              shall not exceed the total amount paid by the Client under the
              service contract during the <strong>6-month</strong> period
              preceding the claim, unless caused by gross negligence or willful misconduct.
            </p>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 15. Term and Termination -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#termTermination">
            15. Term and Termination
          </button>
        </h2>

        <div id="termTermination"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>This DPA remains in effect:</p>

            <ul class="scope-list">
              <li>For as long as Vedhunt processes data on behalf of the Client; or</li>
              <li>Until the termination of all service agreements.</li>
            </ul>

            <p class="mt-3">Upon termination:</p>

            <ul class="scope-list">
              <li>Vedhunt will delete or return all client data (as per Section 9).</li>
              <li>Any surviving confidentiality and security obligations remain binding.</li>
            </ul>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 16. Governing Law and Jurisdiction -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#governingLaw">
            16. Governing Law and Jurisdiction
          </button>
        </h2>

        <div id="governingLaw"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>
              This Agreement shall be governed by and construed under the
              <strong>laws of India</strong>.
            </p>

            <p>
              All disputes shall be subject to the
              <strong>exclusive jurisdiction of the courts in Pune, Maharashtra, India.</strong>
            </p>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 17. Contact for Data Protection -->
<div class="row mt-4">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#contactDataProtection">
            17. Contact for Data Protection
          </button>
        </h2>

        <div id="contactDataProtection"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>For data protection inquiries or concerns:</p>

            <ul class="scope-list">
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

<!-- 18. Agreement Acceptance -->
<div class="row mt-4 mb-5">
  <div class="col-12">
    <div class="accordion">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#agreementAcceptance">
            18. Agreement Acceptance
          </button>
        </h2>

        <div id="agreementAcceptance"
          class="accordion-collapse collapse show">
          <div class="accordion-body">

            <p>
              By signing a Service Agreement or engaging Vedhunt InfoTech’s services,
              the Client acknowledges that:
            </p>

            <ul class="scope-list">
              <li>They have reviewed and accepted this Data Processing Agreement.</li>
              <li>This DPA forms part of the binding contractual relationship between Vedhunt and the Client.</li>
            </ul>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

  </div>
</section>

<!-- Final Statement Section -->
<section class="dpa-closing py-5">
  <div class="container text-center">

    <p class="closing-text">
      <strong>Vedhunt InfoTech</strong> is committed to protecting the integrity,
      confidentiality, and security of all client data — ensuring full compliance
      with Indian and international data protection laws.
    </p>

  </div>
</section>
@endsection