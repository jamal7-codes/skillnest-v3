<?php
try {
    $pdo = new PDO(
        'mysql:host=db;dbname=skillnest_v3;charset=utf8mb4',
        'root',
        'root',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    exit('database error: ' . $e->getMessage());
}
