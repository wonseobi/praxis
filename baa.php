<?php
$page_title = 'Business Associate Agreement';
$page_desc  = 'Praxis AI\'s standard Business Associate Agreement (BAA) for HIPAA-covered dental practices.';
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= LEGAL HERO ========================= -->
  <section class="legal-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Legal / HIPAA</span>
      <h1 class="display reveal">Business<br/>Associate<br/>Agreement</h1>
      <p class="meta reveal">Effective date: January 1, 2026 &nbsp;·&nbsp; Version 1.0</p>
    </div>
  </section>

  <!-- ========================= CONTENT ========================= -->
  <div class="legal-body">
    <div class="wrap">
      <div class="legal-layout">

        <div class="legal-content reveal">

          <div class="callout green">
            <p><strong>Signed automatically.</strong> When you execute a Praxis AI subscription agreement, this BAA is incorporated by reference and takes effect immediately. No separate signature is required. Contact <a href="mailto:legal@itspraxis.ai">legal@itspraxis.ai</a> if you require a countersigned copy.</p>
          </div>

          <h2 id="recitals">Recitals</h2>
          <p>This Business Associate Agreement ("BAA") is entered into by and between the dental practice or other HIPAA-covered entity identified in the Praxis AI subscription agreement ("Covered Entity") and Praxis AI, Inc., a Florida corporation ("Business Associate"), collectively the "Parties."</p>
          <p>Covered Entity is a Covered Entity as defined under the Health Insurance Portability and Accountability Act of 1996 and its implementing regulations (collectively, "HIPAA"). Business Associate performs certain functions and activities on behalf of Covered Entity that require Business Associate to create, receive, maintain, or transmit Protected Health Information ("PHI"). The Parties enter into this BAA to satisfy the requirements of HIPAA.</p>

          <h2 id="definitions">Definitions</h2>
          <p>Unless otherwise defined in this BAA, capitalised terms have the meanings assigned in HIPAA (45 C.F.R. Parts 160 and 164), including:</p>
          <ul>
            <li><strong>Breach</strong> — as defined in 45 C.F.R. § 164.402.</li>
            <li><strong>Business Associate</strong> — as defined in 45 C.F.R. § 160.103.</li>
            <li><strong>Covered Entity</strong> — as defined in 45 C.F.R. § 160.103.</li>
            <li><strong>Electronic Protected Health Information (ePHI)</strong> — PHI that is transmitted by or maintained in electronic media.</li>
            <li><strong>Protected Health Information (PHI)</strong> — as defined in 45 C.F.R. § 160.103, limited to PHI created, received, maintained, or transmitted by Business Associate on behalf of Covered Entity.</li>
            <li><strong>Security Incident</strong> — as defined in 45 C.F.R. § 164.304.</li>
            <li><strong>Subcontractor</strong> — as defined in 45 C.F.R. § 160.103.</li>
            <li><strong>Unsecured PHI</strong> — as defined in 45 C.F.R. § 164.402.</li>
          </ul>

          <h2 id="permitted-uses">Permitted Uses &amp; Disclosures of PHI</h2>
          <h3>Services</h3>
          <p>Business Associate may use and disclose PHI as necessary to perform the following functions for Covered Entity:</p>
          <ul>
            <li>Operating and improving the Voice Agent, including processing call recordings and transcripts to schedule appointments and respond to patient inquiries.</li>
            <li>Operating the SEO Agent, to the limited extent that practice data relevant to services offered may incidentally include PHI.</li>
            <li>Operating the Smile Simulator to process patient images and generate smile preview outputs.</li>
            <li>Providing technical support, data management, and analytics services related to the above.</li>
          </ul>
          <h3>Management &amp; legal obligations</h3>
          <p>Business Associate may use PHI for its proper management and administration, and to carry out its legal responsibilities, provided any disclosure for such purposes is either required by law or Business Associate obtains reasonable assurances from the recipient that the PHI will remain confidential.</p>
          <h3>Minimum necessary</h3>
          <p>Business Associate will make reasonable efforts to use or disclose only the minimum amount of PHI necessary to accomplish the intended purpose.</p>

          <h2 id="prohibited-uses">Prohibited Uses &amp; Disclosures</h2>
          <p>Business Associate will not:</p>
          <ul>
            <li>Use or disclose PHI other than as permitted or required by this BAA or as required by law.</li>
            <li>Use or disclose PHI in a manner that would violate HIPAA if done by Covered Entity.</li>
            <li>Sell PHI or use PHI for marketing purposes without authorisation.</li>
          </ul>

          <h2 id="safeguards">Safeguards</h2>
          <p>Business Associate will implement and maintain appropriate administrative, technical, and physical safeguards to protect the confidentiality, integrity, and availability of PHI, including ePHI, in accordance with the HIPAA Security Rule (45 C.F.R. Part 164, Subpart C). These safeguards include, but are not limited to:</p>
          <ul>
            <li>AES-256 encryption for PHI at rest and TLS 1.2+ for PHI in transit.</li>
            <li>Role-based access controls and multi-factor authentication for systems processing ePHI.</li>
            <li>Comprehensive audit logging of access to ePHI.</li>
            <li>Annual risk analyses and risk management programmes.</li>
            <li>Workforce training on HIPAA policies and procedures.</li>
            <li>Documented incident response and breach notification procedures.</li>
          </ul>

          <h2 id="subcontractors">Subcontractors</h2>
          <p>Business Associate will ensure that any Subcontractor that creates, receives, maintains, or transmits PHI on its behalf agrees to the same restrictions and conditions as those imposed on Business Associate under this BAA, by entering into a written agreement with such Subcontractor that complies with HIPAA.</p>

          <h2 id="breach-notification">Breach Notification</h2>
          <p>Business Associate will notify Covered Entity without unreasonable delay, and in no case later than <strong>60 calendar days</strong> after discovery of a Breach of Unsecured PHI, as required by 45 C.F.R. § 164.410. The notification will include, to the extent reasonably available:</p>
          <ul>
            <li>A description of the Breach, including the date of the Breach and the date of discovery.</li>
            <li>A description of the types of Unsecured PHI involved.</li>
            <li>The identity of each individual whose PHI was involved, if known.</li>
            <li>A brief description of steps taken to investigate and mitigate the Breach.</li>
            <li>Steps individuals should take to protect themselves, if applicable.</li>
          </ul>
          <p>Business Associate will report to Covered Entity, on a <strong>quarterly basis</strong>, any Security Incidents of which it becomes aware that did not constitute a Breach.</p>

          <h2 id="individual-rights">Individual Rights</h2>
          <p>Business Associate agrees to:</p>
          <ul>
            <li>Provide access to PHI in a Designated Record Set to Covered Entity (or, at Covered Entity's direction, the individual) within <strong>30 days</strong> of a request, as required by 45 C.F.R. § 164.524.</li>
            <li>Amend PHI in a Designated Record Set upon direction from Covered Entity, as required by 45 C.F.R. § 164.526.</li>
            <li>Make available the information required to provide an accounting of disclosures to Covered Entity within <strong>60 days</strong> of a request, as required by 45 C.F.R. § 164.528.</li>
            <li>Make its internal practices, books, and records relating to the use and disclosure of PHI available to the Secretary of HHS for purposes of determining compliance with HIPAA.</li>
          </ul>

          <h2 id="obligations-of-covered-entity">Obligations of Covered Entity</h2>
          <p>Covered Entity agrees to:</p>
          <ul>
            <li>Notify Business Associate of any restriction on the use or disclosure of PHI that Covered Entity has agreed to in accordance with 45 C.F.R. § 164.522.</li>
            <li>Not request Business Associate to use or disclose PHI in a manner that would not be permissible under HIPAA if done by Covered Entity.</li>
            <li>Obtain any necessary authorisations from patients prior to directing Business Associate to use or disclose PHI beyond what is otherwise permitted under this BAA.</li>
          </ul>

          <h2 id="term-termination">Term &amp; Termination</h2>
          <p>This BAA is effective as of the commencement of Business Associate's Services to Covered Entity and will terminate upon termination of the underlying subscription agreement, unless terminated earlier as provided herein.</p>
          <p>Either Party may terminate this BAA if the other Party materially breaches a provision of this BAA and fails to cure such breach within <strong>30 days</strong> of written notice.</p>
          <p>Upon termination, Business Associate will, at the direction of Covered Entity, either return or destroy all PHI received from or created on behalf of Covered Entity. If return or destruction is not feasible, Business Associate will extend the protections of this BAA to the PHI and limit further uses and disclosures to the purposes that make return or destruction infeasible.</p>

          <h2 id="miscellaneous">Miscellaneous</h2>
          <p><strong>Regulatory references.</strong> Any reference in this BAA to a regulatory provision means that provision as currently in effect or as amended, and includes the most current guidance issued by HHS.</p>
          <p><strong>Amendment.</strong> The Parties agree to amend this BAA as necessary to comply with any changes to HIPAA.</p>
          <p><strong>No third-party beneficiaries.</strong> Nothing in this BAA confers any rights or remedies upon any third party, including patients.</p>
          <p><strong>Entire agreement.</strong> This BAA, together with the Praxis AI subscription agreement, constitutes the entire agreement between the Parties with respect to the subject matter hereof and supersedes all prior agreements and understandings.</p>
          <p><strong>Governing law.</strong> This BAA is governed by the laws of the State of Florida and applicable federal law.</p>

          <h2 id="contact">Questions</h2>
          <p>For questions about this BAA or to request a countersigned copy, contact <a href="mailto:legal@itspraxis.ai">legal@itspraxis.ai</a>.</p>

        </div><!-- /.legal-content -->

        <aside class="legal-toc">
          <h6>On this page</h6>
          <ul>
            <li><a href="#recitals">Recitals</a></li>
            <li><a href="#definitions">Definitions</a></li>
            <li><a href="#permitted-uses">Permitted Uses</a></li>
            <li><a href="#prohibited-uses">Prohibited Uses</a></li>
            <li><a href="#safeguards">Safeguards</a></li>
            <li><a href="#subcontractors">Subcontractors</a></li>
            <li><a href="#breach-notification">Breach Notification</a></li>
            <li><a href="#individual-rights">Individual Rights</a></li>
            <li><a href="#obligations-of-covered-entity">Covered Entity Obligations</a></li>
            <li><a href="#term-termination">Term &amp; Termination</a></li>
            <li><a href="#miscellaneous">Miscellaneous</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </aside>

      </div>
    </div>
  </div>

<?php include '_inc/footer.php'; ?>
