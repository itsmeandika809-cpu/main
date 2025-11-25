<?php
// QRIS Upload Final Solution - Standalone with Laravel DB
header('Content-Type: application/json');

// Disable error reporting that might interfere with JSON output
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);

// Method check with safety
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Response structure
function jsonResponse($success, $message, $data = null) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Load Laravel DB only
function loadLaravelDB() {
    static $loaded = false;
    if (!$loaded) {
        try {
            require_once '../vendor/autoload.php';
            $app = require_once '../bootstrap/app.php';
            $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
            $kernel->bootstrap();
            $loaded = true;
        } catch (Exception $e) {
            // Clean output and return error
            ob_clean();
            jsonResponse(false, 'Laravel bootstrap failed: ' . $e->getMessage());
        }
    }
}

// GET - Get current QRIS
if ($method === 'GET') {
    try {
        loadLaravelDB();
        
        $qris = \App\Models\Setting::where('key', 'qris_code')->first();
        
        if ($qris && $qris->value) {
            $path = '../public/' . $qris->value;
            if (file_exists($path)) {
                jsonResponse(true, 'QRIS found', [
                    'filename' => basename($path),
                    'path' => $qris->value,
                    'url' => 'images/qris/' . basename($path),
                    'size' => filesize($path)
                ]);
            }
        }
        
        jsonResponse(false, 'No QRIS found');
        
    } catch (Exception $e) {
        jsonResponse(false, 'Error: ' . $e->getMessage());
    }
}

// POST - Upload new QRIS
if ($method === 'POST') {
    try {
        // Check file
        if (!isset($_FILES['qris_image'])) {
            jsonResponse(false, 'No file uploaded');
        }
        
        $file = $_FILES['qris_image'];
        
        // Check upload error
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors = [
                1 => 'File too large (upload_max_filesize)',
                2 => 'File too large (MAX_FILE_SIZE)',
                3 => 'File partially uploaded',
                4 => 'No file uploaded',
                6 => 'Missing temp folder',
                7 => 'Failed to write file',
                8 => 'Upload stopped by extension'
            ];
            jsonResponse(false, $errors[$file['error']] ?? "Upload error: {$file['error']}");
        }
        
        // Validate size (2MB)
        if ($file['size'] > 2 * 1024 * 1024) {
            jsonResponse(false, 'File too large. Max 2MB.');
        }
        
        // Validate type
        $allowed = ['jpeg', 'jpg', 'png', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            jsonResponse(false, 'Invalid file type. Allowed: ' . implode(', ', $allowed));
        }
        
        // Create directory
        $uploadDir = '../public/images/qris';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Generate filename
        $filename = 'qris_' . date('YmdHis') . '_' . uniqid() . '.' . $ext;
        $targetPath = $uploadDir . '/' . $filename;
        
        // Move file
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            jsonResponse(false, 'Failed to move uploaded file');
        }
        
        // Verify file
        if (!file_exists($targetPath) || filesize($targetPath) === 0) {
            jsonResponse(false, 'File upload verification failed');
        }
        
        // Load Laravel and update DB
        loadLaravelDB();
        
        // Delete old QRIS
        $oldQris = \App\Models\Setting::where('key', 'qris_code')->first();
        if ($oldQris && $oldQris->value) {
            $oldPath = '../public/' . $oldQris->value;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }
        
        // Update database
        \App\Models\Setting::updateOrCreate(
            ['key' => 'qris_code'],
            ['value' => 'images/qris/' . $filename]
        );
        
        jsonResponse(true, 'QRIS uploaded successfully!', [
            'filename' => $filename,
            'path' => 'images/qris/' . $filename,
            'url' => 'images/qris/' . $filename,
            'size' => filesize($targetPath)
        ]);
        
    } catch (Exception $e) {
        jsonResponse(false, 'Upload error: ' . $e->getMessage());
    }
}

// Invalid method
jsonResponse(false, 'Invalid method: ' . $method);
?>
