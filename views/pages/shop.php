<?php declare(strict_types=1);
$catalogue=catalogue(); ?>

    <div class="collection-heading shop-heading"><h1 id="collection" tabindex="-1">Explore the collection</h1><p>Find a piece for your home or a thoughtful gift.</p></div>

    <!-- Search bar and filter -->
    <form id="filters" class="row" method="get">
        <input type="hidden" name="page" value="shop">

        <!-- Search bar -->
        <label>Search
            <input name="q" maxlength="100" placeholder="Search crafts, e.g. basket"
                value="<?= e(is_string($_GET['q'] ?? null) ? $_GET['q'] : '') ?>">
        </label>

        <!-- Category selection -->
        <label>Category
            <select name="category">
            <option value="0">All categories</option>

            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>"
                    <?= (int)($_GET['category'] ?? 0)===(int)$c['id']?'selected':'' ?>>
                    <?= e($c['name']) ?>
                </option>
            <?php endforeach ?>

            </select>
        </label>

        <label>Price range
            <select name="range">
                <option value="">Any price</option>
                <?php foreach (['0-50'=>'Up to RM 50','50-100'=>'RM 50.01 – RM 100','100-200'=>'RM 100.01 – RM 200','200-plus'=>'Above RM 200'] as $value=>$label): ?>
                    <option value="<?= e($value) ?>" <?= ($_GET['range']??'')===$value?'selected':'' ?>><?= e($label) ?></option>
                <?php endforeach ?>
            </select>
        </label>
        <!-- Sort by -->
        <label>Sort by
            <select name="sort">

                <option value="">Featured</option>
                <option value="low" <?= ($_GET['sort']??'')==='low'?'selected':'' ?>>
                    Price low to high
                </option>
                <option value="high" <?= ($_GET['sort']??'')==='high'?'selected':'' ?>>
                    Price high to low
                </option>

            </select>
        </label>

        <!-- Apply button -->
        <button>Apply filters</button>
        <a href="?page=shop" class="btn-clear">Clear filters</a>
    </form>

    <!-- Empty message line, display search result message -->
    <p id="result" role="status"></p>


    <!-- Product cards container -->
    <div id="cards" class="grid" data-csrf="<?= e($_SESSION['csrf']) ?>">
        <?php foreach ($catalogue['items'] as $p) { card($p); } ?>

        <?php if (!$catalogue['items']): ?>
            <p>No matching products.</p>
        <?php endif ?>
    </div>

    <!-- Empty container for Previous/Next Buttons -->
    <div id="pages" data-page="<?= $catalogue['page'] ?>" data-pages="<?= $catalogue['pages'] ?>">
    </div>


    <template id="bag-icon"><?= marketIcon('bag') ?></template>
    <script src="assets/js/catalogue.js?v=5" defer></script>
