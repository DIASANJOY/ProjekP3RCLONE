<?php
require_once 'config/db.php';

try {
    // Delete all duplicate characters (keep only first occurrence of each name)
    $sql = "DELETE FROM characters WHERE id NOT IN (
        SELECT MIN(id) FROM (
            SELECT MIN(id) as id FROM characters GROUP BY name
        ) as t
    )";
    
    $pdo->exec($sql);
    
    echo "✓ Duplicate characters removed successfully!";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>
