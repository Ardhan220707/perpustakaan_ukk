<?php
require_once 'config/koneksi.php';

// Function to run SQL from file
function runSqlFile($conn, $filename) {
    if (!file_exists($filename)) {
        echo "File not found: $filename\n";
        return;
    }
    
    $sql = file_get_contents($filename);
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            if (mysqli_query($conn, $statement)) {
                // Success
            } else {
                echo "Error executing statement: " . mysqli_error($conn) . "\n";
            }
        }
    }
    echo "Executed $filename successfully.\n";
}

echo "Starting Migration...\n";

// 0. Disable FK Checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

// 1. Drop Tables to Reset
$tables = ['denda', 'peminjaman', 'buku', 'kategori', 'users'];
foreach ($tables as $table) {
    mysqli_query($conn, "DROP TABLE IF EXISTS $table");
}
echo "Old tables dropped.\n";

// 2. Run Library SQL (Schema)
runSqlFile($conn, 'library.sql');

// 3. Run Seed SQL (Data)
runSqlFile($conn, 'seed_buku.sql');

// 4. Create Triggers
// Drop Triggers if exist (redundant since tables dropped, but good practice)
mysqli_query($conn, "DROP TRIGGER IF EXISTS decrease_stock");
mysqli_query($conn, "DROP TRIGGER IF EXISTS increase_stock");

// Trigger decrease_stock (After Insert)
$sql_trigger1 = "
CREATE TRIGGER decrease_stock 
AFTER INSERT ON peminjaman
FOR EACH ROW
BEGIN
    UPDATE buku SET stok = stok - 1 WHERE id_buku = NEW.id_buku;
END";

if (mysqli_query($conn, $sql_trigger1)) {
    echo "Trigger 'decrease_stock' created successfully.\n";
} else {
    echo "Error creating trigger 1: " . mysqli_error($conn) . "\n";
}

// Trigger increase_stock (After Update to '3')
$sql_trigger2 = "
CREATE TRIGGER increase_stock 
AFTER UPDATE ON peminjaman
FOR EACH ROW
BEGIN
    IF NEW.status_peminjaman = '3' AND OLD.status_peminjaman != '3' THEN
        UPDATE buku SET stok = stok + 1 WHERE id_buku = NEW.id_buku;
    END IF;
END";

if (mysqli_query($conn, $sql_trigger2)) {
    echo "Trigger 'increase_stock' created successfully.\n";
} else {
    echo "Error creating trigger 2: " . mysqli_error($conn) . "\n";
}

// 5. Re-enable FK Checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

echo "Migration Completed Successfully!";
?>
