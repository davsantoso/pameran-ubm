<?php /** @var array $ex baris dari fetch_exhibitions() */ ?>
        <article class="ex-card">
          <a href="exhibition.php?id=<?= (int) $ex['id'] ?>">
            <div class="ex-thumb">
              <img src="<?= e($ex['cover'] ?: 'assets/images/ex1.png') ?>" alt="<?= e($ex['title']) ?>" />
            </div>
            <div class="ex-body">
              <h3 class="ex-name"><?= e($ex['title']) ?></h3>
              <p class="ex-meta"><?= e(format_date_range($ex['date'], $ex['end_date'])) ?></p>
            </div>
          </a>
        </article>
