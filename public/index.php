<?php
// main page to bring together outfit builder and clothing closet

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<script src="assets/js/closet.js" defer></script>
	<script src="assets/js/outfit-builder.js" defer></script>
	<script src="assets/js/upload.js" defer></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Outfit Selector</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Outfit Selector</h1>
    </header>

    <main class="outfit-layout">
        <section class="builder-panel" aria-labelledby="builder-heading">
            <h2 id="builder-heading">Outfit Builder</h2>
            <?php require __DIR__ . '/../app/views/outfit-builder.php'; ?>
            <?php require __DIR__ . '/../app/views/upload.php'; ?>
        </section>

        <section class="closet-panel" aria-labelledby="closet-heading">
            <h2 id="closet-heading">My Closet</h2>
            <?php require __DIR__ . '/../app/views/closet.php'; ?>
        </section>
    </main>
</body>
</html>
