<?php
// Test file to check if routes work
try {
    echo "Testing routes...\n";
    echo "transactions.index: " . route('transactions.index') . "\n";
    echo "transactions.create: " . route('transactions.create') . "\n";
    echo "All routes working!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
