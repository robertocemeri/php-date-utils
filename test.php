<?php

require_once 'vendor/autoload.php';

use RobertoCemeri\DateUtils\DateUtils;
use function RobertoCemeri\DateUtils\{
    currentDate, 
    currentYear, 
    currentTime, 
    createDateUtils
};

echo "=== Testing PHP Date Utils ===\n\n";

// Test basic functions
echo "1. Basic Functions:\n";
echo "Current Date: " . currentDate() . "\n";
echo "Current Year: " . currentYear() . "\n";
echo "Current Time: " . currentTime() . "\n";

// Test with different formats
echo "\n2. Format Testing:\n";
echo "Formatted Date (DD/MM/YYYY): " . currentDate('DD/MM/YYYY') . "\n";
echo "Formatted Time (HH:mm): " . currentTime('HH:mm') . "\n";
echo "Custom Format: " . currentDate('YYYY年MM月DD日') . "\n";

// Test timezone functionality
echo "\n3. Timezone Testing:\n";
$nyUtils = createDateUtils('America/New_York');
echo "NY Date: " . $nyUtils->currentDate() . "\n";
echo "NY Time: " . $nyUtils->currentTime() . "\n";

$utcUtils = createDateUtils('UTC');
echo "UTC Date: " . $utcUtils->currentDate() . "\n";
echo "UTC Time: " . $utcUtils->currentTime() . "\n";

// Test date manipulation
echo "\n4. Date Manipulation:\n";
echo "5 days later: " . $nyUtils->addDays(5)->currentDate() . "\n";
echo "2 days ago: " . $nyUtils->subtractDays(2)->currentDate() . "\n";

// Test available timezones
echo "\n5. Timezone Info:\n";
$timezones = DateUtils::getAvailableTimezones();
echo "First 5 available timezones:\n";
print_r(array_slice($timezones, 0, 5));

// Test class usage
echo "\n6. Class Usage:\n";
$utils = new DateUtils('Europe/London');
echo "London DateTime: " . $utils->currentDateTime() . "\n";

echo "\n=== All tests completed successfully! ===\n";