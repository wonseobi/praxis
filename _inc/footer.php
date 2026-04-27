  <!-- ========================= FOOTER ========================= -->
  <footer class="site">
    <div class="wrap">
      <div class="foot-grid">
        <div class="foot-brand">
          <a href="/" class="nav-logo" aria-label="Praxis AI">
            <img src="/images/logo.svg" alt="Praxis AI">
          </a>
        </div>
        <div class="foot-col">
          <h5>Product</h5>
          <a href="/voice-agent.php">Voice Agent</a>
          <a href="/seo-agent.php">SEO Agent</a>
          <a href="/smile-simulator.php">Smile Simulator</a>
          <a href="/pricing.php">Pricing</a>
        </div>
        <div class="foot-col">
          <h5>Company</h5>
          <a href="#">About</a>
          <a href="#">Careers</a>
          <a href="#">Customers</a>
          <a href="#">Press</a>
        </div>
        <div class="foot-col">
          <h5>Resources</h5>
          <a href="#">Blog</a>
          <a href="#">Case studies</a>
          <a href="#">Security</a>
          <a href="#">Changelog</a>
        </div>
        <div class="foot-col">
          <h5>Legal</h5>
          <a href="/privacy.php">Privacy</a>
          <a href="/terms.php">Terms</a>
          <a href="/baa.php">BAA</a>
          <a href="/hipaa.php">HIPAA</a>
        </div>
      </div>
      <div class="foot-bottom">
        <div>© 2026 Praxis AI, Inc.</div>
        <div>Miami, FL</div>
      </div>
    </div>
  </footer>

  <script>
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
      });
    }, { threshold: 0.08 });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));
  </script>
</body>
</html>
