<?php

require_once __DIR__ . '/../db.php';

$sections = [
    'tops' => 'Tops',
    'bottoms' => 'Bottoms',
    'dresses' => 'Dresses',
    'shoes' => 'Shoes',
];

$garmentsByCategory = [];

try {
    $db = openDatabase();
    $garments = readGarments($db, $userId);

	$normalizeTag = static function ($value): string {
    	return is_string($value) ? strtolower(trim($value)) : '';
	};

	$selectedColor = $normalizeTag($_GET['color'] ?? '');
	$selectedStyle = $normalizeTag($_GET['style'] ?? '');

	// Build the dropdowns from the full closet so choices stay available after filtering.
	$colors = [];
	$styles = [];

	foreach ($garments as $garment) {
    	$color = $normalizeTag($garment['color']);
    	$style = $normalizeTag($garment['subtype']);

    	if ($color !== '') {
        	$colors[$color] = $color;
    	}
    	if ($style !== '') {
        	$styles[$style] = $style;
    	}
	}

ksort($colors);
ksort($styles);

$garments = array_filter(
    $garments,
    static function (array $garment) use ($normalizeTag, $selectedColor, $selectedStyle): bool {
        return ($selectedColor === '' || $normalizeTag($garment['color']) === $selectedColor)
            && ($selectedStyle === '' || $normalizeTag($garment['subtype']) === $selectedStyle);
    }
);

    // Group each garment under its category.
    foreach ($garments as $garment) {
        $garmentsByCategory[$garment['category']][] = $garment;
    }
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    echo '<p>Could not load the closet. Check the database connection.</p>';
    return;
}
?>

<form method="get" action="index.php" class="closet-filters">
    <label for="filter-color">Color</label>
    <select id="filter-color" name="color">
        <option value="">All colors</option>
        <?php foreach ($colors as $color): ?>
            <option value="<?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>"
                <?= $color === $selectedColor ? 'selected' : '' ?>>
                <?= htmlspecialchars(ucfirst($color), ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="filter-style">Style</label>
    <select id="filter-style" name="style">
        <option value="">All styles</option>
        <?php foreach ($styles as $style): ?>
            <option value="<?= htmlspecialchars($style, ENT_QUOTES, 'UTF-8') ?>"
                <?= $style === $selectedStyle ? 'selected' : '' ?>>
                <?= htmlspecialchars(ucfirst($style), ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Apply filters</button>
    <a href="index.php">Clear filters</a>
</form>

<?php if (($selectedColor !== '' || $selectedStyle !== '') && $garments === []): ?>
    <p>No garments match these filters.</p>
<?php endif; 
?>

<div class="closet-sections">
    <?php foreach ($sections as $category => $label): ?>
        <?php $items = $garmentsByCategory[$category] ?? []; ?>

        <section aria-labelledby="closet-<?= $category ?>-heading">
            <h3 id="closet-<?= $category ?>-heading"><?= $label ?></h3>

            <?php if ($items === []): ?>
                <p>No items yet.</p>
            <?php else: ?>
                <div class="closet-slider">
                    <button type="button" class="closet-arrow"
                            data-direction="-1" aria-label="Previous <?= $label ?>">
                        ‹
                    </button>

                    <div class="closet-track" tabindex="0" role="region"
                         aria-label="<?= $label ?> clothing items">
                        <?php foreach ($items as $garment): ?>
                            <?php
                            $name = htmlspecialchars($garment['name'], ENT_QUOTES, 'UTF-8');
                            $imagePath = htmlspecialchars($garment['image_path'], ENT_QUOTES, 'UTF-8');
                            ?>

                            <figure class="garment-card" data-category= "<?= htmlspecialchars($garment['category'], ENT_QUOTES, 'UTF-8') ?>">
                                <img src="<?= $imagePath ?>" alt="<?= $name ?>" draggable="true">
                                <figcaption><?= $name ?></figcaption>
                            </figure>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" class="closet-arrow"
                            data-direction="1" aria-label="Next <?= $label ?>">
                        ›
                    </button>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</div>
