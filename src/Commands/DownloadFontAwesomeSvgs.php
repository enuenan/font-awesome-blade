<?php

namespace Enuenan\FontAwesomeBlade\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class DownloadFontAwesomeSvgs extends Command
{
    protected $signature = 'fa:download-svgs
        {--ref= : Git ref (branch/tag/commit). Default from config svg.download.ref}
        {--styles= : Comma-separated styles (brands,solid,regular). Default from config svg.download.styles}
        {--disk= : Storage disk. Default from config svg.disk}
        {--path= : Base path inside disk. Default from config svg.path}
        {--force : Overwrite existing SVGs}';

    protected $description = 'Download Font Awesome SVGs (brands/solid/regular) from FortAwesome/Font-Awesome and store locally for SVG mode.';

    public function handle(): int
    {
        $ref = $this->option('ref') ?: (string) config('font-awesome-blade-user.svg.download.ref', '7.x');

        $stylesOpt = $this->option('styles');
        $styles = $stylesOpt
            ? array_values(array_filter(array_map('trim', explode(',', $stylesOpt))))
            : (array) config('font-awesome-blade-user.svg.download.styles', ['brands', 'solid', 'regular']);

        $styles = array_map(fn ($s) => strtolower($s), $styles);
        $allowed = ['brands', 'solid', 'regular'];
        foreach ($styles as $s) {
            if (! in_array($s, $allowed, true)) {
                $this->error("Invalid style: {$s}. Allowed: brands, solid, regular");

                return self::FAILURE;
            }
        }

        $disk = $this->option('disk') ?: (string) config('font-awesome-blade-user.svg.disk', 'local');
        $basePath = $this->option('path') ?: (string) config('font-awesome-blade-user.svg.path', 'vendor/font-awesome-blade/svgs');
        $basePath = trim($basePath, '/');

        // Where we will extract locally first (real filesystem path)
        $tmpDir = storage_path('app/fa-blade-tmp/'.uniqid('fa_', true));
        if (! is_dir($tmpDir) && ! mkdir($tmpDir, 0775, true) && ! is_dir($tmpDir)) {
            $this->error("Failed to create temp dir: {$tmpDir}");

            return self::FAILURE;
        }

        $zipPath = $tmpDir.'/font-awesome.zip';

        // codeload zip for branch/tag/commit
        $zipUrl = "https://codeload.github.com/FortAwesome/Font-Awesome/zip/refs/heads/{$ref}";
        // If user passes a tag instead, heads won't work. We'll try heads first, then tags fallback.
        $this->info("Downloading Font Awesome ({$ref}) zip…");

        $ok = $this->downloadZip($zipUrl, $zipPath);
        if (! $ok) {
            $zipUrlTag = "https://codeload.github.com/FortAwesome/Font-Awesome/zip/refs/tags/{$ref}";
            $this->warn('Heads download failed; trying tags URL…');
            $ok = $this->downloadZip($zipUrlTag, $zipPath);
        }

        if (! $ok) {
            $this->error("Failed to download zip from GitHub for ref: {$ref}");
            $this->cleanup($tmpDir);

            return self::FAILURE;
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            $this->error("Failed to open zip: {$zipPath}");
            $this->cleanup($tmpDir);

            return self::FAILURE;
        }

        $extractDir = $tmpDir.'/extract';
        if (! is_dir($extractDir) && ! mkdir($extractDir, 0775, true) && ! is_dir($extractDir)) {
            $this->error("Failed to create extract dir: {$extractDir}");
            $zip->close();
            $this->cleanup($tmpDir);

            return self::FAILURE;
        }

        $this->info('Extracting zip…');
        $zip->extractTo($extractDir);
        $zip->close();

        // Find the extracted root directory (usually Font-Awesome-7.x)
        $root = $this->findFirstDir($extractDir);
        if (! $root) {
            $this->error('Could not locate extracted root folder.');
            $this->cleanup($tmpDir);

            return self::FAILURE;
        }

        $sourceSvgs = $root.'/svgs';
        if (! is_dir($sourceSvgs)) {
            $this->error("Expected directory not found: {$sourceSvgs}");
            $this->cleanup($tmpDir);

            return self::FAILURE;
        }

        $fs = Storage::disk($disk);

        foreach ($styles as $style) {
            $from = $sourceSvgs.'/'.$style;
            if (! is_dir($from)) {
                $this->warn("Missing folder in repo: {$from} (skipping)");

                continue;
            }

            $to = $basePath.'/'.$style;

            if (! $this->option('force') && $fs->exists($to)) {
                $this->warn("Target exists: {$disk}:{$to} (use --force to overwrite). Skipping {$style}.");

                continue;
            }

            if ($this->option('force') && $fs->exists($to)) {
                $this->info("Removing existing: {$disk}:{$to}");
                $fs->deleteDirectory($to);
            }

            $this->info("Copying {$style} SVGs to {$disk}:{$to}");
            $count = $this->copyDirectoryToDisk($from, $fs, $to);
            $this->info("✓ {$style}: copied {$count} SVGs");
        }

        $this->cleanup($tmpDir);

        $this->newLine();
        $this->info("Done. SVGs stored at: {$disk}:{$basePath}");
        $this->info("Use SVG mode via config: 'mode' => 'svg' or <x-fa mode=\"svg\" … />");

        return self::SUCCESS;
    }

    private function downloadZip(string $url, string $zipPath): bool
    {
        try {
            $res = Http::timeout(120)->retry(2, 500)->get($url);
            if (! $res->ok()) {
                return false;
            }
            file_put_contents($zipPath, $res->body());

            return filesize($zipPath) > 0;
        } catch (\Throwable) {
            return false;
        }
    }

    private function findFirstDir(string $path): ?string
    {
        $items = scandir($path);
        if (! $items) {
            return null;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $full = $path.DIRECTORY_SEPARATOR.$item;
            if (is_dir($full)) {
                return $full;
            }
        }

        return null;
    }

    private function copyDirectoryToDisk(string $sourceDir, $disk, string $destDir): int
    {
        $count = 0;

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($sourceDir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            /** @var \SplFileInfo $file */
            if (! $file->isFile()) {
                continue;
            }

            $rel = str_replace($sourceDir.DIRECTORY_SEPARATOR, '', $file->getPathname());
            $rel = str_replace(DIRECTORY_SEPARATOR, '/', $rel);

            // only SVG files
            if (! str_ends_with(strtolower($rel), '.svg')) {
                continue;
            }

            $dest = trim($destDir.'/'.$rel, '/');
            $disk->put($dest, file_get_contents($file->getPathname()));
            $count++;
        }

        return $count;
    }

    private function cleanup(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($it as $file) {
            $file->isDir() ? @rmdir($file->getPathname()) : @unlink($file->getPathname());
        }

        @rmdir($dir);
    }
}
