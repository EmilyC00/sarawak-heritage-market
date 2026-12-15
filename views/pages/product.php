<?php declare(strict_types=1);
$p=run('SELECT p.*,c.name AS category FROM products p JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.is_available=1',[(int)($_GET['id']??0)])->fetch();
if ($p) {
    $mainImage=productImage($p);
    $views = array_values(array_filter([$mainImage, sceneImage($mainImage)]));
    ?>
    <a class="back-link" href="?page=shop#collection">Back to collection</a>
    <section class="product-detail">
      <div class="gallery" data-gallery data-images="<?= e(json_encode($views,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)) ?>" data-name="<?= e($p['name']) ?>">
        <div class="gallery-stage">
          <button type="button" class="image-button gallery-image" data-zoom="<?= e($mainImage) ?>" data-alt="<?= e($p['name']) ?>" aria-label="Enlarge image of <?= e($p['name']) ?>"><img src="<?= e($mainImage) ?>" alt="<?= e($p['name']) ?>"></button>
          <?php if(count($views)>1): ?><button type="button" class="gallery-arrow previous" data-gallery-move="-1" aria-label="Previous image"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5 8 12l7 7"/></svg></button><button type="button" class="gallery-arrow next" data-gallery-move="1" aria-label="Next image"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button><?php endif ?>
        </div>
        <?php if(count($views)>1): ?><p class="gallery-counter" aria-live="polite">1 / <?= count($views) ?></p><?php endif ?>
        <p class="image-note">Select the image to enlarge.</p>
      </div>
      <div class="product-copy"><p class="eyebrow"><?= e($p['category']) ?></p><h1><?= e($p['name']) ?></h1><strong class="product-price"><?= money($p['price']) ?></strong><p><?= e($p['description']) ?></p>
        <?php $notes = require VIEW_PATH.'/partials/styling-notes.php'; ?>
        <?php if (isset($notes[$p['name']])): ?><p class="styling-note"><?= e($notes[$p['name']]) ?></p><?php endif ?>
        <?php if (!empty($p['specifications'])): ?><h2>Product details</h2><ul class="spec-list"><?php foreach(explode(' · ',$p['specifications']) as $spec): ?><li><?= e($spec) ?></li><?php endforeach ?></ul><?php endif ?>
        <p><?= (int)$p['stock'] ?> in stock</p>
        <?php if($p['stock']>0): ?><form method="post" action="?page=cart"><?= token() ?><input type="hidden" name="action" value="cart"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="qty" value="1"><button><?= marketIcon('bag') ?> Add to cart</button></form><?php else: ?><p>Currently out of stock.</p><?php endif ?>
      </div>
    </section>
    <?php
    $recommendations = run('SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id=p.category_id WHERE p.is_available=1 AND p.id<>? ORDER BY (p.category_id=?) DESC, p.id LIMIT 4', [(int)$p['id'], (int)$p['category_id']])->fetchAll();
    ?>
    <?php if ($recommendations): ?>
    <section class="recommendations" aria-labelledby="recommendations-title">
      <div class="featured-heading"><div><h2 id="recommendations-title">You may also like</h2><p>Explore more crafts from our collection.</p></div><a href="?page=shop#collection">View all crafts <?= marketIcon('arrow') ?></a></div>
      <div id="cards" class="grid"><?php foreach ($recommendations as $recommendation) { card($recommendation); } ?></div>
    </section>
    <?php endif ?>
    <?php
} else { echo '<p>Product unavailable.</p>'; }
