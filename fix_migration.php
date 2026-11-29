<?php
// Fix migration record for verification columns
$pdo = new PDO('mysql:host=127.0.0.1;dbname=mymuse_db', 'root', '');
$pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('2026_11_11_041505_add_verification_columns_to_users_table', 1)");
echo "Migration record created successfully\n";