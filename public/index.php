<?php
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/queries.php';

$exhibitions = fetch_exhibitions($pdo);

$pageTitle = 'Beranda';
$active = 'index.php';
$styles = ['style_index.css'];
$scripts = ['slide.js'];
require __DIR__ . '/../app/partials/header.php';
?>


    <!-- Slide -->
    <section
      class="hero-slider"
      id="heroSlider"
      aria-label="Featured Exhibitions"
    >
      <button class="nav prev" aria-label="Previous slide">‹</button>
      <button class="nav next" aria-label="Next slide">›</button>

      <div class="slides">
        <!-- SLIDE 1 -->
        <a class="slide is-active" aria-label="Ethel Waters Papers">
          <div class="slide-media">
            <img
              src="assets/images/slide1.jpg"
              alt="Ethel Waters tampil di panggung dengan paduan suara"
            />
          </div>
          <aside class="slide-info" style="--panel: #4c1730; --accent: #dda1c6">
            <p class="eyebrow">ACQUISITION ANNOUNCEMENT</p>
            <h2>
              Ethel Waters<br />
              Papers
            </h2>
            <p class="desc">Access the digitized collection</p>
          </aside>
        </a>

        <!-- SLIDE 2 -->
        <a class="slide" aria-label="Rare Manuscripts">
          <div class="slide-media">
            <img
              src="assets/images/slide2.jpg"
              alt="Manuskrip kuno di meja kaca"
            />
          </div>
          <aside class="slide-info" style="--panel: #0d3b66; --accent: #b8d8ff">
            <p class="eyebrow">SPECIAL EXHIBITION</p>
            <h2>Rare Manuscripts</h2>
            <p class="desc">Explore our newest finds</p>
          </aside>
        </a>

        <!-- SLIDE 3 -->
        <a class="slide" aria-label="Modern Photography">
          <div class="slide-media">
            <img src="assets/images/slide3.jpg" alt="Foto hitam putih modern" />
          </div>
          <aside class="slide-info" style="--panel: #2e1a47; --accent: #cbb9ff">
            <p class="eyebrow">NOW ON VIEW</p>
            <h2>
              Modern<br />
              Photography
            </h2>
            <p class="desc">See highlights from the show</p>
          </aside>
        </a>
      </div>

      <!-- Dots -->
      <div class="dots" role="tablist" aria-label="Slide indicators"></div>
    </section>

    <!-- Exhibitions -->
    <section class="exhibitions-section">
      <h2 class="ee-title">Exhibitions</h2>

      <div class="exhibitions">
        <?php foreach (array_slice($exhibitions, 0, 4) as $ex): ?>
<?php require __DIR__ . '/../app/partials/exhibition_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Video -->
    <section>
      <div class="video-wrapper">
        <iframe
          src="https://www.youtube.com/embed/8HVBWWjPDAw?modestbranding=1&rel=0&showinfo=0"
          title="YouTube video player"
          frameborder="0"
          allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          allowfullscreen
        >
        </iframe>
      </div>
    </section>


<?php require __DIR__ . '/../app/partials/footer.php'; ?>
