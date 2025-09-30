<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class BackupDatabaseController extends Controller
{
    public function index()
    {
        $backupPath = public_path('backups');
        $backupFiles = $this->getDirectoryContents($backupPath);

        return view('pages.backups.index', [
            'backupFiles' => $backupFiles
        ]);
    }

    public function backupStore()
    {
        Artisan::call('db:backup');

        toastr()->success('Nüsxə uğurla alındı', 'Əla');
        return redirect()->back();
    }

    public function restore()
    {
        if (!request('path')) {
            abort(404);
        }

        $path = str_replace(config('app.url'), '', request('path'));
        $filePath = public_path($path);

//        dd($path);

        if (!File::exists($filePath)) {
            toastr()->error('Backup faylı tapılmadı','Xəta');
            return redirect()->back();
        }

        $dbHost = config('database.connections.mysql.host');
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbPort = config('database.connections.mysql.port');

        $command = sprintf(
            'mysql --user=%s --password=%s --host=%s --port=%s %s < %s',
            escapeshellarg($dbUser),
            escapeshellarg($dbPass),
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbName),
            escapeshellarg($filePath)
        );

        $output = null;
        $returnVar = null;
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            toastr()->error('Verilənlər bazasını bərpa etmək alınmadı','Xəta');
        } else {
            toastr()->success('Verilənlər bazasının bərpası uğurlu oldu','Əla');
        }

        return redirect()->back();
    }

    private function getDirectoryContents($path)
    {
        $items = [];
        $basePublicPath = public_path();  // Base path for public directory

        foreach (File::directories($path) as $directory) {
            $relativePath = str_replace($basePublicPath . DIRECTORY_SEPARATOR, '', $directory);
            $relativePath = str_replace('\\', '/', $relativePath); // Convert backslashes to forward slashes
            $items[] = [
                'type' => 'directory',
                'path' => asset($relativePath),
                'name' => basename($directory),
                'contents' => $this->getDirectoryContents($directory)
            ];
        }

        foreach (File::files($path) as $file) {
            $relativePath = str_replace($basePublicPath . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $relativePath = str_replace('\\', '/', $relativePath); // Convert backslashes to forward slashes
            $items[] = [
                'type' => 'file',
                'path' => asset($relativePath),
                'name' => $file->getFilename()
            ];
        }

        return $items;
    }
}
