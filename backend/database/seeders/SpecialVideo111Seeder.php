<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo111Seeder extends Seeder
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

        // Special Bilingual Religious Video #111: Embracing Taqwa in Ramadan | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'OJPCMpjEZ_E'],
            [
                'language_id'   => $english->id,
                'title'         => 'Embracing Taqwa in Ramadan | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/OJPCMpjEZ_E/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 111,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 1.0, 'end_time' => 9.999, 'target_text' => 'This month there are special gates that we', 'source_text' => 'Bulan ini terdapat pintu-pintu khas yang kita', 'order' => 1],
            ['start_time' => 10.0, 'end_time' => 17.999, 'target_text' => 'need to know about. They are the gates of paradise. There are so many gates Allah Almighty makes mention of but eight', 'source_text' => 'perlu ketahui. Ia adalah pintu-pintu syurga. Terdapat begitu banyak pintu yang disebut oleh Allah Yang Maha Besar tetapi lapan', 'order' => 2],
            ['start_time' => 18.0, 'end_time' => 29.999, 'target_text' => 'gates of paradise. One of them is a specialized gate known as Ar Rayyan. Ar Rayyan is a gate through which those who fasted dedicatedly.', 'source_text' => 'pintu syurga. Salah satunya ialah pintu khusus yang dikenali sebagai Ar Rayyan. Ar Rayyan ialah pintu yang melaluinya mereka yang berpuasa dengan bersungguh-sungguh.', 'order' => 3],
            ['start_time' => 30.0, 'end_time' => 39.999, 'target_text' => 'Shall enter through by the will of Allah, because Allah says whoever', 'source_text' => 'akan memasukinya dengan kehendak Allah, kerana Allah berfirman sesiapa yang', 'order' => 4],
            ['start_time' => 40.0, 'end_time' => 48.999, 'target_text' => 'fasts correctly in the month of Ramadan with full conviction in Allah, hoping for a reward from Allah, all their previous', 'source_text' => 'berpuasa dengan betul pada bulan Ramadan dengan penuh keimanan kepada Allah, mengharapkan pahala daripada Allah, semua dosa mereka yang terdahulu', 'order' => 5],
            ['start_time' => 49.0, 'end_time' => 56.999, 'target_text' => 'sins will be forgiven. They will be wiped out. So Allah Almighty has given us, and indeed he has favored us by giving us. A', 'source_text' => 'akan diampuni. Ia akan dihapuskan. Jadi Allah Yang Maha Besar telah memberikan kita, dan sesungguhnya Dia telah mengurniakan kita dengan memberikan kita satu', 'order' => 6],
            ['start_time' => 57.0, 'end_time' => 64.999, 'target_text' => 'special door through which those who took their fasting seriously will enter those who fasted. And remember something. The', 'source_text' => 'pintu khas yang melaluinya mereka yang mengambil berat tentang puasa mereka akan masuk, mereka yang berpuasa. Dan ingatlah sesuatu. Puasa itu', 'order' => 7],
            ['start_time' => 65.0, 'end_time' => 71.999, 'target_text' => 'fasting is not just in this wonderful, beautiful month. Yes, this is compulsory, but beyond that there are other fasts', 'source_text' => 'bukan hanya pada bulan yang indah ini. Ya, ini adalah wajib, tetapi di luar itu terdapat puasa-puasa lain', 'order' => 8],
            ['start_time' => 72.0, 'end_time' => 79.999, 'target_text' => 'like the Monday and the Thursday, like the 13th, 14th and 15th of every lunar month. Those are voluntary Sunnah fasts', 'source_text' => 'seperti Isnin dan Khamis, seperti 13, 14 dan 15 setiap bulan qamari. Itu adalah puasa sunat', 'order' => 9],
            ['start_time' => 80.0, 'end_time' => 90.999, 'target_text' => 'that will bring about great reward and great benefit. But at the same time, this month of Ramadan is something unique. We must develop something known as taqwa.', 'source_text' => 'yang akan membawa pahala yang besar dan faedah yang besar. Tetapi pada masa yang sama, bulan Ramadan ini adalah sesuatu yang unik. Kita mesti membangunkan sesuatu yang dikenali sebagai takwa.', 'order' => 10],
            ['start_time' => 91.0, 'end_time' => 102.999, 'target_text' => 'The reason why we have to continuously speak about the issue of taqwa is because Allah says in the Quran, oh you who', 'source_text' => 'Sebab mengapa kita perlu terus bercakap tentang isu takwa ialah kerana Allah berfirman dalam Al-Quran, wahai orang-orang yang', 'order' => 11],
            ['start_time' => 103.0, 'end_time' => 111.999, 'target_text' => 'believe.', 'source_text' => 'beriman.', 'order' => 12],
            ['start_time' => 112.0, 'end_time' => 118.999, 'target_text' => 'Fasting has been written for you, meaning prescribed upon you. It\'s written for you. It\'s compulsory upon you, just like', 'source_text' => 'Puasa telah diwajibkan ke atas kamu, bermakna difardhukan ke atas kamu. Ia ditulis untuk kamu. Ia wajib ke atas kamu, seperti', 'order' => 13],
            ['start_time' => 119.0, 'end_time' => 127.999, 'target_text' => 'it was for those before you, even though those before us had fasting but of a slightly different nature. With ours,', 'source_text' => 'ia diwajibkan ke atas mereka sebelum kamu, walaupun mereka sebelum kita mempunyai puasa tetapi dengan sifat yang sedikit berbeza. Dengan puasa kita,', 'order' => 14],
            ['start_time' => 128.0, 'end_time' => 135.999, 'target_text' => 'the rules and regulations from dawn to dusk, this is what you do, this is what you don\'t do, 30 days and this is what the period will be, and so on, the daily', 'source_text' => 'peraturan-peraturannya dari fajar hingga senja, inilah yang kamu lakukan, inilah yang tidak kamu lakukan, 30 hari dan inilah tempohnya, dan sebagainya, tempoh', 'order' => 15],
            ['start_time' => 136.0, 'end_time' => 146.999, 'target_text' => 'period and the whole month. All that is a little bit different, but. With the previous nations, Allah says we prescribed it upon those before you in order that you achieve taqwa.', 'source_text' => 'harian dan sebulan penuh. Semua itu sedikit berbeza, tetapi dengan umat-umat terdahulu, Allah berfirman Kami telah mewajibkannya ke atas mereka sebelum kamu supaya kamu mencapai takwa.', 'order' => 16],
            ['start_time' => 147.0, 'end_time' => 154.999, 'target_text' => 'Like I\'ve said in yesterday\'s episode, taqwa is to create a barrier between you and something here, to create a barrier', 'source_text' => 'Seperti yang saya katakan dalam episod semalam, takwa ialah mencipta penghalang antara anda dan sesuatu di sini, mencipta penghalang', 'order' => 17],
            ['start_time' => 155.0, 'end_time' => 163.999, 'target_text' => 'between you and that which is displeasing to you, that which is unfortunate, that which is the wrath of Allah, the', 'source_text' => 'antara anda dan perkara yang tidak menyenangkan anda, yang malang, yang merupakan kemurkaan Allah,', 'order' => 18],
            ['start_time' => 164.0, 'end_time' => 171.999, 'target_text' => 'punishment of Allah, the anger of Allah, like we say. We love Allah so much that we do not want to anger him. We', 'source_text' => 'hukuman Allah, kemarahan Allah, seperti yang kita katakan. Kita menyayangi Allah begitu dalam sehingga kita tidak mahu memurkakan-Nya. Kita', 'order' => 19],
            ['start_time' => 172.0, 'end_time' => 178.999, 'target_text' => 'don\'t want to say or do anything that may spoil this wonderful relationship with Allah. So Allah says you want to develop', 'source_text' => 'tidak mahu mengatakan atau melakukan apa sahaja yang boleh merosakkan hubungan yang indah ini dengan Allah. Jadi Allah berfirman jika anda mahu membangunkan', 'order' => 20],
            ['start_time' => 179.0, 'end_time' => 186.999, 'target_text' => 'this relationship. Taqwa is what you need. So Taqwa is to develop the correct relationship with Allah. That\'s', 'source_text' => 'hubungan ini, takwa adalah yang anda perlukan. Jadi takwa ialah membangunkan hubungan yang betul dengan Allah. Itulah', 'order' => 21],
            ['start_time' => 187.0, 'end_time' => 195.999, 'target_text' => 'why I always say. Whenever a person translates the term ittaqullah, it\'s all you who believe develop the correct relationship with Allah. And the details', 'source_text' => 'sebabnya saya selalu berkata apabila seseorang menterjemahkan istilah ittaqullah, ia bermaksud wahai orang-orang yang beriman bangunkanlah hubungan yang betul dengan Allah. Dan perinciannya', 'order' => 22],
            ['start_time' => 196.0, 'end_time' => 203.999, 'target_text' => 'are as I just explained. So this taqwa is something I need to build, I need to develop. How do I do that?By', 'source_text' => 'adalah seperti yang saya jelaskan tadi. Jadi takwa ini adalah sesuatu yang saya perlu bina, saya perlu bangunkan. Bagaimana saya melakukannya? Dengan', 'order' => 23],
            ['start_time' => 204.0, 'end_time' => 213.999, 'target_text' => 'becoming conscious of who I am. I came from somewhere. When I came onto the earth, I came with very little, nothing. In fact, the little means my', 'source_text' => 'menjadi sedar tentang siapa diri saya. Saya datang dari suatu tempat. Apabila saya datang ke bumi, saya datang dengan sangat sedikit, tiada apa-apa. Malah, sedikit itu bermaksud', 'order' => 24],
            ['start_time' => 214.0, 'end_time' => 221.999, 'target_text' => 'body given by Allah loaned. The body, the organs that I have, everything started functioning properly one time, and that was the gift of Allah Subhanahu Wa', 'source_text' => 'tubuh saya yang diberikan oleh Allah sebagai pinjaman. Tubuh, organ-organ yang saya miliki, semuanya mula berfungsi dengan baik pada suatu ketika, dan itu adalah nikmat Allah subhanahu wa', 'order' => 25],
            ['start_time' => 222.0, 'end_time' => 229.999, 'target_text' => 'Ta\'ala. Besides that, material items, I had nothing. My parents came in and helped me. They gave me, like I said,', 'source_text' => 'ta\'ala. Selain itu, perkara kebendaan, saya tiada apa-apa. Ibu bapa saya datang dan membantu saya. Mereka memberi saya, seperti yang saya katakan,', 'order' => 26],
            ['start_time' => 230.0, 'end_time' => 236.999, 'target_text' => 'as they indoctrinated us, we learnt whatever they taught us, we learnt. We believed what was right based', 'source_text' => 'apabila mereka mendidik kita, kita belajar apa sahaja yang mereka ajarkan, kita belajar. Kita mempercayai apa yang benar berdasarkan', 'order' => 27],
            ['start_time' => 237.0, 'end_time' => 246.999, 'target_text' => 'on what we saw and what we learnt as time passes. And This is why people across the globe are scrambling. To educate the little kids according to their system.', 'source_text' => 'apa yang kita lihat dan apa yang kita pelajari seiring masa berlalu. Dan inilah sebabnya orang di seluruh dunia bersusah payah untuk mendidik kanak-kanak kecil mengikut sistem mereka.', 'order' => 28],
            ['start_time' => 247.0, 'end_time' => 254.999, 'target_text' => 'What\'s the reason?Quite simple. When your computer requires applications and a working system, those who have put that', 'source_text' => 'Apakah sebabnya? Cukup mudah. Apabila komputer anda memerlukan aplikasi dan sistem yang berfungsi, mereka yang memasangnya', 'order' => 29],
            ['start_time' => 255.0, 'end_time' => 262.999, 'target_text' => 'in would reap the greatest benefit from that particular computer. When it comes to humankind, those who got to the', 'source_text' => 'akan mendapat manfaat yang paling besar daripada komputer itu. Apabila ia melibatkan manusia, mereka yang sampai kepada otak kanak-kanak', 'order' => 30],
            ['start_time' => 263.0, 'end_time' => 270.999, 'target_text' => 'brains of the children 1st and. In the early years, nurtured them. The children begin to believe that that is the way', 'source_text' => 'terlebih dahulu dan pada tahun-tahun awal, memupuk mereka. Kanak-kanak mula percaya bahawa itulah cara', 'order' => 31],
            ['start_time' => 271.0, 'end_time' => 277.999, 'target_text' => 'they will laugh at, scoff at, disrespect any other way or any other method because they don\'t know it. They\'ve never been', 'source_text' => 'mereka akan mentertawakan, memperlekehkan, tidak menghormati apa-apa cara atau kaedah lain kerana mereka tidak mengetahuinya. Mereka tidak pernah', 'order' => 32],
            ['start_time' => 278.0, 'end_time' => 284.999, 'target_text' => 'accustomed to it. They haven\'t mixed, they haven\'t understood. And that\'s why not everything you learn is correct. You', 'source_text' => 'terbiasa dengannya. Mereka tidak bergaul, mereka tidak memahami. Dan itulah sebabnya bukan semua yang anda pelajari itu betul. Anda', 'order' => 33],
            ['start_time' => 285.0, 'end_time' => 294.999, 'target_text' => 'have to keep going back to Revelation and asking yourself, does this conform of what Allah said?No, it doesn\'t. Throw it out, no matter who taught it to me and what happened. Is this OK?Is this correct?', 'source_text' => 'perlu sentiasa kembali kepada Wahyu dan bertanya kepada diri sendiri, adakah ini selaras dengan apa yang Allah katakan? Tidak, ia tidak. Buangkanlah, tidak kira siapa yang mengajarnya kepada saya dan apa yang berlaku. Adakah ini ok? Adakah ini betul?', 'order' => 34],
            ['start_time' => 295.0, 'end_time' => 296.999, 'target_text' => 'Is this what the Almighty wants from me?', 'source_text' => 'Adakah ini apa yang Maha Kuasa mahukan daripada saya?', 'order' => 35],
            ['start_time' => 297.0, 'end_time' => 301.999, 'target_text' => 'Is this the level of morality?The?Level of my values. Is this what it should be?', 'source_text' => 'Adakah ini tahap moral? Tahap nilai saya. Adakah ini sepatutnya?', 'order' => 36],
            ['start_time' => 302.0, 'end_time' => 308.999, 'target_text' => 'If not, well, you need to adjust. So Allah gives you a month to develop this taqwa, this consciousness. Who am I?Why', 'source_text' => 'Jika tidak, maka anda perlu menyesuaikannya. Jadi Allah memberikan anda sebulan untuk membangunkan takwa ini, kesedaran ini. Siapakah saya? Mengapa', 'order' => 37],
            ['start_time' => 309.0, 'end_time' => 313.0, 'target_text' => 'did Allah reveal the book?Why did he send so many messengers?', 'source_text' => 'Allah menurunkan kitab? Mengapa Dia menghantar begitu ramai rasul?', 'order' => 38],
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
