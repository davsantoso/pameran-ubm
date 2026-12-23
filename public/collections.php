<?php
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/queries.php';

$artworks = fetch_accepted_artworks($pdo);

$pageTitle = 'Collections';
$active = 'collections.php';
$styles = ['style_collections.css'];
$scripts = ['search.js'];
require __DIR__ . '/../app/partials/header.php';
?>


    <!-- Search Bar -->
    <section class="collections-search" aria-label="Cari koleksi">
      <form class="search" role="search" onsubmit="return false">
        <i data-feather="search" aria-hidden="true"></i>
        <input
          id="collectionSearch"
          class="search__input"
          type="search"
          placeholder="Cari collections (mis. lukisan, patung, batik...."
          aria-label="Kolom pencarian koleksi"
          autocomplete="off"
        />
      </form>
      <p class="no-results" id="noResults">
        Tidak ada koleksi yang cocok dengan kata kunci Anda.
      </p>
    </section>

    <!-- Collections -->
    <section class="collections-section">
      <h2 class="ee-title">Collections</h2>

      <div class="collections">
        <?php foreach ($artworks as $art): ?>
<?php require __DIR__ . '/../app/partials/artwork_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>


<?php require __DIR__ . '/../app/partials/footer.php'; ?>
