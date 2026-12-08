<?php

namespace App\Console\Commands;

use App\Models\Anime;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

#[Signature('anizing:scan {--path= : Media directory; defaults to storage/app/private/media}')]
#[Description('Import browser-compatible media using Anime/Season 01/S01E01 - Title.mp4 folders')]
class ScanMediaLibrary extends Command
{
    public function handle(): int
    {
        $root = realpath($this->option('path') ?: storage_path('app/private/media'));

        if (! $root || ! is_dir($root)) {
            $this->error('Media directory does not exist.');

            return self::FAILURE;
        }

        $colors = ['violet', 'cyan', 'rose', 'amber', 'indigo', 'emerald'];
        $imported = 0;
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));

        foreach ($files as $file) {
            if (! $file->isFile() || ! in_array(strtolower($file->getExtension()), ['mp4', 'm4v', 'webm'], true)) {
                continue;
            }

            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            $parts = explode('/', $relative);
            if (count($parts) < 3 || ! preg_match('/(?:season|s)\s*(\d+)/i', $parts[1], $seasonMatch)) {
                $this->warn("Skipped {$relative}: expected Anime/Season 01/filename structure.");

                continue;
            }

            $filename = pathinfo($parts[count($parts) - 1], PATHINFO_FILENAME);
            if (! preg_match('/(?:s\d+)?e(?:pisode)?\s*(\d+)(?:\s*[-_.]\s*(.+))?/i', $filename, $episodeMatch)) {
                $this->warn("Skipped {$relative}: filename needs E01 or S01E01.");

                continue;
            }

            $animeTitle = trim($parts[0]);
            $seasonNumber = (int) $seasonMatch[1];
            $episodeNumber = (int) $episodeMatch[1];
            $episodeTitle = isset($episodeMatch[2]) ? trim(str_replace(['_', '.'], ' ', $episodeMatch[2])) : "Episode {$episodeNumber}";
            $anime = Anime::firstOrCreate(['slug' => Str::slug($animeTitle)], [
                'title' => $animeTitle,
                'status' => 'ongoing',
                'poster_path' => 'gradient:'.$colors[abs(crc32($animeTitle)) % count($colors)],
            ]);
            $season = $anime->seasons()->firstOrCreate(['number' => $seasonNumber], ['title' => "Season {$seasonNumber}"]);
            $season->episodes()->updateOrCreate(['number' => $episodeNumber], [
                'title' => $episodeTitle,
                'video_path' => 'media/'.$relative,
                'published_at' => now(),
            ]);
            $imported++;
        }

        $this->info("Imported or updated {$imported} episode(s).");

        return self::SUCCESS;
    }
}
