<?php declare(strict_types=1); ?>
<div class="story-page-intro"><h1>Our story</h1><p>Celebrating the crafts of Sarawak, one piece at a time.</p></div>
<?php require VIEW_PATH.'/partials/market-story.php'; ?>
<section class="story-values"><h2>Discover the collection</h2><p>From woven textiles and intricate beadwork to rattan and wood, each craft brings its own character to everyday life.</p><a class="button" href="<?= $admin ? '?page=admin&section=products' : '?page=shop#collection' ?>"><?= $admin ? 'Manage products' : 'Explore the collection' ?> <?= marketIcon('arrow') ?></a></section>
