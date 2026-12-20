<section class="market-story" id="story" aria-labelledby="story-title">
    <img loading="lazy" src="images/brand-logo.jpg" alt="Sarawak Heritage Market hornbill emblem">
    <div>
        <h2 id="story-title">Our story</h2>
        <p>Sarawak Heritage Market brings four craft traditions together in one shop. Follow a pattern from a woven runner to a bead collar, or find a carved keepsake for your shelf.</p>
        <ul class="story-points">
            <li><strong>Our emblem.</strong> A hornbill and a shopping bag share one golden outline. Look inside the wing for the woven pattern.</li>
            <li><strong>Our shelves.</strong> Textiles for the table, beadwork to wear, baskets to carry and woodwork to keep.</li>
        </ul>
        <a href="<?= $admin ? '?page=admin&section=products' : '?page=shop#collection' ?>"><?= $admin ? 'Manage products' : 'Browse the four crafts' ?> <?= marketIcon('arrow') ?></a>
    </div>
</section>
