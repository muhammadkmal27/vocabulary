<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Video pendek rakaman studio/TV, vlog/tour, podcast, iklan & naratif AI
     * disembunyikan dengan mematikan Status Aktif (is_active = false) tanpa
     * memadam rekod. Seeder berkaitan juga telah dikemas kini supaya tidak
     * mengaktifkan semula video ini semasa deploy.
     */
    private array $videoIds = [
        'zEptl74X_D4', 'UPgeOf7Ztjw', 'AeWnfxzHbEk', 'Jb3TurcsmsA', 'EpWECX_ZGAY',
        '5r44MKbHyAU', '3_TAFkmlenM', 'OJPCMpjEZ_E', 'h0gEdRfGom4', 'dzbF1D84YSk',
        'u0ea-KdSEGc', 'RhR8HtUbotw', 'BQxogrYUxkU', '5dEsX3DmXlQ', '_8kbpEkI8mI',
        'rNidIGmVryg', '5OwWxywYKwA', 'PqYlXERUT_o', '3FMy7WU-Pks', 'fCWbfGNFAUE',
        'Yk5u4FGWJpY', '0l2hHqxS-0M', 'p98hJp5hMik', '6b6o4QAvvwQ', 'Zi5gxoLPzoI',
        'GEujzPuIPuQ', 'c7fiabuDXsU', 'MZDTuwMq4C8', '0RaVy5k9DFk', 'J9Ob7-nYrMg',
        'xbZ_OYloyrc', 'iPVsf30l1_E', 'L8sOk9rDckA', 'chfdisOVDP8', 'FHuxDWhaG1c',
    ];

    public function up(): void
    {
        DB::table('youtube_videos')
            ->whereIn('youtube_video_id', $this->videoIds)
            ->update(['is_active' => false, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // No-op: kekalkan video disembunyikan
    }
};
