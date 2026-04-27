<?php
$page_title = 'HIPAA Compliance';
$page_desc  = 'How Praxis AI protects patient health information and maintains HIPAA compliance for dental practices.';
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= LEGAL HERO ========================= -->
  <section class="legal-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Legal / Compliance</span>
      <h1 class="display reveal">HIPAA<br/>Compliance</h1>
      <p class="meta reveal">Effective date: January 1, 2026 &nbsp;·&nbsp; Last reviewed: April 1, 2026</p>
    </div>
  </section>

  <!-- ========================= CONTENT ========================= -->
  <div class="legal-body">
    <div class="wrap">
      <div class="legal-layout">

        <div class="legal-content reveal">

          <h2 id="commitment">Our Commitment</h2>
          <p>Praxis AI is committed to maintaining full compliance with the Health Insurance Portability and Accountability Act of 1996 ("HIPAA") and the Health Information Technology for Economic and Clinical Health Act ("HITECH"). As a Business Associate under HIPAA, we recognise that dental practices entrust us with sensitive patient information, and we take that responsibility seriously.</p>
          <p>This page describes how Praxis AI handles Protected Health Information ("PHI"), the safeguards we have in place, and what your practice needs to know to maintain its own HIPAA compliance when using our Services.</p>

          <div class="callout green">
            <p><strong>We sign a BAA with every customer.</strong> A Business Associate Agreement is automatically executed when you subscribe to any Praxis AI plan. No additional action is required on your part. <a href="/baa.php">Review the BAA →</a></p>
          </div>

          <h2 id="what-is-phi">What Is Protected Health Information?</h2>
          <p>Under HIPAA, PHI is any individually identifiable health information held or transmitted by a Covered Entity or its Business Associate, regardless of form (electronic, paper, or oral). PHI includes, but is not limited to:</p>
          <ul>
            <li>Patient name, address, date of birth, phone number, and email address.</li>
            <li>Dates of service, appointment schedules, and treatment notes.</li>
            <li>Health plan beneficiary numbers and account numbers.</li>
            <li>Device identifiers, URLs, and IP addresses that can identify an individual in a clinical context.</li>
            <li>Photographs, biometric identifiers, and full-face images.</li>
          </ul>
          <p>When Praxis AI processes any of the above on behalf of your practice, it constitutes PHI handling subject to HIPAA's Privacy and Security Rules.</p>

          <h2 id="how-we-handle-phi">How Praxis AI Handles PHI</h2>
          <h3>Voice Agent</h3>
          <p>Call recordings and transcripts processed by the Voice Agent may contain PHI (e.g., a patient stating their name, date of birth, or reason for calling). Praxis AI:</p>
          <ul>
            <li>Encrypts all call recordings and transcripts at rest (AES-256) and in transit (TLS 1.2+).</li>
            <li>Retains recordings for 90 days by default; practices may shorten this window in account settings.</li>
            <li>Limits access to PHI to authorised personnel on a need-to-know basis.</li>
            <li>Does not use PHI from Voice Agent calls for any purpose other than providing the Services to your practice.</li>
          </ul>
          <h3>SEO Agent</h3>
          <p>The SEO Agent generates general educational and promotional content about your practice and services. It is not designed to process individual patient PHI. However, if practice-specific data inadvertently contains PHI, those safeguards described above apply equally.</p>
          <h3>Smile Simulator</h3>
          <p>The Smile Simulator processes patient facial images, which qualify as PHI under HIPAA. Praxis AI:</p>
          <ul>
            <li>Processes images only for the purpose of generating the simulation output.</li>
            <li>Does not retain source images beyond what is necessary to complete and deliver the simulation (typically 24 hours unless you enable gallery storage in settings).</li>
            <li>Requires explicit patient consent before a simulation is created; practices are responsible for obtaining and documenting that consent.</li>
          </ul>

          <h2 id="technical-safeguards">Technical Safeguards</h2>
          <p>Praxis AI implements the technical safeguards required by 45 C.F.R. § 164.312, including:</p>
          <ul>
            <li><strong>Access controls</strong> — unique user identifiers, automatic logoff, and encryption and decryption controls.</li>
            <li><strong>Audit controls</strong> — hardware, software, and procedural mechanisms that record and examine activity in systems containing ePHI.</li>
            <li><strong>Integrity controls</strong> — mechanisms to authenticate ePHI and detect unauthorised alteration or destruction.</li>
            <li><strong>Transmission security</strong> — encryption of ePHI transmitted over electronic communications networks.</li>
          </ul>

          <h2 id="physical-safeguards">Physical Safeguards</h2>
          <p>Our infrastructure is hosted on AWS and Google Cloud, both of which maintain SOC 2 Type II, ISO 27001, and HIPAA certifications. Physical safeguards include:</p>
          <ul>
            <li>24/7 physical security at data centre facilities.</li>
            <li>Controlled access via biometric authentication and badge systems.</li>
            <li>Environmental controls for fire, flood, and power.</li>
            <li>Media disposal procedures that render PHI unrecoverable.</li>
          </ul>

          <h2 id="administrative-safeguards">Administrative Safeguards</h2>
          <p>Our administrative programme includes:</p>
          <ul>
            <li><strong>Security Officer</strong> — a designated HIPAA Security Officer responsible for developing and implementing security policies.</li>
            <li><strong>Workforce training</strong> — all employees complete HIPAA training at hire and annually thereafter.</li>
            <li><strong>Risk analysis</strong> — annual comprehensive risk assessments of all systems containing ePHI.</li>
            <li><strong>Risk management</strong> — documented remediation plans for identified risks, reviewed quarterly.</li>
            <li><strong>Incident response</strong> — a formal Breach Notification procedure aligned with 45 C.F.R. § 164.410 (60-day notification window).</li>
            <li><strong>Contingency planning</strong> — data backup, disaster recovery, and emergency mode operating procedures.</li>
          </ul>

          <h2 id="your-responsibilities">Your Practice's Responsibilities</h2>
          <p>As a Covered Entity, your dental practice retains responsibility for the following:</p>
          <ul>
            <li><strong>Patient authorisation and consent</strong> — obtaining required patient authorisations before using Praxis AI features that involve PHI (e.g., recording consent for Voice Agent calls, image consent for Smile Simulator).</li>
            <li><strong>Notice of Privacy Practices</strong> — disclosing to patients how their PHI is used and shared, including through third-party service providers like Praxis AI.</li>
            <li><strong>Access management</strong> — ensuring only authorised practice staff have access to Praxis AI accounts and PHI within the platform.</li>
            <li><strong>Workforce training</strong> — training your staff on HIPAA policies, including how to use Praxis AI tools in a compliant manner.</li>
            <li><strong>Minimum necessary</strong> — avoiding sharing more PHI with Praxis AI than is necessary for the Services.</li>
          </ul>
          <p>If you are unsure whether a particular use of Praxis AI is HIPAA-compliant, please contact us before proceeding.</p>

          <h2 id="breach-response">Breach Response</h2>
          <p>In the event of a confirmed Breach of Unsecured PHI, Praxis AI will:</p>
          <ol>
            <li>Notify your practice within <strong>60 calendar days</strong> of discovery, as required by HIPAA.</li>
            <li>Provide a written notification describing the Breach, the PHI involved, and steps taken to mitigate harm.</li>
            <li>Cooperate fully with your investigation and any regulatory inquiry.</li>
          </ol>
          <p>Your practice remains responsible for notifying affected patients and, when required, the Secretary of HHS and applicable media outlets.</p>

          <h2 id="subcontractors">Subcontractors &amp; Sub-processors</h2>
          <p>Praxis AI engages sub-processors that may handle ePHI in the course of providing our Services. All such sub-processors are contractually obligated to comply with HIPAA and have signed Business Associate Agreements with Praxis AI. A current list of sub-processors is available upon request at <a href="mailto:legal@itspraxis.ai">legal@itspraxis.ai</a>.</p>

          <h2 id="audits">Audits &amp; Certifications</h2>
          <p>Praxis AI undergoes the following assessments to validate our compliance programme:</p>
          <ul>
            <li>Annual third-party HIPAA Risk Assessment.</li>
            <li>Annual penetration testing by an independent security firm.</li>
            <li>SOC 2 Type II audit (report available under NDA upon request).</li>
          </ul>

          <h2 id="contact">Contact Our Compliance Team</h2>
          <p>Questions about our HIPAA compliance programme, requests for our BAA, or concerns about PHI handling should be directed to:</p>
          <ul>
            <li><strong>Email:</strong> <a href="mailto:compliance@itspraxis.ai">compliance@itspraxis.ai</a></li>
            <li><strong>Mail:</strong> Praxis AI, Inc., Attn: HIPAA Compliance Officer, Miami, FL</li>
          </ul>
          <p>We aim to respond to all compliance inquiries within <strong>5 business days</strong>.</p>

        </div><!-- /.legal-content -->

        <aside class="legal-toc">
          <h6>On this page</h6>
          <ul>
            <li><a href="#commitment">Our Commitment</a></li>
            <li><a href="#what-is-phi">What Is PHI?</a></li>
            <li><a href="#how-we-handle-phi">How We Handle PHI</a></li>
            <li><a href="#technical-safeguards">Technical Safeguards</a></li>
            <li><a href="#physical-safeguards">Physical Safeguards</a></li>
            <li><a href="#administrative-safeguards">Administrative Safeguards</a></li>
            <li><a href="#your-responsibilities">Your Responsibilities</a></li>
            <li><a href="#breach-response">Breach Response</a></li>
            <li><a href="#subcontractors">Subcontractors</a></li>
            <li><a href="#audits">Audits &amp; Certifications</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </aside>

      </div>
    </div>
  </div>

<?php include '_inc/footer.php'; ?>
