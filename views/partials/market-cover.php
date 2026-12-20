<?php
$craftImages = [
    'Pua Kumbu Textiles' => 'product-pua-kumbu-table-runner.png',
    'Beadwork' => 'product-beaded-collar-necklace-flat.png',
    'Rattan Crafts' => 'product-rattan-basket.png',
    'Wood Carvings' => 'product-engraved-wooden-box.png',
];
?>
<section class="market-cover">
    <div class="cover-copy">
        <h1>Crafts of<br><em>Sarawak</em></h1>
        <p>Woven textiles, beadwork, rattan and carved wood.</p>
        <a class="button" href="<?= $admin ? '?page=admin&section=products' : '?page=shop#collection' ?>"><?= $admin ? 'Manage products' : 'Shop crafts' ?> <?= marketIcon('arrow') ?></a>
    </div>
    <div class="cover-reel" aria-label="Crafts in everyday settings">
        <img src="images/market-signature.jpg" alt="Textiles and craft objects arranged on a table" fetchpriority="high">
        <img hidden src="images/market-flatlay.jpg" alt="Woven bag, beadwork and carved keepsakes on linen">
        <img hidden src="images/heritage-hero.png" alt="Pua Kumbu runner in a table setting">
        <div class="reel-controls" hidden>
            <button type="button" data-step="-1" aria-label="Previous scene">‹</button>
            <button type="button" data-step="1" aria-label="Next scene">›</button>
        </div>
    </div>
</section>
<section class="craft-shelf" aria-labelledby="craft-title">
    <h2 id="craft-title">Shop by craft</h2>
    <div class="craft-tiles">
    <?php foreach ($categories as $category): ?>
        <a data-collection-link href="<?= $admin ? '?page=admin&amp;section=products' : '?page=shop&amp;category='.(int)$category['id'].'#collection' ?>">
            <img loading="lazy" alt="" src="images/<?= e($craftImages[$category['name']] ?? 'heritage-hero.png') ?>">
            <span><?= e($category['name']) ?> <?= marketIcon('arrow') ?></span>
        </a>
    <?php endforeach ?>
    </div>
</section>

