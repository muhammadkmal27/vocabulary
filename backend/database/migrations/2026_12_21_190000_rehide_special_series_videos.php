<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Penegasan semula: video siri episod (Siri 1, Siri 2, Siri 3) disembunyikan
     * dengan mematikan Status Aktif (is_active = false) tanpa memadam rekod.
     * Seeder episod (SpecialVideo6..50Seeder) juga telah dikemas kini supaya
     * tidak mengaktifkan semula video ini semasa deploy.
     */
    private array $videoIds = [
        'PH61HNWHCyU', 'VgHWqe0ltxs', 'kzIu3hrdqRM', 'Vdug1pNex54', 'xUqhH8gHdJw',
        '6M-NQKRdNuM', 'l1Zwj51KF9g', 'ntv3dJv8wqQ', 'qMmn1Lqh95M', 'butrsoKNPz4',
        'EiuTxK2MbAo', 'KrzPe8NrRd4', 'qWubL2TGPlc', 'cRmeK1tKuiY', 'fH49JET37eY',
        '6MEIPR3f4u0', 'OTwmuzD-n2w', 'dsQkLDtVy4Q', 'Je-6cTCJtwM', 'SNmETUE2GFA',
        'nFfMy76PfIc', 'EuyDY1bKkpk', 'FwbSkCofNA4', 'Ay8sLvO2jGQ', 'mu0BjJXXExY',
        'TsjC5a7AwYU', '1JCCeBE81WQ', 'LZPqtScwpJQ', 'ziRT5GhtgvY', 'Ie8ebDeH7ck',
        '7pwXrrBg3Hw', 'TG9SrLECiBE', 'MjBmrgGibp8', 'xs_8xmFqRJ4', '-geIvYlfJFE',
        'GdxpXf9LUQY', '2hS9znm69Us', 'MuGN25xKrYA', '3XVWvBus08M', 'vtu7mc_hv4o',
        '7Nz-pDRDjVU', 'Mto6kv1Vv9k', 'EKYp-MiXXUs', '5AQjsPpNDsw', 'PG_4AyIrLzQ',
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
