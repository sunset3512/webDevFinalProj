<?php

// connecting login
require_once __DIR__ . '/../app/auth.php';

$userId = currentUserId();

if ($userId === null) {
    header('Location: login.php', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validFormToken()) {
        http_response_code(403);
        exit('Please reload the page and try again.');
    }

    if (isset($_POST['logout'])) {
        $_SESSION = [];
        session_regenerate_id(true);
        header('Location: login.php', true, 303);
        exit;
    }
}


// Handle garment uploads before rendering the page.
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_garment'])) {
    $savedFile = null;
    $status = 'error';

    try{
        require_once __DIR__ . '/../app/db.php';

        $name = trim($_POST['name'] ?? '');
        $category = $_POST['category'] ?? '';
        $color = trim($_POST['color'] ?? '');
        $subtype = trim($_POST['subtype'] ?? '');
        $image = $_FILES['clothing-image'] ?? null;

        $categories = ['tops', 'bottoms', 'dresses', 'shoes'];

        if($name === '' || $color === '' || !in_array($category, $categories, true)) {
            throw new RuntimeException('Missing garment details or invalid category.');
        }

        if($image === null || $image['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('PHP upload error: ' . ($image['error'] ?? 'no file'));
        }

        $extensions = [
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
        ];

        $imageInfo = getimagesize($image['tmp_name']);
        $extension = $extensions[$imageInfo['mime'] ?? ''] ?? null;

        if($extension === null) {
            throw new RuntimeException('Choose a PNG, JPEG, or WebP image.');
        }

        $uploadDir = defined('GARMENT_UPLOAD_DIR')
            ? GARMENT_UPLOAD_DIR
            : __DIR__ . '/uploads';

        if(!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            throw new RuntimeException('Could not create the uploads folder.');
        }

        require_once __DIR__ . '/../app/background.php';

        $config = require __DIR__ . '/../app/config.local.php';
        $apiKey = $config['removebg_api_key'] ?? null;
        
        if($apiKey) {
            // when background removed, it must be saved as a PNG
            $filename = bin2hex(random_bytes(16)) . '.png';
            $destination = $uploadDir . '/' . $filename;
            $imagePath = 'uploads/' . $filename;
        
            file_put_contents($destination, removeBackground($image['tmp_name'], $apiKey));
        } 
        else {
            $filename = bin2hex(random_bytes(16)) . '.' . $extension;
            $destination = $uploadDir . '/' . $filename;
            $imagePath = 'uploads/' . $filename;
        
            if(!move_uploaded_file($image['tmp_name'], $destination)) {
                throw new RuntimeException('Could not save the uploaded image.');
            }
        }
        
        $savedFile = $destination;

        $db = openDatabase();
        $statement = $db->prepare(
            'INSERT INTO garments (name, category, color, subtype, image_path,
user_id)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $statement->bind_param('sssssi', $name, $category, $color, $subtype,
$imagePath, $userId);
        $statement->execute();

        $status = 'success';
    } catch (Throwable $error) {
        if ($savedFile !== null) {
            unlink($savedFile);
        }

        error_log('Garment upload failed: ' . $error->getMessage());
    }

    header('Location: index.php?upload=' . $status, true, 303);
    exit;
}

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

		<form method="post" action="index.php">
        	<input type="hidden" name="form_token" value="<?= formToken() ?>">
        	<button type="submit" name="logout" value="1">Sign out</button>
    	</form>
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
