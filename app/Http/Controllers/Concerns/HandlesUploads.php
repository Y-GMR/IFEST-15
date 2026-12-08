<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesUploads
{
    /**
     * Validate an uploaded file, replace any prior file on disk, and store with a CSPRNG filename.
     */
    protected function storeValidatedFile(
        Request $request,
        string $directory,
        string $disk = 'local',
        int $maxKb = 2048,
        string $mimes = 'pdf',
        ?string $oldPath = null,
        string $field = 'file'
    ): string {
        $kindRule = str_contains($mimes, 'jpg') || str_contains($mimes, 'png') ? 'image' : 'file';
        $request->validate([
            $field => "required|{$kindRule}|mimes:{$mimes}|max:{$maxKb}",
        ]);

        if ($oldPath) {
            $this->deleteStoredFiles([$oldPath], $disk);
        }

        $file = $request->file($field);
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $fileName = time() . '_' . Str::random(16) . '.' . $ext;

        return $file->storeAs($directory, $fileName, $disk);
    }

    /**
     * Remove stored files across both private (local) and legacy public disks.
     *
     * @param  array<int, string|null>  $paths
     */
    protected function deleteStoredFiles(array $paths, string $primaryDisk = 'local'): void
    {
        $disks = array_values(array_unique([$primaryDisk, 'public', 'local']));
        foreach ($paths as $path) {
            if (!$path) {
                continue;
            }
            foreach ($disks as $disk) {
                if (Storage::disk($disk)->exists($path)) {
                    Storage::disk($disk)->delete($path);
                }
            }
        }
    }
}
