<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/../data/shop.db');
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
echo "Base créée.\n";