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
