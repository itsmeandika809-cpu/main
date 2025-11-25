<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index()
    {
        $backups = $this->getBackupFiles();
        return view('admin.backup.index', compact('backups'));
    }

    public function create()
    {
        try {
            $filename = 'backup_' . date('Y-m-d_His') . '.sql';
            $path = storage_path('app/backups/' . $filename);

            // Create backups directory if not exists
            if (!file_exists(storage_path('app/backups'))) {
                mkdir(storage_path('app/backups'), 0755, true);
            }

            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');

            // Create backup using mysqldump
            $command = sprintf(
                'mysqldump -h %s -u %s -p%s %s > %s',
                escapeshellarg($host),
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($database),
                escapeshellarg($path)
            );

            exec($command, $output, $returnVar);

            if ($returnVar === 0) {
                return redirect()->route('admin.backup.index')
                    ->with('success', 'Backup berhasil dibuat: ' . $filename);
            } else {
                return redirect()->route('admin.backup.index')
                    ->with('error', 'Gagal membuat backup. Pastikan mysqldump tersedia.');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.backup.index')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function download($filename)
    {
        $path = storage_path('app/backups/' . $filename);

        if (!file_exists($path)) {
            return redirect()->route('admin.backup.index')
                ->with('error', 'File backup tidak ditemukan.');
        }

        return response()->download($path);
    }

    public function destroy($filename)
    {
        $path = storage_path('app/backups/' . $filename);

        if (file_exists($path)) {
            unlink($path);
            return redirect()->route('admin.backup.index')
                ->with('success', 'Backup berhasil dihapus.');
        }

        return redirect()->route('admin.backup.index')
            ->with('error', 'File backup tidak ditemukan.');
    }

    public function restore($filename)
    {
        try {
            $path = storage_path('app/backups/' . $filename);

            if (!file_exists($path)) {
                return redirect()->route('admin.backup.index')
                    ->with('error', 'File backup tidak ditemukan.');
            }

            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');

            // Restore backup using mysql
            $command = sprintf(
                'mysql -h %s -u %s -p%s %s < %s',
                escapeshellarg($host),
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($database),
                escapeshellarg($path)
            );

            exec($command, $output, $returnVar);

            if ($returnVar === 0) {
                return redirect()->route('admin.backup.index')
                    ->with('success', 'Backup berhasil direstore.');
            } else {
                return redirect()->route('admin.backup.index')
                    ->with('error', 'Gagal merestore backup.');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.backup.index')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    private function getBackupFiles()
    {
        $backupPath = storage_path('app/backups');
        
        if (!file_exists($backupPath)) {
            return [];
        }

        $files = scandir($backupPath);
        $backups = [];

        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                $backups[] = [
                    'name' => $file,
                    'size' => filesize($backupPath . '/' . $file),
                    'date' => date('Y-m-d H:i:s', filemtime($backupPath . '/' . $file)),
                ];
            }
        }

        return $backups;
    }
}
