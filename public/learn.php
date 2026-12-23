<?php
require __DIR__ . '/../app/auth.php';

$pageTitle = 'Learn Artwork';
$active = 'learn.php';
$styles = ['style_learn.css'];
$scripts = [];
require __DIR__ . '/../app/partials/header.php';
?>


    <!-- Learn Section -->
    <section class="learn-section">
      <div class="learn-container">
        <!-- Foto -->
        <div class="learn-image">
          <img
            src="assets/images/learn.png"
            alt="Students joining exhibition"
          />
          <p class="caption">
            INSPIRING: Primary source materials help students make a personal
            connection with history.
          </p>
        </div>

        <!-- Video + Buttons -->
        <div class="learn-content">
          <div class="learn-video">
            <iframe
              width="100%"
              height="250"
              src="https://www.youtube.com/embed/8HVBWWjPDAw?modestbranding=1&rel=0&showinfo=0"
              title="Cara Mengikuti Pameran"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen
            ></iframe>
          </div>

          <div class="learn-buttons">
            <a href="collections.php" class="learn-btn"
              >Explore the Collections</a
            >
            <a href="login.php" class="learn-btn">Your Asset Account</a>
            <a href="about.php" class="learn-btn">Contact Us</a>
          </div>
        </div>
      </div>
    </section>

    <!-- How to Join -->
    <section class="howto-section">
      <div class="howto-container">
        <!-- Left: Description -->
        <div class="howto-main">
          <h2 class="howto-title">How to Join with Us</h2>
          <h3 class="howto-subtitle">
            This activity can only be attended by students.
          </h3>
          <h4>Berikut Ini Langkah-Langkah Mengikuti Pameran Karya Seni:</h4>

          <p>
            <strong>1. Ajukan Karya Seni.</strong> Mahasiswa dapat mengajukan
            karya seni mereka melalui sistem yang telah disediakan. Data yang
            diajukan meliputi judul karya, foto karya, deskripsi, dan identitas
            pencipta.
          </p>

          <p>
            <strong>2. Proses Kurasi.</strong> Karya yang diajukan akan ditinjau
            oleh kurator untuk dinilai kualitas, kesesuaian tema, serta
            orisinalitasnya. Kurator akan memberikan skor dan catatan sebagai
            bahan pertimbangan.
          </p>

          <p>
            <strong>3. Penjadwalan Pameran.</strong> Karya seni yang lolos
            kurasi akan dijadwalkan untuk ditampilkan pada pameran tahunan.
            Jadwal, lokasi, dan urutan penampilan akan diinformasikan kepada
            peserta.
          </p>

          <p>
            <strong>4. Hubungi Panitia.</strong> Jika ada pertanyaan, kebutuhan
            teknis, atau presentasi tambahan, silakan hubungi panitia pameran
            melalui kontak yang tersedia.
          </p>

          <a href="login.php" class="btn-cta">Join Now</a>
        </div>

        <!-- Right: Contact Us (match footer info) -->
        <aside class="howto-aside">
          <div class="contact-card">
            <h4>Contact Us</h4>
            <p><strong>Kampus Ancol</strong></p>
            <p>Jl. Lodan Raya No.2, Ancol, Jakarta Utara</p>
            <p>Telp: (021) 690 9090</p>
            <p>Email: <a href="mailto:info@ubm.ac.id">info@ubm.ac.id</a></p>
          </div>
        </aside>
      </div>
    </section>


<?php require __DIR__ . '/../app/partials/footer.php'; ?>
