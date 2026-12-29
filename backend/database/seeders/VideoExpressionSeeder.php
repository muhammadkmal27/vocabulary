<?php

namespace Database\Seeders;

use App\Models\VideoExpression;
use App\Models\YoutubeVideo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class VideoExpressionSeeder extends Seeder
{
    /**
     * Isi jadual video_expressions untuk semua video aktif (/video & /special)
     * daripada fail data database/data/video_expressions.php.
     *
     * Selamat dijalankan berulang kali (idempotent): rekod lama bagi setiap video
     * akan dipadam dan diganti semula.
     */
    public function run(): void
    {
        if (!Schema::hasTable('video_expressions')) {
            return;
        }

        $data = require database_path('data/video_expressions.php');
        if (!is_array($data) || empty($data)) {
            return;
        }

        $videos = YoutubeVideo::whereIn('youtube_video_id', array_keys($data))
            ->get()
            ->keyBy('youtube_video_id');

        $now = now();

        foreach ($data as $youtubeId => $expressions) {
            $video = $videos->get($youtubeId);
            if (!$video || empty($expressions)) {
                continue;
            }

            VideoExpression::where('video_id', $video->id)->delete();

            $rows = [];
            foreach (array_values($expressions) as $index => $item) {
                $rows[] = [
                    'id' => (string) Str::uuid(),
                    'video_id' => $video->id,
                    'category' => $item['category'],
                    'term' => $item['term'],
                    'meaning' => $item['meaning'],
                    'example' => $item['example'] ?? null,
                    'example_highlight' => $item['example_highlight'] ?? null,
                    'example_translation' => $item['example_translation'] ?? null,
                    'example_translation_highlight' => $item['example_translation_highlight'] ?? null,
                    'order' => $index + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($rows, 200) as $chunk) {
                VideoExpression::insert($chunk);
            }
        }
    }
}
