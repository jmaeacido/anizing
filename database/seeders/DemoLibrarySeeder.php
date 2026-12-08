<?php

namespace Database\Seeders;

use App\Models\Anime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoLibrarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $library = [
            ['title' => 'Skybound Atelier', 'alternate_title' => 'Sora no Atelier', 'genres' => ['Adventure', 'Fantasy'], 'year' => 2026, 'featured' => true, 'color' => 'violet', 'synopsis' => 'A young mapmaker joins a floating workshop and discovers that every unfinished map opens a door to another sky.'],
            ['title' => 'Neon After School', 'alternate_title' => 'Houkago Neon', 'genres' => ['Drama', 'Music'], 'year' => 2025, 'color' => 'cyan', 'synopsis' => 'Five students rebuild an abandoned broadcasting room and turn midnight radio into a home for their city.'],
            ['title' => 'The Last Familiar', 'alternate_title' => 'Saigo no Tsukaima', 'genres' => ['Fantasy', 'Mystery'], 'year' => 2026, 'color' => 'rose', 'synopsis' => 'An apprentice mage inherits a sarcastic spirit fox and a mystery that reaches beyond the kingdom walls.'],
            ['title' => 'Orbit Eleven', 'genres' => ['Sci-Fi', 'Sports'], 'year' => 2024, 'color' => 'amber', 'synopsis' => 'A zero-gravity football team gets one final season to save its aging orbital station.'],
            ['title' => 'Paper Moon Detective Club', 'genres' => ['Mystery', 'Comedy'], 'year' => 2025, 'color' => 'indigo', 'synopsis' => 'Three amateur sleuths solve the small mysteries everyone else walks past.'],
            ['title' => 'Garden of Small Gods', 'genres' => ['Slice of Life', 'Supernatural'], 'year' => 2026, 'color' => 'emerald', 'synopsis' => 'A quiet gardener learns that every neglected corner of the city shelters a tiny, temperamental god.'],
        ];

        foreach ($library as $item) {
            $anime = Anime::updateOrCreate(['slug' => Str::slug($item['title'])], [
                'title' => $item['title'],
                'alternate_title' => $item['alternate_title'] ?? null,
                'genres' => $item['genres'],
                'release_year' => $item['year'],
                'is_featured' => $item['featured'] ?? false,
                'status' => 'ongoing',
                'synopsis' => $item['synopsis'],
                'poster_path' => 'gradient:'.$item['color'],
            ]);
            $season = $anime->seasons()->updateOrCreate(['number' => 1], ['title' => 'Season 1']);
            foreach (range(1, 6) as $number) {
                $season->episodes()->updateOrCreate(['number' => $number], [
                    'title' => 'Chapter '.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                    'synopsis' => 'Episode '.$number.' of '.$item['title'].'. Add an authorized MP4, M4V, or WebM file to enable playback.',
                    'duration_seconds' => 1440,
                    'published_at' => now()->subDays(7 - $number),
                ]);
            }
        }
    }
}
