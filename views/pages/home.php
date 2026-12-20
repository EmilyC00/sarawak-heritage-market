<?php declare(strict_types=1);
$featured = run("SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id=p.category_id
    WHERE p.is_available=1 AND p.stock>0 AND p.id=(SELECT MIN(choice.id) FROM products choice
        WHERE choice.category_id=p.category_id AND choice.is_available=1 AND choice.stock>0
        AND choice.name NOT IN ('Pua Kumbu Table Runner', 'Beaded Collar Necklace', 'Rattan Basket', 'Engraved Wooden Box'))
    ORDER BY c.id LIMIT 4")->fetchAll();
?>
<?php require VIEW_PATH.'/partials/market-cover.php'; ?>
<section class="featured-section" aria-labelledby="featured-title">
    <div class="featured-heading"><div><h2 id="featured-title">Featured favourites</h2><p>Discover a selection from our collection.</p></div><a href="<?= $admin ? '?page=admin&section=products' : '?page=shop#collection' ?>"><?= $admin ? 'Manage products' : 'View all crafts' ?> <?= marketIcon('arrow') ?></a></div>
    <div id="cards" class="grid"><?php foreach ($featured as $p) { card($p); } ?></div>
</section>
<section class="home-story"><div><h2>Crafted with a sense of place</h2><p>Discover the patterns, materials and craft traditions behind our collection.</p><a href="?page=story">Discover our story <?= marketIcon('arrow') ?></a></div><img src="images/market-flatlay.jpg" alt="A selection of Sarawak crafts"></section>
<script src="assets/js/cover.js?v=3" defer></script>
