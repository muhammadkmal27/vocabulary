<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo86Seeder extends Seeder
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

        // Special Bilingual Religious Video #86: What I saw on Hajj - Dhul Hijjah | Mufti Menk
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'iPVsf30l1_E'],
            [
                'language_id'   => $english->id,
                'title'         => 'What I saw on Hajj - Dhul Hijjah | Mufti Menk',
                'thumbnail_url' => 'https://img.youtube.com/vi/iPVsf30l1_E/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 86,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 11.999, 'target_text' => 'I was one of those who attended the Hajj this year and something that was very very clear was the unity among those fulfilling the Hajj.', 'source_text' => 'Saya adalah antara mereka yang menunaikan haji tahun ini, dan sesuatu yang sangat jelas ialah perpaduan dalam kalangan mereka yang mengerjakan haji.', 'order' => 1],
            ['start_time' => 12.0, 'end_time' => 19.999, 'target_text' => 'No matter where they came from, you could feel that we are all part of one ummah, one purpose trying to do the same', 'source_text' => 'Tidak kira dari mana mereka datang, anda dapat merasakan bahawa kita semua adalah sebahagian daripada satu ummah, satu tujuan, cuba melakukan perkara yang sama,', 'order' => 2],
            ['start_time' => 20.0, 'end_time' => 32.0, 'target_text' => 'thing, achieving the forgiveness of Allah subhanahu wa ta\'ala. If we could reenact that in our daytoday lives, we would solve major problems in the ummah.', 'source_text' => 'iaitu mencapai keampunan Allah subhanahu wa ta\'ala. Jika kita dapat menghidupkan semula semangat itu dalam kehidupan harian kita, kita akan menyelesaikan masalah-masalah besar dalam ummah.', 'order' => 3],
            ['start_time' => 34.0, 'end_time' => 37.999, 'target_text' => 'As we went to Mina on the eth of', 'source_text' => 'Semasa kami menuju ke Mina pada hari tersebut,', 'order' => 4],
            ['start_time' => 38.0, 'end_time' => 38.999, 'target_text' => '[clears throat]', 'source_text' => '[berdehem]', 'order' => 5],
            ['start_time' => 39.0, 'end_time' => 47.999, 'target_text' => 'everyone was assisting the other and each one was worried about the other person, the elderly person, someone else', 'source_text' => 'semua orang saling membantu dan masing-masing mengambil berat tentang orang lain, orang tua, orang lain', 'order' => 6],
            ['start_time' => 48.0, 'end_time' => 55.999, 'target_text' => 'maybe a disabled person and trying to get them to get to Mina because that\'s where we had to be. And when we were in', 'source_text' => 'mungkin orang kurang upaya, dan cuba membawa mereka sampai ke Mina kerana di situlah kami harus berada. Dan ketika kami berada di', 'order' => 7],
            ['start_time' => 56.0, 'end_time' => 63.999, 'target_text' => 'Mina in the tents, everyone is camping the heat outside. People were interested', 'source_text' => 'Mina di dalam khemah-khemah, semua orang berkhemah di bawah panas terik. Orang ramai berminat', 'order' => 8],
            ['start_time' => 64.0, 'end_time' => 71.999, 'target_text' => 'to feed others, to ensure they had food, to ensure they fed everyone around before they took for themselves, to', 'source_text' => 'untuk memberi makan kepada orang lain, memastikan mereka mendapat makanan, memastikan semua di sekeliling mereka diberi makan sebelum mereka mengambil untuk diri sendiri,', 'order' => 9],
            ['start_time' => 72.0, 'end_time' => 81.999, 'target_text' => 'ensure people had a place to sleep, especially the elderly and those who are more vulnerable, the the women and the', 'source_text' => 'memastikan orang mempunyai tempat untuk tidur, terutamanya orang tua dan mereka yang lebih lemah, kaum wanita dan', 'order' => 10],
            ['start_time' => 82.0, 'end_time' => 91.999, 'target_text' => 'those who are slightly disabled or physically challenged. Similarly, when we went to Arafa, we gave priority and preference to others.', 'source_text' => 'mereka yang kurang upaya atau mengalami cabaran fizikal. Begitu juga, ketika kami pergi ke Arafah, kami memberi keutamaan kepada orang lain.', 'order' => 11],
            ['start_time' => 92.0, 'end_time' => 99.999, 'target_text' => 'Why is it that this does not happen on a dayto-day basis in our lives as we live', 'source_text' => 'Mengapa ini tidak berlaku dalam kehidupan seharian kita, sedangkan kita menjalani', 'order' => 12],
            ['start_time' => 100.0, 'end_time' => 106.999, 'target_text' => 'our lives every single day, the more we care for others, the more we will find', 'source_text' => 'kehidupan setiap hari? Semakin kita mengambil berat terhadap orang lain, semakin kita akan mendapati', 'order' => 13],
            ['start_time' => 107.0, 'end_time' => 114.999, 'target_text' => 'the help of Allah descend upon us. Had we stood up for one another, if we were all there for one another, if we were', 'source_text' => 'bantuan Allah turun kepada kita. Sekiranya kita membela satu sama lain, jika kita sentiasa ada untuk satu sama lain, jika kita', 'order' => 14],
            ['start_time' => 115.0, 'end_time' => 122.999, 'target_text' => 'genuine towards one another, we would not have witnessed the chaos we are witnessing today. Today, while Gaza is', 'source_text' => 'jujur terhadap satu sama lain, kita tidak akan menyaksikan kekacauan yang kita saksikan hari ini. Hari ini, ketika Gaza', 'order' => 15],
            ['start_time' => 123.0, 'end_time' => 130.999, 'target_text' => 'being bombed and Iran is being bombed, it hurts us. We find ourselves fragmented to the degree that some might', 'source_text' => 'dibom dan Iran dibom, ia menyakitkan hati kita. Kita mendapati diri kita berpecah-belah sehingga sesetengah orang mungkin', 'order' => 16],
            ['start_time' => 131.0, 'end_time' => 138.999, 'target_text' => 'even say well it\'s okay you know those guys are like this and those guys are like that', 'source_text' => 'bahkan berkata, tidak mengapa, kamu tahu mereka begitu dan mereka begini,', 'order' => 17],
            ['start_time' => 139.0, 'end_time' => 146.999, 'target_text' => 'because in no time it will come to you and I and then others will say the same thing they deserve it I\'ve heard people', 'source_text' => 'kerana tidak lama lagi ia akan menimpa kamu dan saya, dan kemudian orang lain akan berkata perkara yang sama, mereka berhak menerimanya. Saya pernah mendengar orang', 'order' => 18],
            ['start_time' => 147.0, 'end_time' => 154.999, 'target_text' => 'say they deserve it how dare we say they deserve it we are supposed to be from among those who care for each other no', 'source_text' => 'berkata mereka berhak menerimanya. Beraninya kita berkata mereka berhak menerimanya? Kita sepatutnya termasuk dalam kalangan mereka yang mengambil berat antara satu sama lain, tidak kira', 'order' => 19],
            ['start_time' => 155.0, 'end_time' => 163.999, 'target_text' => 'matter what I might have differences with you. I might have had a little squabble with you, but trust me, when push comes to shove, I should stand up', 'source_text' => 'apa pun perbezaan saya dengan kamu. Saya mungkin pernah berselisih kecil dengan kamu, tetapi percayalah, apabila keadaan mendesak, saya harus membela', 'order' => 20],
            ['start_time' => 164.0, 'end_time' => 176.0, 'target_text' => 'for you. And the prophet sallallah.aii wasallam has warned us about this. In fact, the Quran says,', 'source_text' => 'kamu. Dan Nabi sallallahu alaihi wasallam telah memberi peringatan kepada kita tentang hal ini. Bahkan, Al-Quran menyatakan,', 'order' => 21],
            ['start_time' => 188.0, 'end_time' => 199.999, 'target_text' => 'Allah speaks about the enemy and Allah says those disbelievers are protectors of one another.', 'source_text' => 'Allah berbicara tentang musuh dan Allah berfirman bahawa orang-orang kafir itu menjadi pelindung antara satu sama lain.', 'order' => 22],
            ['start_time' => 200.0, 'end_time' => 207.999, 'target_text' => 'They will protect each other. If you are not going to protect each other as well,', 'source_text' => 'Mereka akan saling melindungi. Jika kamu tidak saling melindungi,', 'order' => 23],
            ['start_time' => 208.0, 'end_time' => 213.999, 'target_text' => 'there will be chaos and corruption on earth in a very great way. And that\'s what we\'re witnessing. We allow our', 'source_text' => 'akan berlaku kekacauan dan kerosakan di bumi yang sangat besar. Dan itulah yang kita saksikan. Kita membiarkan', 'order' => 24],
            ['start_time' => 214.0, 'end_time' => 222.999, 'target_text' => 'differences, be it on a family level, be it on a community level, be it on a race level, country level, whatever it may', 'source_text' => 'perbezaan kita, sama ada di peringkat keluarga, masyarakat, kaum, negara, apa sahaja', 'order' => 25],
            ['start_time' => 223.0, 'end_time' => 230.999, 'target_text' => 'be, we allow those differences to make lines to the point where if one is being', 'source_text' => 'perbezaan itu membentuk garis pemisah sehingga apabila seseorang', 'order' => 26],
            ['start_time' => 231.0, 'end_time' => 240.999, 'target_text' => 'harmed, we go out and thank Allah for them being destroyed.', 'source_text' => 'dicederakan, kita pula keluar dan bersyukur kepada Allah kerana mereka dimusnahkan.', 'order' => 27],
            ['start_time' => 241.0, 'end_time' => 249.999, 'target_text' => 'and the Hajj being a great lesson for all of us. There are people from all over the world. I saw people from different sects of Islam and every one', 'source_text' => 'Dan haji adalah pelajaran yang besar untuk kita semua. Terdapat orang dari seluruh dunia. Saya melihat orang dari pelbagai mazhab Islam dan setiap', 'order' => 28],
            ['start_time' => 250.0, 'end_time' => 258.999, 'target_text' => 'of them saying Allah I am not underplaying or down or or or downplaying the differences undermining', 'source_text' => 'seorang daripada mereka berkata, Ya Allah, saya tidak memandang remeh atau merendahkan perbezaan, tidak mengatasi', 'order' => 29],
            ['start_time' => 259.0, 'end_time' => 267.999, 'target_text' => 'the differences. No, we have differences but those differences should never mean that we harm each other or we are happy', 'source_text' => 'perbezaan itu. Tidak, kita mempunyai perbezaan, tetapi perbezaan itu tidak sepatutnya bermakna kita mencederakan satu sama lain atau kita bergembira', 'order' => 30],
            ['start_time' => 268.0, 'end_time' => 278.999, 'target_text' => 'when one is hurt. No, we know that there are differences. There will always be differences. There were differences from the time of the Sahabah.', 'source_text' => 'apabila seseorang dicederakan. Tidak, kita tahu terdapat perbezaan. Akan sentiasa ada perbezaan. Perbezaan sudah wujud sejak zaman para sahabat.', 'order' => 31],
            ['start_time' => 279.0, 'end_time' => 283.0, 'target_text' => 'But we should stand up together as an ummah to defend each other, to be there for each', 'source_text' => 'Tetapi kita harus berdiri bersama sebagai satu ummah untuk mempertahankan satu sama lain, untuk sentiasa ada bagi setiap', 'order' => 32],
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
