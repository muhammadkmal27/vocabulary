<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo66Seeder extends Seeder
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

        // Special Bilingual Religious Video #66: Best Adhkar in Ramadan | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'zEptl74X_D4'],
            [
                'language_id'   => $english->id,
                'title'         => 'Best Adhkar in Ramadan | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/zEptl74X_D4/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 66,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 7.999, 'target_text' => 'then you doar Subhan Allah alhamdulillah allahar so many different no specific', 'source_text' => 'Kemudian kamu berdoa: Subhanallah, alhamdulillah, Allahu Akbar. Begitu banyak zikir yang berbeza, tiada bilangan tertentu,', 'order' => 1],
            ['start_time' => 8.0, 'end_time' => 15.999, 'target_text' => 'number but you can do as much as you can no specific VI but you can do as much as you can one that we\'ve been recommended', 'source_text' => 'tetapi kamu boleh melakukannya sebanyak yang mampu, tiada jumlah tertentu, tetapi kamu boleh melakukannya sebanyak yang mampu. Satu zikir yang kita disyorkan', 'order' => 2],
            ['start_time' => 16.0, 'end_time' => 22.999, 'target_text' => 'to repeat oh Allah you are forgiving you', 'source_text' => 'untuk mengulanginya: Ya Allah, Engkau Maha Pengampun, Engkau', 'order' => 3],
            ['start_time' => 23.0, 'end_time' => 30.999, 'target_text' => 'love to forgive so forgive me think about what you\'ve just said you love to forgive so forgive me you are most', 'source_text' => 'mencintai keampunan, maka ampunilah aku. Fikirkan apa yang baru kamu katakan: Engkau mencintai keampunan, maka ampunilah aku. Engkau Maha', 'order' => 4],
            ['start_time' => 31.0, 'end_time' => 39.999, 'target_text' => 'forgiving wow these are the qualities Allah wants to be the main qualities of the night of decree and because when', 'source_text' => 'Pengampun. Wah, inilah sifat-sifat yang Allah mahu menjadi sifat utama pada malam Lailatul Qadr. Dan kerana apabila', 'order' => 5],
            ['start_time' => 40.0, 'end_time' => 46.999, 'target_text' => 'asked the prophet what should I say he recommended this Dua he told us say this so it\'s amazing now my brothers and', 'source_text' => 'ditanya kepada Nabi apa yang patut saya ucapkan, baginda mengesyorkan doa ini, baginda memberitahu kita ucapkanlah ini. Jadi ia sungguh menakjubkan. Sekarang saudara-saudaraku,', 'order' => 6],
            ['start_time' => 47.0, 'end_time' => 55.999, 'target_text' => 'sisters you do other you seek forgiveness of Allah that\'s known as oh Allah forgive me you can read what is', 'source_text' => 'kamu juga berdoa yang lain, kamu memohon keampunan Allah, iaitu doa yang dikenali sebagai "Ya Allah, ampunilah aku". Kamu boleh membaca apa yang', 'order' => 7],
            ['start_time' => 56.0, 'end_time' => 61.999, 'target_text' => 'known oh Allah you are my Lord there is none wor of worship besides you you', 'source_text' => 'dikenali sebagai: Ya Allah, Engkau adalah Tuhanku, tiada tuhan yang berhak disembah selain Engkau.', 'order' => 8],
            ['start_time' => 62.0, 'end_time' => 69.999, 'target_text' => 'created me and I\'m your worship I\'m your slave and I am upon my Covenant and my', 'source_text' => 'Engkau menciptakanku dan aku adalah hamba-Mu, aku seorang hamba-Mu dan aku berpegang pada perjanjian dan', 'order' => 9],
            ['start_time' => 70.0, 'end_time' => 76.999, 'target_text' => 'promise as best as I can you know I promised I there\'s none worthy of worship but you and Muhammad peace be upon Him is your messenger so I\'m going', 'source_text' => 'janjiku sedaya mampu. Kamu tahu, aku berjanji bahawa tiada yang berhak disembah melainkan Engkau dan Muhammad SAW adalah utusan-Mu, jadi aku akan', 'order' => 10],
            ['start_time' => 77.0, 'end_time' => 88.999, 'target_text' => 'to try to adopt that as best as I can I seek protection I seek refuge in', 'source_text' => 'cuba mengamalkannya sedaya mampu. Aku memohon perlindungan, aku berlindung', 'order' => 11],
            ['start_time' => 89.0, 'end_time' => 96.999, 'target_text' => 'you from all all the evil that I have done I admit and I acknowledge all your', 'source_text' => 'kepada-Mu daripada segala kejahatan yang telah aku lakukan. Aku mengaku dan aku mengiktiraf segala', 'order' => 12],
            ['start_time' => 97.0, 'end_time' => 104.999, 'target_text' => 'favors upon me and I acknowledge my sins as well so forgive', 'source_text' => 'nikmat-Mu ke atasku dan aku juga mengakui dosa-dosaku, maka ampunilah', 'order' => 13],
            ['start_time' => 105.0, 'end_time' => 112.999, 'target_text' => 'me because indeed there is none who will forgive sins except you may Allah subhanahu wa ta\'ala grant us true', 'source_text' => 'aku kerana sesungguhnya tiada siapa yang akan mengampuni dosa melainkan Engkau. Semoga Allah Subhanahu wa Ta\'ala mengurniakan kita keampunan yang sebenar.', 'order' => 14],
            ['start_time' => 113.0, 'end_time' => 119.999, 'target_text' => 'forgiveness these are some of thear that we should be reading during the nights', 'source_text' => 'Inilah sebahagian zikir yang patut kita baca pada malam-malam', 'order' => 15],
            ['start_time' => 120.0, 'end_time' => 124.0, 'target_text' => 'or when we are in the last 10 nights of Ramadan', 'source_text' => 'atau ketika kita berada dalam 10 malam terakhir Ramadan.', 'order' => 16],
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
