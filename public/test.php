<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== PHP TEST ===<br>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Memory Limit: " . ini_get('memory_limit') . "<br>";
echo "Display Errors: " . ini_get('display_errors') . "<br>";
echo "=== TEST BERHASIL ===";
?>
