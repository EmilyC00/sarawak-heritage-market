<?php
declare(strict_types=1);

// Function to draw ONE product card
function card(array $p): void {
    global $admin;
    $image = productImage($p);
    $stock = (int)$p['stock'];
    ?>
    <article>
        <!-- Check path -->
        <?php if (preg_match('~^images/[\w-]+\.(jpg|jpeg|png|webp)$~iD', $image)
            && is_file(PUBLIC_PATH.'/'.$image)): ?>
            <button class="image-button" type="button"
                data-zoom="<?= e($image) ?>" data-alt="<?= e($p['name']) ?>"
                aria-label="Enlarge image of <?= e($p['name']) ?>">
                <img src="<?= e($image) ?>" alt="<?= e($p['name']) ?>">
            </button>
        <?php else: ?>
            <img class="sample-image" src="images/heritage-hero.png"
                alt="Craft collection illustrative photograph">
        <?php endif ?>

        <small><?= e($p['category']) ?></small>

        <h2>
            <a href="?page=product&amp;id=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a>
        </h2>

        <p><?= e($p['description']) ?></p>
        <strong><?= money($p['price']) ?></strong>

        <?php if ($stock <= 0): ?>
            <span class="badge badge-out">Sold Out</span>
        <?php elseif ($stock <=3 ): ?>
            <span class="badge badge-low">Only <?= $stock ?> left</span>
        <?php else: ?>
            <p><?= $stock ?> in stock</p>
        <?php endif ?>

        <?php if (!$admin && $stock > 0): ?>
            <form method="post" action="?page=cart">
                <?= token() ?>
                <input type="hidden" name="action" value="cart">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <input type="hidden" name="qty" value="1">
                <button><?= marketIcon('bag') ?> Add to cart</button>
            </form>
        <?php endif ?>
    </article>
    <?php
}