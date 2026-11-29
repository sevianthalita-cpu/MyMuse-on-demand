<?php
// Check SQLite database status
$pdo = new PDO('sqlite:database/database.sqlite');
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
echo "Tables in SQLite: \n";
print_r($tables);

if (in_array('users', $tables)) {
    $count = $pdo->query('SELECT count(*) FROM users')->fetchColumn();
    echo "Users count: $count\n";
    
    // Cek struktur kolom
    $columns = $pdo->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_ASSOC);
    echo "Columns: \n";
    print_r(array_column($columns, 'name'));
}
?>