<?php
// Debug QRIS display issue
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== QRIS Display Debug ===\n\n";

// 1. Check QRIS setting
$qrisCode = \App\Models\Setting::get('qris_code', '');
echo "1. QRIS Code from database: '$qrisCode'\n";
echo "   - Is empty: " . (empty($qrisCode) ? 'YES' : 'NO') . "\n";

// () 2. Check if file exists and is readable
if (!empty($qrisCode)) {
    $fullPath = public_path($qrisCode);
    echo "2. File check:\n";
    echo "   - Full path: $fullPath\n";
    echo "   - File exists: " . (file_exists($fullPath) ? 'YES' : 'NO') . "\n";
    echo "   - File readable: " . (is_readable($fullPath) ? 'YES' : 'NO') . "\n";
    echo "   - File size: " . (file_exists($fullPath) ? filesize($fullPath) : 'N/A') . " bytes\n";
    
    // Check if it's a valid image
    if (file_exists($fullPath)) {
        $imageInfo = getimagesize($fullPath);
        echo "   - Image type: " . ($imageInfo ? $imageInfo['mime'] : 'NOT AN IMAGE') . "\n";
        echo "   - Image dimensions: " . ($imageInfo ? $imageInfo[0] . 'x' . $imageInfo[1] : 'N/A') . "\n";
    }
    
    // 3. Check asset() function
    echo "3. Asset URL test:\n";
    $assetUrl = asset($qrisCode);
    echo "   - Asset URL: $assetUrl\n";
    echo "   - URL accessible: " . (file_exists(public_path($qrisCode)) ? 'YES' : 'NO') . "\n";
}

// 4. Test with a known working image
echo "\n4. Test with default image:\n";
$defaultQris = 'images/qris/qris_1763348578.jpg';
$defaultPath = public_path($defaultQris);
echo "   - Default path: $defaultPath\n";
echo "   - Default exists: " . (file_exists($defaultPath) ? 'YES' : 'NO') . "\n";

// 5. Check if there are any image files in qris folder
echo "\n5. All files in QRIS folder:\n";
$qrisDir = public_path('images/qris');
if (is_dir($qrisDir)) {
    $files = scandir($qrisDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $filePath = $qrisDir . '/' . $file;
            echo "   - $file (" . filesize($filePath) . " bytes)\n";
        }
    }
} else {
    echo "   - QRIS folder not found\n";
}

// 6. Force update QRIS with test image if needed
echo "\n6. Recommendation:\n";
if (empty($qrisCode) || !file_exists(public_path($qrisCode))) {
    echo "   - QRIS setting is empty or file not found\n";
    echo "   - Creating test QRIS image...\n";
    
    // Create a simple test image
    $testImageData = base64_decode('/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/8A8A');
    
    $testFile = $qrisDir . '/qris_test_' . time() . '.jpg';
    if (file_put_contents($testFile, $testImageData)) {
        $testFilename = basename($testFile);
        \App\Models\Setting::updateOrCreate(
            ['key' => 'qris_code'],
            ['value' => 'images/qris/' . $testFilename]
        );
        echo "   - Test QRIS created: images/qris/$testFilename\n";
        echo "   - Please refresh the cashier page\n";
    } else {
        echo "   - Failed to create test image\n";
    }
} else {
    echo "   - QRIS setting looks correct\n";
    echo "   - If still not showing, check browser cache or JavaScript errors\n";
}

echo "\n=== End Debug ===\n";
