
<?php
require_once 'config.php';

try {
    db();
    echo "Island Xpress database connected successfully!";
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
}
