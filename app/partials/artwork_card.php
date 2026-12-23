<?php /** @var array $art baris dari fetch_accepted_artworks() */ ?>
        <article class="ex-card" data-tags="<?= e(strtolower($art['topic'] . ' ' . $art['creator_name'])) ?>">
          <div class="ex-inner">
            <div class="ex-front">
              <div class="ex-thumb">
                <img src="<?= e($art['image_path']) ?>" alt="<?= e($art['title']) ?>" />
              </div>
              <div class="ex-body">
                <h3 class="ex-name"><?= e($art['title']) ?></h3>
                <p class="ex-meta"><?= e($art['topic']) ?> • <?= e($art['creator_name']) ?></p>
              </div>
            </div>
            <div class="ex-back">
              <h3>Deskripsi</h3>
              <p><?= nl2br(e($art['description'])) ?></p>
            </div>
          </div>
        </article>
