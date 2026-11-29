<?php
// Export SQLite users ke CSV file
// File ini akan membaca database.sqlite dan membuat file CSV yang bisa diimpor ke MySQL

$pdo = new PDO('sqlite:database/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$results = $pdo->query('SELECT * FROM users')->fetchAll(PDO::FETCH_ASSOC);

$file = fopen('users_sqlite_export.csv', 'w');
foreach ($results as $row) {
    fputcsv($file, $row);
}
fclose($file);

echo "Sukses diekspor: " . count($results) . " baris ke users_sqlite_export.csv";
echo "\nFile disimpan di: " . realpath('users_sqlite_export.csv');
?>