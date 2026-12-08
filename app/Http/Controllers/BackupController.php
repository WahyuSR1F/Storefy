<?php

namespace App\Http\Controllers;

use App\Services\BackupService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function __construct(
        protected BackupService $backupService,
    ) {}

    /**
     * Display backup page with list of backups.
     */
    public function index(): Response
    {
        $backups = $this->backupService->getBackups();

        return Inertia::render('Backup/Index', [
            'backups' => $backups,
        ]);
    }

    /**
     * Create a new backup.
     */
    public function store(Request $request)
    {
        $filename = $this->backupService->createBackup();

        if ($filename) {
            return back()->with('success', "Backup berhasil dibuat: {$filename}");
        }

        return back()->with('error', 'Backup gagal dibuat. Silakan coba lagi.');
    }

    /**
     * Download a backup file.
     */
    public function download(string $filename): BinaryFileResponse
    {
        $filepath = $this->backupService->getBackup($filename);

        if (! $filepath) {
            abort(404, 'File backup tidak ditemukan.');
        }

        return response()->download($filepath, $filename);
    }

    /**
     * Restore from a backup.
     */
    public function restore(Request $request, string $filename)
    {
        $request->validate([
            'confirmation' => ['required', 'accepted'],
        ], [
            'confirmation.accepted' => 'Anda harus mengonfirmasi restore.',
        ]);

        $success = $this->backupService->restoreBackup($filename);

        if ($success) {
            return back()->with('success', 'Backup berhasil direstore.');
        }

        return back()->with('error', 'Restore gagal. Silakan coba lagi.');
    }

    /**
     * Delete a backup file.
     */
    public function destroy(string $filename)
    {
        $success = $this->backupService->deleteBackup($filename);

        if ($success) {
            return back()->with('success', 'Backup berhasil dihapus.');
        }

        return back()->with('error', 'Gagal menghapus backup.');
    }
}
