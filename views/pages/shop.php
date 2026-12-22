<?php
declare(strict_types=1);

$catalogue = catalogue();

// Get categories
$categories = $categories ?? ($catalogue['categories'] ?? []);

// Selected filters
$selectedCategoryId = (int)($_GET['category'] ?? 0);
$selectedRange = is_string($_GET['range'] ?? null)
    ? $_GET['range'] : '';
$selectedSort = is_string($_GET['sort'] ?? null)
    ? $_GET['sort'] : '';
$searchQuery = is_string($_GET['q'] ?? null)
    ? $_GET['q'] : '';

// Default heritage note
$storyEyebrow = 'Sarawak Heritage Market';
$storyTitle = 'Living Traditions of Borneo';
$storyText = 'Explore handcrafted pieces from across Sarawak, including traditional weaving, beadwork, rattan crafting and woodcarving. Select a category to discover its unique cultural heritage.';

// Find selected category
$activeCategory = null;

foreach ($categories as $category) {
    if ((int)$category['id'] === $selectedCategoryId) {
        $activeCategory = $category;
        break;
    }
}

// Change heritage note based on selected category
if ($activeCategory !== null) {

    // Category name
    $storyEyebrow = $activeCategory['name'];

    // Retrieve title from database
    $storyTitle = !empty($activeCategory['story_title'])
        ? $activeCategory['story_title']
        : 'The Story Behind ' . $activeCategory['name'];

    // Retrieve description from database
    $storyText = !empty($activeCategory['story_text'])
        ? $activeCategory['story_text']
        : 'Discover the cultural heritage behind this traditional craft.';
}
?>

<!-- SHOP HEADING -->

<div class="collection-heading shop-heading">

    <h1 id="collection" tabindex="-1">
        Explore the collection
    </h1>

    <p>
        Find a piece for your home or a thoughtful gift.
    </p>

</div>


<!-- SEARCH AND FILTER FORM -->

<form id="filters" class="row" method="get">

    <input type="hidden" name="page" value="shop">


    <!-- SEARCH -->

    <label>
        Search

        <input
            name="q"
            maxlength="100"
            placeholder="Search crafts, e.g. basket"
            value="<?= e($searchQuery) ?>"
        >

    </label>


    <!-- CATEGORY -->

    <label>
        Category

        <select name="category">

            <option value="0">
                All categories
            </option>

            <?php foreach ($categories as $c): ?>

                <option
                    value="<?= (int)$c['id'] ?>"
                    <?= $selectedCategoryId === (int)$c['id']
                        ? 'selected'
                        : '' ?>
                >

                    <?= e($c['name']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </label>


    <!-- PRICE RANGE -->

    <label>
        Price range

        <select name="range">

            <option value="">
                Any price
            </option>

            <?php
            $priceRanges = [
                '0-50' => 'Up to RM 50',
                '50-100' => 'RM 50.01 - RM 100',
                '100-200' => 'RM 100.01 - RM 200',
                '200-plus' => 'Above RM 200'
            ];
            ?>

            <?php foreach ($priceRanges as $value => $label): ?>

                <option
                    value="<?= e($value) ?>"
                    <?= $selectedRange === $value
                        ? 'selected'
                        : '' ?>
                >

                    <?= e($label) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </label>


    <!-- SORT -->

    <label>
        Sort by

        <select name="sort">

            <option value="">
                Featured
            </option>

            <option
                value="low"
                <?= $selectedSort === 'low'
                    ? 'selected'
                    : '' ?>
            >
                Price low to high
            </option>

            <option
                value="high"
                <?= $selectedSort === 'high'
                    ? 'selected'
                    : '' ?>
            >
                Price high to low
            </option>

        </select>

    </label>


    <!-- APPLY BUTTON -->

    <button type="submit">
        Apply filters
    </button>


    <!-- CLEAR BUTTON -->

    <a href="?page=shop" class="btn-clear">
        Clear filters
    </a>

</form>


<!-- CATEGORY HERITAGE NOTE -->

<section class="category-story-banner">

    <span class="story-eyebrow">

        <?= e($storyEyebrow) ?>
        &bull; Heritage Note

    </span>


    <h2>

        <?= e($storyTitle) ?>

    </h2>


    <p>

        <?= e($storyText) ?>

    </p>

</section>


<!-- SEARCH RESULT MESSAGE -->

<p id="result" role="status"></p>


<!-- PRODUCT CARDS -->

<div
    id="cards"
    class="grid"
    data-csrf="<?= e($_SESSION['csrf']) ?>"
>

    <?php foreach ($catalogue['items'] as $p): ?>

        <?php card($p); ?>

    <?php endforeach; ?>


    <?php if (empty($catalogue['items'])): ?>

        <p>No matching products.</p>

    <?php endif; ?>

</div>


<!-- PAGINATION -->

<div
    id="pages"
    data-page="<?= (int)$catalogue['page'] ?>"
    data-pages="<?= (int)$catalogue['pages'] ?>"
>
</div>


<!-- BAG ICON -->

<template id="bag-icon">
    <?= marketIcon('bag') ?>
</template>


<!-- JAVASCRIPT -->

<script src="assets/js/catalogue.js?v=5" defer></script>
<!-- <script src="assets/js/catalogue.js?v=5" defer></script> -->