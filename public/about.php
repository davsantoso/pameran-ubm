<?php
require __DIR__ . '/../app/auth.php';

$pageTitle = 'About Us';
$active = 'about.php';
$styles = ['style_about.css'];
$scripts = ['according.js'];
require __DIR__ . '/../app/partials/header.php';
?>


    <!-- About / Contact Form -->
    <section class="about-section">
      <div class="about-container">
        <!-- Left: Form -->
        <div class="about-main">
          <h1 class="about-title">Contact Us</h1>

          <form
            class="contact-form"
            action="#"
            method="post"
            onsubmit="return false;"
          >
            <label class="sr-only" for="topic">Select a Topic</label>
            <select id="topic" name="topic" class="input">
              <option value="" selected disabled>Select a Topic</option>
              <option value="general">General Inquiries</option>
              <option value="exhibition">Exhibition Participation</option>
              <option value="collections">Collections & Research</option>
              <option value="technical">Technical Support</option>
            </select>

            <label class="sr-only" for="name">Your name</label>
            <input
              id="name"
              name="name"
              class="input"
              type="text"
              placeholder="Your name"
              required
            />

            <label class="sr-only" for="email">Your email address</label>
            <input
              id="email"
              name="email"
              class="input"
              type="email"
              placeholder="Your email address"
              required
            />

            <label class="sr-only" for="message">Your message</label>
            <textarea
              id="message"
              name="message"
              class="input textarea"
              placeholder="Your message"
              rows="6"
              required
            ></textarea>

            <button type="submit" class="btn-primary">Send Message</button>
          </form>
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

    <section class="accordion-section">
      <h2 class="about-title">Question</h2>

      <!-- Item 1 -->
      <div class="accordion-item">
        <button class="accordion-header">
          Apa tujuan utama dari pameran seni di UBM?
          <span class="icon">+</span>
        </button>
        <div class="accordion-content">
          <p>
            Pameran ini bertujuan untuk menampilkan karya kreatif mahasiswa,
            memberi ruang apresiasi, serta menjadi ajang edukasi bagi
            pengunjung.
          </p>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="accordion-item">
        <button class="accordion-header">
          Siapa saja yang dapat mengikuti pameran ini?
          <span class="icon">+</span>
        </button>
        <div class="accordion-content">
          <p>
            Mahasiswa dari berbagai jurusan UBM yang memiliki karya sesuai tema
            pameran dapat mengajukan partisipasi.
          </p>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="accordion-item">
        <button class="accordion-header">
          Bagaimana cara mahasiswa mendaftarkan karya mereka?
          <span class="icon">+</span>
        </button>
        <div class="accordion-content">
          <p>
            Pendaftaran dilakukan secara online melalui sistem pameran UBM,
            dengan mengunggah judul, deskripsi, dan foto karya.
          </p>
        </div>
      </div>

      <!-- Item 4 -->
      <div class="accordion-item">
        <button class="accordion-header">
          Apakah ada proses kurasi sebelum karya dipamerkan?
          <span class="icon">+</span>
        </button>
        <div class="accordion-content">
          <p>
            Ya, setiap karya akan melalui proses seleksi oleh kurator untuk
            memastikan kesesuaian dengan tema dan kualitas.
          </p>
        </div>
      </div>

      <!-- Item 5 -->
      <div class="accordion-item">
        <button class="accordion-header">
          Apakah pameran ini terbuka untuk umum?
          <span class="icon">+</span>
        </button>
        <div class="accordion-content">
          <p>
            Pameran dibuka untuk seluruh civitas akademika UBM dan masyarakat
            luas yang ingin berkunjung.
          </p>
        </div>
      </div>

      <!-- Item 6 -->
      <div class="accordion-item">
        <button class="accordion-header">
          Apakah ada biaya masuk untuk pengunjung?
          <span class="icon">+</span>
        </button>
        <div class="accordion-content">
          <p>
            Pameran umumnya gratis dan terbuka, namun beberapa program khusus
            mungkin memerlukan registrasi.
          </p>
        </div>
      </div>

      <!-- Item 7 -->
      <div class="accordion-item">
        <button class="accordion-header">
          Kapan pameran diadakan setiap tahunnya?
          <span class="icon">+</span>
        </button>
        <div class="accordion-content">
          <p>
            Biasanya pameran diselenggarakan sekali setahun pada semester genap,
            namun informasi resmi akan diumumkan di website UBM.
          </p>
        </div>
      </div>

      <!-- Item 8 -->
      <div class="accordion-item">
        <button class="accordion-header">
          Selain pameran, kegiatan apa saja yang tersedia?
          <span class="icon">+</span>
        </button>
        <div class="accordion-content">
          <p>
            Ada workshop, talkshow, dan program publik lainnya untuk memperluas
            wawasan seni dan budaya.
          </p>
        </div>
      </div>
    </section>


<?php require __DIR__ . '/../app/partials/footer.php'; ?>
