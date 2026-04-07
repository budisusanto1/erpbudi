<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BackupController extends Controller
{
    public function index()
    {
        $backups = [];
        $backupPath = storage_path('app/backups');
        
        if (File::exists($backupPath)) {
            $files = File::allFiles($backupPath);
            foreach ($files as $file) {
                if ($file->getExtension() === 'zip') {
                    $backups[] = [
                        'filename' => $file->getFilename(),
                        'path' => $file->getPathname(),
                        'size' => $this->formatBytes($file->getSize()),
                        'created_at' => date('Y-m-d H:i:s', $file->getMTime()),
                    ];
                }
            }
        }
        
        return view('backup.index', compact('backups'));
    }

    public function create()
    {
        try {
            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.zip';
            $backupPath = storage_path('app/backups');
            
            if (!File::exists($backupPath)) {
                File::makeDirectory($backupPath, 0755, true);
            }

            $zip = new ZipArchive();
            $zipPath = $backupPath . '/' . $filename;
            
            if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
                $this->addDatabaseToZip($zip);
                $this->addUploadsToZip($zip);
                $zip->close();
                
                return response()->download($zipPath)->deleteFileAfterSend(true);
            }
            
            return redirect()->back()->with('error', 'Failed to create backup');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function download($filename)
    {
        $filePath = storage_path('app/backups/' . $filename);
        
        if (!File::exists($filePath)) {
            return redirect()->back()->with('error', 'Backup file not found');
        }
        
        return response()->download($filePath);
    }

    public function delete($filename)
    {
        $filePath = storage_path('app/backups/' . $filename);
        
        if (File::exists($filePath)) {
            File::delete($filePath);
            return redirect()->back()->with('success', 'Backup deleted successfully');
        }
        
        return redirect()->back()->with('error', 'Backup file not found');
    }

    private function addDatabaseToZip($zip)
    {
        $tables = DB::select('SHOW TABLES');
        
        foreach ($tables as $table) {
            $tableData = DB::table($table)->get()->toArray();
            
            $tableSql = '';
            foreach ($tableData as $row) {
                $tableSql .= "INSERT INTO `{$table}` (";
                foreach (array_keys($row) as $column) {
                    $tableSql .= "`{$column}`,";
                }
                $tableSql .= "'" . implode(",", array_map(function($value) {
                        return addslashes($value);
                    }, $row)) . ")'";
                $tableSql .= "),";
            }
            $tableSql = rtrim($tableSql, ',') . ";\n";
            
            $zip->addFromString($tableSql, $table . '.sql');
        }
    }

    private function addUploadsToZip($zip)
    {
        $uploadPath = public_path('uploads');
        if (File::exists($uploadPath)) {
            $files = scandir($uploadPath);
            foreach ($files as $file) {
                if (is_file($uploadPath . '/' . $file)) {
                    $zip->addFile($uploadPath . '/' . $file, 'uploads/' . $file);
                }
            }
        }
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
