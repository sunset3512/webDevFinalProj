<?php

function openDatabase(): mysqli
{
    $config = require __DIR__ . '/config.local.php';

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $db = new mysqli(
        $config['host'],
        $config['username'],
        $config['password'],
        $config['database'],
        $config['port'] ?? 3306
    );

    $db->set_charset('utf8mb4');
    return $db;
}

function readGarments(mysqli $db, int $userId): array
{
    $statement = $db->prepare(
        'SELECT name, category, image_path, color, subtype
         FROM garments
         WHERE user_id = ?
         ORDER BY name'
    );
    $statement->bind_param('i', $userId);
    $statement->execute();
    $statement->bind_result($name, $category, $imagePath, $color, $subtype);

    $garments = [];

    while ($statement->fetch()) {
        $garments[] = [
            'name' => $name,
            'category' => $category,
            'image_path' => $imagePath,
			'color' => $color,
			'subtype' => $subtype
        ];
    }

    return $garments;
}
