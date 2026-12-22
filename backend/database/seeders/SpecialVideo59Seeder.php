<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo59Seeder extends Seeder
{
    public function run(): void
    {
        $english = Language::where('code', 'en')->first();
        if (!$english) {
            $english = Language::create([
                'code'      => 'en',
                'name'      => 'English',
                'flag'      => '🇬🇧',
                'is_active' => true,
            ]);
        }

        // Special Bilingual Religious Video #59: Healing Starts with Effort | Mufti Menk
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'EpWECX_ZGAY'],
            [
                'language_id'   => $english->id,
                'title'         => 'Healing Starts with Effort | Mufti Menk',
                'thumbnail_url' => 'https://img.youtube.com/vi/EpWECX_ZGAY/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 59,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 9.999, 'target_text' => 'When you fall ill, you need to make sure you seek help and seek medication. It\'s part of your duty unto Allah subhanahu', 'source_text' => 'Apabila kamu jatuh sakit, kamu perlu memastikan kamu mencari pertolongan dan mencari ubat. Ia sebahagian daripada tanggungjawabmu kepada Allah Subhanahu', 'order' => 1],
            ['start_time' => 10.0, 'end_time' => 14.999, 'target_text' => 'wa ta\'ala as a believer. Many people cannot afford medication to that level.', 'source_text' => 'wa Ta\'ala sebagai seorang mukmin. Ramai orang tidak mampu mendapatkan ubat pada tahap itu.', 'order' => 2],
            ['start_time' => 15.0, 'end_time' => 22.999, 'target_text' => 'We have to keep trying and do whatever we can to the best of our ability and Allah will open our doors. Don\'t lose hope because of a sickness that you\'ve', 'source_text' => 'Kita perlu terus berusaha dan melakukan apa sahaja yang mampu sedaya upaya kita dan Allah akan membuka pintu-pintu untuk kita. Jangan berputus asa kerana penyakit yang kamu', 'order' => 3],
            ['start_time' => 23.0, 'end_time' => 29.999, 'target_text' => 'been affected with. You need to try your best. So if you do end up going for a procedure, look after yourself. Make', 'source_text' => 'hidapi. Kamu perlu mencuba sedaya upaya. Jadi jika kamu akhirnya menjalani prosedur perubatan, jagalah diri kamu. Pastikan', 'order' => 4],
            ['start_time' => 30.0, 'end_time' => 38.999, 'target_text' => 'sure the afterare is proper as per the instructions of the doctor and even better than that if the doctor tells you you need a week\'s rest. You can try and', 'source_text' => 'penjagaan selepasnya betul seperti yang diarahkan oleh doktor, dan lebih baik daripada itu, jika doktor memberitahu kamu perlukan rehat seminggu, kamu boleh cuba', 'order' => 5],
            ['start_time' => 39.0, 'end_time' => 45.999, 'target_text' => 'rest for even longer than that if you can and go easy. Take it easy. Similarly, ask Allah for good health.', 'source_text' => 'berehat lebih lama daripada itu jika mampu dan berlembutlah. Ambil mudah. Begitu juga, mohonlah kepada Allah akan kesihatan yang baik.', 'order' => 6],
            ['start_time' => 46.0, 'end_time' => 58.0, 'target_text' => 'I\'ve learned one thing. When you appreciate the healthy days, Allah prolongs them and Allah gives you good health. How many of us have actually', 'source_text' => 'Saya telah belajar satu perkara. Apabila kamu menghargai hari-hari sihat, Allah memanjangkannya dan Allah memberi kamu kesihatan yang baik. Berapa ramai antara kita yang benar-benar...', 'order' => 7],
            ['start_time' => 74.0, 'end_time' => 82.999, 'target_text' => 'If you are going to be thankful, Allah says we will grant you more and increase in the goodness. So be thankful to Allah subhanahu wa ta\'ala. Use your health', 'source_text' => 'Jika kamu bersyukur, Allah berfirman Kami akan memberi kamu lebih banyak dan menambah kebaikan. Jadi bersyukurlah kepada Allah Subhanahu wa Ta\'ala. Gunakan kesihatan kamu', 'order' => 8],
            ['start_time' => 83.0, 'end_time' => 90.999, 'target_text' => 'when you have it in a good way. However, like I said, once we\'re dealing with recovery, don\'t lose hope in the mercy', 'source_text' => 'ketika kamu memilikinya dengan cara yang baik. Namun, seperti saya katakan, apabila kita berhadapan dengan pemulihan, jangan berputus asa terhadap rahmat', 'order' => 9],
            ['start_time' => 91.0, 'end_time' => 98.999, 'target_text' => 'of Allah. We\'ve known of people who\'ve been told that they have a terminal illness. But by the will and mercy of', 'source_text' => 'Allah. Kita pernah mengetahui orang-orang yang diberitahu mereka mempunyai penyakit terminal. Tetapi dengan kehendak dan rahmat', 'order' => 10],
            ['start_time' => 99.0, 'end_time' => 105.999, 'target_text' => 'Allah subhanahu wa ta\'ala, they\'ve been cured. So don\'t lose hope in the mercy of Allah no matter what. Even if we end', 'source_text' => 'Allah Subhanahu wa Ta\'ala, mereka disembuhkan. Jadi jangan berputus asa terhadap rahmat Allah walau apa pun. Walaupun kita akhirnya', 'order' => 11],
            ['start_time' => 106.0, 'end_time' => 113.999, 'target_text' => 'up dying, even if we end up dying as a result of a sickness that we\'ve had that was terminal or non- terminal, if we end', 'source_text' => 'meninggal dunia, walaupun kita akhirnya meninggal dunia akibat penyakit yang kita hidapi sama ada terminal atau tidak, jika kita akhirnya', 'order' => 12],
            ['start_time' => 114.0, 'end_time' => 121.999, 'target_text' => 'up returning to Allah subhanahu wa ta\'ala, having had the hope and praying to Allah for cure and we were not cured, Allah will reward us for the hope', 'source_text' => 'kembali kepada Allah Subhanahu wa Ta\'ala setelah mempunyai harapan dan berdoa kepada Allah untuk disembuhkan tetapi kita tidak disembuhkan, Allah akan membalas kita atas harapan itu', 'order' => 13],
            ['start_time' => 122.0, 'end_time' => 130.999, 'target_text' => 'because having hope in the mercy of Allah is an act of worship. And having hope at a time where where there is hopelessness all around us is a massive', 'source_text' => 'kerana berharap terhadap rahmat Allah adalah satu ibadah. Dan berharap pada waktu yang tiada harapan di sekeliling kita adalah satu', 'order' => 14],
            ['start_time' => 131.0, 'end_time' => 137.999, 'target_text' => 'act of worship that many people don\'t talk about. It\'s actually so great that it will help us deal with the difficulty', 'source_text' => 'ibadah yang besar yang tidak dibincangkan oleh ramai orang. Ia sebenarnya begitu agung sehingga ia akan membantu kita menangani kesukaran itu', 'order' => 15],
            ['start_time' => 138.0, 'end_time' => 145.999, 'target_text' => 'and prepare for the day of ease. The ease will come either by the cure or either by us returning to Allah. So if', 'source_text' => 'dan bersedia untuk hari kelapangan. Kelapangan akan datang sama ada melalui penyembuhan atau melalui kita kembali kepada Allah. Jadi jika', 'order' => 16],
            ['start_time' => 146.0, 'end_time' => 153.999, 'target_text' => 'we return to Allah, it was a good thing because Allah is going to reward us for the hope, for the dua, for the supplications, for the conviction we had', 'source_text' => 'kita kembali kepada Allah, ia adalah satu perkara yang baik kerana Allah akan membalas kita atas harapan, doa, permohonan, dan keyakinan yang kita miliki', 'order' => 17],
            ['start_time' => 154.0, 'end_time' => 160.999, 'target_text' => 'even on our deathbed that a miracle can happen. Allah is able to grant us a miracle. The fact that we had that', 'source_text' => 'walaupun di atas katil kematian kita bahawa mukjizat boleh berlaku. Allah mampu mengurniakan mukjizat kepada kita. Hakikat bahawa kita mempunyai', 'order' => 18],
            ['start_time' => 161.0, 'end_time' => 168.999, 'target_text' => 'conviction, conviction is an act of worship, the yen that you have, conviction and the hope that you have in', 'source_text' => 'keyakinan itu — keyakinan adalah satu ibadah — keyakinan yang kamu miliki, keyakinan dan harapan yang kamu miliki terhadap', 'order' => 19],
            ['start_time' => 169.0, 'end_time' => 175.999, 'target_text' => 'Allah, those are acts of worship. So the person who has the greatest conviction and the greatest hope, Allah gives them', 'source_text' => 'Allah, semuanya adalah ibadah. Jadi orang yang mempunyai keyakinan terbesar dan harapan terbesar, Allah memberinya', 'order' => 20],
            ['start_time' => 176.0, 'end_time' => 183.999, 'target_text' => 'contentment to begin with and then Allah rewards them in a unique way because they went through something that others', 'source_text' => 'ketenangan hati terlebih dahulu dan kemudian Allah membalasnya dengan cara yang unik kerana dia melalui sesuatu yang orang lain', 'order' => 21],
            ['start_time' => 184.0, 'end_time' => 190.999, 'target_text' => 'were not chosen to go through. We\'ve spoken about bearing patience, but we\'ve also spoken about having hope and being', 'source_text' => 'tidak dipilih untuk melaluinya. Kita telah bercakap tentang bersabar, tetapi kita juga telah bercakap tentang mempunyai harapan dan menjadi', 'order' => 22],
            ['start_time' => 191.0, 'end_time' => 195.999, 'target_text' => 'convinced and calling out to Allah, believing that I\'m going to be cured.', 'source_text' => 'yakin serta menyeru kepada Allah, bermohon dengan yakin bahawa saya akan disembuhkan.', 'order' => 23],
            ['start_time' => 196.0, 'end_time' => 201.999, 'target_text' => 'And Allah subhanahu wa ta\'ala will do what he wills. He may grant you the cure or he may give you something better than', 'source_text' => 'Dan Allah Subhanahu wa Ta\'ala akan melakukan apa yang Dia kehendaki. Dia mungkin mengurniakan penyembuhan atau Dia mungkin memberimu sesuatu yang lebih baik daripada', 'order' => 24],
            ['start_time' => 202.0, 'end_time' => 208.999, 'target_text' => 'the cure. For indeed, the eternal abode of and paradise is way better than the', 'source_text' => 'penyembuhan itu. Kerana sesungguhnya, tempat tinggal yang kekal dan syurga jauh lebih baik daripada', 'order' => 25],
            ['start_time' => 209.0, 'end_time' => 216.999, 'target_text' => 'cure you would have on earth. At some point, you are going to return to Allah anyway. So whenever that is and Allah', 'source_text' => 'penyembuhan yang kamu peroleh di dunia. Pada suatu ketika, kamu akan kembali kepada Allah juga. Jadi bila pun ia berlaku dan Allah', 'order' => 26],
            ['start_time' => 217.0, 'end_time' => 223.999, 'target_text' => 'has chosen it, if Allah has chosen for you to return to Allah in a condition that he\'s pleased with you and you get', 'source_text' => 'telah memilihnya, jika Allah telah memilih untuk kamu kembali kepada Allah dalam keadaan Dia berpuas hati denganmu dan kamu mendapat', 'order' => 27],
            ['start_time' => 224.0, 'end_time' => 230.999, 'target_text' => 'paradise, surely that\'s far better than having been cured for a few more years and then heading into the wrong', 'source_text' => 'syurga, sudah tentu itu jauh lebih baik daripada disembuhkan untuk beberapa tahun lagi dan kemudian menuju ke arah yang salah', 'order' => 28],
            ['start_time' => 231.0, 'end_time' => 235.0, 'target_text' => 'direction and not paradise. May Allah grant us paradise. And may he grant us the cure. Amen.', 'source_text' => 'dan bukan syurga. Semoga Allah mengurniakan kita syurga. Dan semoga Dia mengurniakan kita penyembuhan. Aamiin.', 'order' => 29],
        ];

        $now = now();
        $chunks = array_chunk($subtitles, 100);
        foreach ($chunks as $chunk) {
            $insertData = [];
            foreach ($chunk as $item) {
                $insertData[] = [
                    'id'          => (string) Str::uuid(),
                    'video_id'    => $video->id,
                    'start_time'  => $item['start_time'],
                    'end_time'    => $item['end_time'],
                    'target_text' => $item['target_text'],
                    'source_text' => $item['source_text'],
                    'order'       => $item['order'],
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
            }
            DB::table('video_subtitles')->insert($insertData);
        }
    }
}
