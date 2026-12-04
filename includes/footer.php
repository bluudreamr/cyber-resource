</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <section aria-labelledby="footer-contact">
      <h2 id="footer-contact">Contact</h2>
      <p><a href="about.php#contact">Send us a message</a><br>
         <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
    </section>
    <section aria-labelledby="footer-policies">
      <h2 id="footer-policies">Policies</h2>
      <ul>
        <li><a href="about.php#privacy">Privacy notice</a></li>
        <li><a href="about.php#accessibility">Accessibility statement</a></li>
      </ul>
    </section>
    <section aria-labelledby="footer-refs">
      <h2 id="footer-refs">References</h2>
      <ul>
        <li><a href="https://www.cisa.gov/secure-our-world" rel="noopener">CISA – Secure Our World</a></li>
        <li><a href="https://consumer.ftc.gov/identity-theft-online-security" rel="noopener">FTC – Online Security</a></li>
        <li><a href="https://www.ic3.gov" rel="noopener">FBI – Report a cybercrime (IC3)</a></li>
      </ul>
    </section>
  </div>
  <div class="container footer-strip" aria-hidden="true">
    <span class="barcode"></span>
    <span class="mono">CYBER RESOURCE / GROUP 5 / LEARN · ACT · TEST</span>
  </div>
  <p class="container footer-note">&copy; <span data-year>2026</span> <?= e(SITE_NAME) ?> · Group 5 class project. Educational content only, not professional security advice.</p>
</footer>
</body>
</html>
