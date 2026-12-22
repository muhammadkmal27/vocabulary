<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo58Seeder extends Seeder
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

        // Special Bilingual Religious Video #58: What Can You Sacrifice For Allah | Mufti Menk
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'AeWnfxzHbEk'],
            [
                'language_id'   => $english->id,
                'title'         => 'What Can You Sacrifice For Allah | Mufti Menk',
                'thumbnail_url' => 'https://img.youtube.com/vi/AeWnfxzHbEk/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 58,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 4.999, 'target_text' => 'Salam was prepared to sacrifice for Allah.', 'source_text' => 'Salam bersedia berkorban untuk Allah.', 'order' => 1],
            ['start_time' => 5.0, 'end_time' => 13.999, 'target_text' => 'That which did not make sense to him with us, it makes sense. Allah tells you stay away from X, Y, and Zed. Nine times out', 'source_text' => 'Perkara yang tidak difahaminya bersama kami, ia tetap difahami. Allah memberitahu kamu menjauhi X, Y dan Z. Sembilan daripada', 'order' => 2],
            ['start_time' => 14.0, 'end_time' => 21.999, 'target_text' => 'of 10, you can have a reasoning. Maybe one out of 10 you might not understand why, but for the sake of Allah, we can do it.', 'source_text' => '10, kamu boleh ada alasannya. Mungkin satu daripada 10 kamu tidak faham mengapa, tetapi kerana Allah, kita boleh melakukannya.', 'order' => 3],
            ['start_time' => 22.0, 'end_time' => 28.999, 'target_text' => 'I remember in the heat and people said we\'re going to be walking in the heat and all of us collectively decided it is', 'source_text' => 'Saya ingat dalam cuaca panas dan orang ramai berkata kita akan berjalan dalam cuaca panas dan kita semua secara kolektif memutuskan ia adalah', 'order' => 4],
            ['start_time' => 29.0, 'end_time' => 35.999, 'target_text' => 'for Allah so we will walk it\'s okay it\'s a minor thing it\'s small we will sacrifice it what are you prepared to', 'source_text' => 'kerana Allah, jadi kita akan berjalan, tidak mengapa, ia perkara kecil, ia kecil, kita akan berkorban. Apakah yang kamu bersedia untuk', 'order' => 5],
            ['start_time' => 36.0, 'end_time' => 43.999, 'target_text' => 'sacrifice for the sake of Allah we are still in we are still fresh from the pelting of the JR what are you prepared', 'source_text' => 'korbankan kerana Allah? Kita masih dalam... kita masih segar daripada melontar Jamrah, apakah yang kamu bersedia', 'order' => 6],
            ['start_time' => 44.0, 'end_time' => 52.999, 'target_text' => 'to sacrifice for Allah are you prepared to sacrifice some of your time so that you can you can engage with the Quran,', 'source_text' => 'untuk korbankan demi Allah? Adakah kamu bersedia mengorbankan sebahagian masa kamu supaya kamu dapat melibatkan diri dengan Al-Quran,', 'order' => 7],
            ['start_time' => 53.0, 'end_time' => 59.999, 'target_text' => 'the remembrance of Allah, you can do something good and constructive, you can expand your knowledge. Are you prepared', 'source_text' => 'mengingati Allah, kamu dapat melakukan sesuatu yang baik dan membina, kamu dapat meluaskan pengetahuan kamu. Adakah kamu bersedia', 'order' => 8],
            ['start_time' => 60.0, 'end_time' => 66.999, 'target_text' => 'to sacrifice in that way? Or are you even prepared to sacrifice by quitting something you know you are supposed to', 'source_text' => 'berkorban begitu? Atau adakah kamu bersedia berkorban dengan meninggalkan sesuatu yang kamu tahu kamu sepatutnya', 'order' => 9],
            ['start_time' => 67.0, 'end_time' => 74.999, 'target_text' => 'quit? Or by doing something you know you are supposed to do. For example, your dress code. Many of us our dressing', 'source_text' => 'tinggalkan? Atau dengan melakukan sesuatu yang kamu tahu kamu sepatutnya lakukan. Contohnya, cara berpakaian kamu. Ramai antara kita pakaian kita', 'order' => 10],
            ['start_time' => 75.0, 'end_time' => 84.999, 'target_text' => 'might not be appropriate. And I don\'t want to single out the sisters alone, but even the brothers sometimes the way we dress is questionable.', 'source_text' => 'mungkin tidak sesuai. Dan saya tidak mahu menyasarkan saudari-saudari sahaja, tetapi kadangkala saudara lelaki pun cara kita berpakaian boleh dipersoalkan.', 'order' => 11],
            ['start_time' => 85.0, 'end_time' => 94.999, 'target_text' => 'If we wear slightly loose clothing with a slightly thicker material, perhaps that which is not revealing, inshallah, we\'ll be heading in the right direction.', 'source_text' => 'Jika kita memakai pakaian yang sedikit longgar dengan kain yang sedikit tebal, mungkin yang tidak mendedahkan, insya-Allah, kita akan menuju ke arah yang betul.', 'order' => 12],
            ['start_time' => 95.0, 'end_time' => 107.0, 'target_text' => 'But guess what? We don\'t think about it because for us, no one\'s told us. And we think, why should you why should you be', 'source_text' => 'Tetapi tahukah kamu? Kita tidak memikirkannya kerana bagi kita, tiada siapa yang memberitahu kita. Dan kita berfikir, mengapakah... mengapakah kamu... seorang', 'order' => 13],
            ['start_time' => 128.0, 'end_time' => 134.999, 'target_text' => 'A human being judges you by your piece of cloth. Whether you like it or you don\'t like it, you see someone dressed', 'source_text' => 'manusia menilai kamu berdasarkan secebis kain. Sama ada kamu suka atau tidak, anda melihat seseorang berpakaian', 'order' => 14],
            ['start_time' => 135.0, 'end_time' => 141.999, 'target_text' => 'showing absolutely everything, they call her a bad name behind her back. They', 'source_text' => 'menunjukkan segala-galanya, mereka memanggilnya dengan nama buruk di belakangnya. Mereka', 'order' => 15],
            ['start_time' => 142.0, 'end_time' => 154.0, 'target_text' => 'will immediately think low of her. It\'s it\'s it\'s a human thing. I\'m not saying it\'s right or wrong. I just want to prove a point. What\'s right and wrong is', 'source_text' => 'akan serta-merta menganggapnya rendah. Ia adalah perkara manusia. Saya tidak berkata ia betul atau salah. Saya cuma mahu membuktikan satu perkara. Apa yang betul dan salah ialah', 'order' => 16],
            ['start_time' => 160.0, 'end_time' => 165.999, 'target_text' => 'You are judging yourself. Look at yourself in the mirror and tell yourself if the prophet Muhammad peace be upon', 'source_text' => 'kamu menilai diri sendiri. Lihatlah diri kamu di cermin dan tanyalah pada diri sendiri, jika Nabi Muhammad SAW', 'order' => 17],
            ['start_time' => 166.0, 'end_time' => 171.999, 'target_text' => 'him had to see you or meet you, would he recognize you as a member of the ummah?', 'source_text' => 'perlu melihat kamu atau bertemu kamu, adakah baginda akan mengenali kamu sebagai seorang anggota ummah?', 'order' => 18],
            ['start_time' => 172.0, 'end_time' => 181.999, 'target_text' => 'If the answer is yes, good news. If the answer is no, you just have to upgrade inshallah and you\'re good to go. It\'s not too late. We can still change.', 'source_text' => 'Jika jawapannya ya, berita baik. Jika jawapannya tidak, kamu hanya perlu memperbaiki diri insya-Allah dan kamu sudah bersedia. Ia belum terlambat. Kita masih boleh berubah.', 'order' => 19],
            ['start_time' => 182.0, 'end_time' => 191.999, 'target_text' => 'But the men too, like I say, women always complain, why do you pick on us only? No, no, the men too. Sometimes the way we wear our trousers halfway down and so we need to change that.', 'source_text' => 'Tetapi lelaki juga, seperti yang saya katakan, wanita selalu merungut, mengapakah kamu hanya menyasarkan kami? Tidak, tidak, lelaki juga. Kadangkala cara kita memakai seluar kita separuh turun dan sebagainya, jadi kita perlu mengubahnya.', 'order' => 20],
            ['start_time' => 192.0, 'end_time' => 200.999, 'target_text' => 'This audio is brought to you by Muslim Central. [clears throat] at all.', 'source_text' => 'Audio ini dibawakan kepada anda oleh Muslim Central. [berdehem] sama sekali.', 'order' => 21],
            ['start_time' => 201.0, 'end_time' => 202.0, 'target_text' => 'It\'s me.', 'source_text' => 'Inilah saya.', 'order' => 22],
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
