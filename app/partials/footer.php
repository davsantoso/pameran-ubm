    <!-- Footer -->
    <footer id="footer" class="clearfix">
      <div class="footer-container">
        <div class="footer-grid">
          <!-- Logo -->
          <div class="footer-logo">
            <a href="index.php">
              <img src="assets/images/logo_ubm.png" alt="UBM Logo" />
            </a>
            <p>Universitas Bunda Mulia</p>
          </div>

          <!-- Menu -->
          <div class="footer-menu">
            <h4>Menu</h4>
            <ul>
              <li><a href="index.php">Beranda</a></li>
              <li><a href="visit.php">Visit</a></li>
              <li><a href="collections.php">Collections</a></li>
              <li><a href="learn.php">Learn</a></li>
              <li><a href="about.php">About Us</a></li>
            </ul>
          </div>

          <!-- Lokasi -->
          <div class="footer-location">
            <h4>Kampus Ancol</h4>
            <p>Jl. Lodan Raya No.2, Ancol, Jakarta Utara</p>
            <p>Telp: (021) 690 9090</p>
            <p>Email: info@ubm.ac.id</p>
          </div>

          <!-- Sosial Media -->
          <div class="footer-social">
            <h4>Ikuti Kami</h4>
            <div class="social-links">
              <a href="https://www.facebook.com/universitasbundamulia"
                ><i data-feather="facebook"></i
              ></a>
              <a href="https://www.instagram.com/ubmuniversity"
                ><i data-feather="instagram"></i
              ></a>
              <a href="https://x.com/biemers"><i data-feather="twitter"></i></a>
              <a href="https://www.youtube.com/@UniversitasBundaMulia"
                ><i data-feather="youtube"></i
              ></a>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <script>
      feather.replace();
    </script>
    <?php foreach ($scripts ?? [] as $js): ?>
    <script src="script/<?= e($js) ?>"></script>
    <?php endforeach; ?>
  </body>
</html>
