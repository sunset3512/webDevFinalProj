// php connection to mariaDB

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

function readGarments(mysqli $db): array
{
    $result = $db->query(
        'SELECT name, category, image_path FROM garments ORDER BY name'
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}
