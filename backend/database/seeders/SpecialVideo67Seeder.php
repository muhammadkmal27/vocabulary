<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo67Seeder extends Seeder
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

        // Special Bilingual Religious Video #67: The Sacred Significance of Friday | Mufti Menk
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => '_8kbpEkI8mI'],
            [
                'language_id'   => $english->id,
                'title'         => 'The Sacred Significance of Friday | Mufti Menk',
                'thumbnail_url' => 'https://img.youtube.com/vi/_8kbpEkI8mI/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 67,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 7.999, 'target_text' => 'Man, as you know, a Friday is the best day of the week. And as Muslims, we have', 'source_text' => 'Sebagaimana yang kamu tahu, hari Jumaat adalah hari terbaik dalam seminggu. Dan sebagai umat Islam, kita', 'order' => 1],
            ['start_time' => 8.0, 'end_time' => 11.999, 'target_text' => 'been given this day as a special day of extra.', 'source_text' => 'telah dikurniakan hari ini sebagai hari khas untuk tambahan.', 'order' => 2],
            ['start_time' => 12.0, 'end_time' => 20.999, 'target_text' => 'And the extra is actually the of the J, the sermon or the lecture or the reminder. This reminder is sacred and it', 'source_text' => 'Dan tambahan itu sebenarnya ialah khutbah Jumaat, iaitu ceramah atau peringatan. Peringatan ini adalah suci dan', 'order' => 3],
            ['start_time' => 21.0, 'end_time' => 33.0, 'target_text' => 'is mentioned in the Quran by the term.', 'source_text' => 'disebut dalam Al-Quran dengan istilah...', 'order' => 4],
            ['start_time' => 36.0, 'end_time' => 42.999, 'target_text' => 'Oh you who believe when the caller calls for the prayer on a Friday then hasten', 'source_text' => 'Wahai orang-orang yang beriman, apabila penyeru menyeru untuk solat pada hari Jumaat, maka bersegeralah', 'order' => 5],
            ['start_time' => 43.0, 'end_time' => 50.999, 'target_text' => 'to the which is the lecture the reminder and leave all trade. This is better for you if you knew. There is a surah in the', 'source_text' => 'kepada zikir, iaitu khutbah dan peringatan, dan tinggalkanlah segala jual beli. Itu lebih baik bagimu jika kamu mengetahui. Terdapat satu surah dalam', 'order' => 6],
            ['start_time' => 51.0, 'end_time' => 58.999, 'target_text' => 'Quran named after alum because of the importance of this day of the week.', 'source_text' => 'Al-Quran yang dinamakan sempena hari Jumaat kerana kepentingan hari ini dalam seminggu.', 'order' => 7],
            ['start_time' => 59.0, 'end_time' => 65.999, 'target_text' => 'Allah subhanahu wa ta\'ala wants us to get up early on a Friday. In fact, there are certain suras that are sunnah to', 'source_text' => 'Allah Subhanahu wa Ta\'ala mahu kita bangun awal pada hari Jumaat. Malah, terdapat surah-surah tertentu yang sunat', 'order' => 8],
            ['start_time' => 66.0, 'end_time' => 75.999, 'target_text' => 'read for the im on a Friday and among other suras. And therefore,', 'source_text' => 'dibaca oleh imam pada hari Jumaat, antara surah-surah lain. Oleh sebab itu,', 'order' => 9],
            ['start_time' => 76.0, 'end_time' => 88.0, 'target_text' => 'Allah subhanahu wa ta\'ala wants us to be up early and to prepare for the day. The hadith speaks about the bathing on a Friday.', 'source_text' => 'Allah Subhanahu wa Ta\'ala mahu kita bangun awal dan bersedia untuk hari itu. Hadis menyebut tentang mandi pada hari Jumaat,', 'order' => 10],
            ['start_time' => 89.0, 'end_time' => 97.999, 'target_text' => 'that the bathing on a Friday for all those who have reached puberty is actually waj. So some of the schools of thought consider it a necessity', 'source_text' => 'bahawa mandi pada hari Jumaat bagi semua yang telah mencapai usia baligh sebenarnya adalah wajib. Sebahagian mazhab menganggapnya satu kewajipan,', 'order' => 11],
            ['start_time' => 98.0, 'end_time' => 106.999, 'target_text' => 'something that you should be doing and other schools of thought consider it a sunnah. Nonetheless you should try your best to cleanse yourself to put on good', 'source_text' => 'sesuatu yang patut dilakukan, manakala mazhab lain menganggapnya sunat. Namun begitu, kamu patut berusaha sedaya upaya membersihkan diri, memakai pakaian yang baik', 'order' => 12],
            ['start_time' => 107.0, 'end_time' => 114.999, 'target_text' => 'clean clothing perhaps a little bit of and you make your way to the masid early. One of the narrations speaks about the prophet sallallahu alaihi', 'source_text' => 'dan bersih, mungkin sedikit wangi-wangian, dan kamu pergi ke masjid lebih awal. Satu riwayat menyebut tentang Nabi SAW', 'order' => 13],
            ['start_time' => 115.0, 'end_time' => 121.999, 'target_text' => 'wasallam saying that on a Friday the angels are actually standing at the doors of the massagid writing down who', 'source_text' => 'bersabda bahawa pada hari Jumaat para malaikat sebenarnya berdiri di pintu-pintu masjid mencatat siapa yang', 'order' => 14],
            ['start_time' => 122.0, 'end_time' => 129.999, 'target_text' => 'came first and who came second and third. When the imam comes out and he starts off his sermon they close their', 'source_text' => 'datang dahulu dan siapa yang datang kedua dan ketiga. Apabila imam keluar dan memulakan khutbahnya, mereka menutup', 'order' => 15],
            ['start_time' => 130.0, 'end_time' => 142.0, 'target_text' => 'books and they want to listen as well to what is being said. So the prophet sallallahu alaihi wasallam says', 'source_text' => 'kitab-kitab mereka dan mereka juga mahu mendengar apa yang disampaikan. Jadi Nabi SAW bersabda...', 'order' => 16],
            ['start_time' => 147.0, 'end_time' => 154.999, 'target_text' => 'Exactly as I had translated it before mentioning the Arabic. So my brothers and sisters, we come in early. We do the', 'source_text' => 'Tepat seperti yang saya terjemahkan sebelum ini dengan menyebut bahasa Arab. Maka saudara-saudaraku sekalian, kita datang awal. Kita menunaikan', 'order' => 17],
            ['start_time' => 155.0, 'end_time' => 162.999, 'target_text' => 'two units of masid. We wait for the imam to come out. He would say the salam. And at that time we should not be speaking.', 'source_text' => 'dua rakaat solat masjid. Kita menunggu imam keluar. Beliau mengucapkan salam. Dan pada masa itu kita tidak sepatutnya bercakap.', 'order' => 18],
            ['start_time' => 163.0, 'end_time' => 172.999, 'target_text' => 'We should not be touching each other and fidgeting in any way. Some of the schools of thought actually say if you uh touch or fidget or if you are going', 'source_text' => 'Kita tidak sepatutnya menyentuh satu sama lain dan gelisah dalam apa Cara. Sebahagian mazhab sebenarnya berkata jika kamu menyentuh atau gelisah atau jika kamu hendak', 'order' => 19],
            ['start_time' => 173.0, 'end_time' => 180.999, 'target_text' => 'to be talking to someone else it would reduce or even uh minimize or nullify the reward of you having attained or', 'source_text' => 'bercakap dengan orang lain, ia akan mengurangkan atau bahkan mengecilkan atau membatalkan ganjaran kamu mendapat atau', 'order' => 20],
            ['start_time' => 181.0, 'end_time' => 187.999, 'target_text' => 'fulfilled that particular jum. The the idea is to make sure that you have minimum movement. listen very carefully', 'source_text' => 'menunaikan Jumaat itu. Ideanya ialah memastikan kamu mempunyai pergerakan yang minimum. Dengar dengan sangat teliti', 'order' => 21],
            ['start_time' => 188.0, 'end_time' => 195.999, 'target_text' => 'and attentively because it is very very important that we listen on that uh of', 'source_text' => 'dan penuh perhatian kerana amat penting kita mendengar khutbah', 'order' => 22],
            ['start_time' => 196.0, 'end_time' => 202.999, 'target_text' => 'the J. Then we fulfill the two units of prayer with the imam and inshallah thereafter we actually would be', 'source_text' => 'Jumaat. Kemudian kita menunaikan dua rakaat solat bersama imam dan insya-Allah selepas itu kita akan', 'order' => 23],
            ['start_time' => 203.0, 'end_time' => 209.999, 'target_text' => 'dispersing. Now something very important to mention is on a Friday one of the gifts that Allah has blessed us with is', 'source_text' => 'bersurai. Sekarang satu perkara yang sangat penting untuk disebut pada hari Jumaat: salah satu kurnia yang Allah berkatikan kepada kita ialah', 'order' => 24],
            ['start_time' => 210.0, 'end_time' => 216.999, 'target_text' => 'there is something known as here refers to a time not necessarily a', 'source_text' => 'terdapat sesuatu yang dikenali sebagai "saat", ia merujuk kepada suatu waktu, tidak semestinya', 'order' => 25],
            ['start_time' => 217.0, 'end_time' => 223.999, 'target_text' => 'whole hour but a certain time of the day on a Friday when duas or supplications', 'source_text' => 'sejam penuh, tetapi suatu waktu tertentu pada hari Jumaat apabila doa-doa atau permohonan', 'order' => 26],
            ['start_time' => 224.0, 'end_time' => 231.999, 'target_text' => 'are actually answered by Allah exactly as they\'ve been asked. So when exactly is that moment? We don\'t know. It would', 'source_text' => 'dimakbulkan oleh Allah tepat seperti yang dipinta. Jadi bilakah saat itu? Kita tidak tahu. Adalah', 'order' => 27],
            ['start_time' => 232.0, 'end_time' => 239.999, 'target_text' => 'be good for us to repeat the duas or the supplications throughout the day. Some of the scholars say it\'s the last hour', 'source_text' => 'baik bagi kita mengulang doa-doa atau permohonan sepanjang hari. Sebahagian ulama berkata ia adalah jam terakhir', 'order' => 28],
            ['start_time' => 240.0, 'end_time' => 248.999, 'target_text' => 'on a Friday after some say between and some say between the twobas when the imam sits down and', 'source_text' => 'pada hari Jumaat selepas Asar, sebahagian berkata antara... dan sebahagian berkata antara dua khutbah apabila imam duduk dan', 'order' => 29],
            ['start_time' => 249.0, 'end_time' => 256.999, 'target_text' => 'there are various other times that some of the scholars have made mention of but what I would like to say is if you\'re really seeking something why not repeat', 'source_text' => 'terdapat pelbagai waktu lain yang disebut oleh sebahagian ulama. Tetapi apa yang saya ingin katakan ialah jika kamu benar-benar memohon sesuatu, mengapa tidak mengulang', 'order' => 30],
            ['start_time' => 257.0, 'end_time' => 262.999, 'target_text' => 'that dua throughout the day on a Friday together with that there is another competition that happens every Friday', 'source_text' => 'doa itu sepanjang hari pada hari Jumaat. Bersama itu, terdapat satu lagi pertandingan yang berlaku setiap Jumaat,', 'order' => 31],
            ['start_time' => 263.0, 'end_time' => 271.999, 'target_text' => 'that is regarding the salawat Allah Muhammad that\'s the shortest of the salawat in fact there is one shorter', 'source_text' => 'iaitu berkenaan selawat ke atas Nabi Muhammad. Itulah selawat yang paling pendek, malah ada yang lebih pendek', 'order' => 32],
            ['start_time' => 272.0, 'end_time' => 279.999, 'target_text' => 'than that is also a part of salawat which means sending blessings and salutations upon', 'source_text' => 'daripadanya yang juga sebahagian daripada selawat, yang bermaksud mengirimkan keberkatan dan selawat ke atas', 'order' => 33],
            ['start_time' => 280.0, 'end_time' => 286.999, 'target_text' => 'the prophet Muhammad peace be upon him on a Friday the one who sends the most blessings actually achieves a special', 'source_text' => 'Nabi Muhammad SAW pada hari Jumaat. Sesiapa yang paling banyak berselawat sebenarnya memperoleh status yang', 'order' => 34],
            ['start_time' => 287.0, 'end_time' => 294.999, 'target_text' => 'status so we need to try our best to maximize on salawat as well now I know we\'ve mentioned the dua we\'ve mentioned', 'source_text' => 'istimewa. Jadi kita perlu berusaha sedaya upaya memaksimumkan selawat juga. Sekarang saya tahu kita telah menyebut doa, kita telah menyebut', 'order' => 35],
            ['start_time' => 295.0, 'end_time' => 302.999, 'target_text' => 'the masid we\'ve mentioned mentioned listening to the we\'ve mentioned so many things that should be happening on a Friday but keep your tongue moistened', 'source_text' => 'masjid, kita telah menyebut mendengar khutbah, kita telah menyebut begitu banyak perkara yang patut berlaku pada hari Jumaat, tetapi pastikan lidah kamu', 'order' => 36],
            ['start_time' => 303.0, 'end_time' => 310.999, 'target_text' => 'with salawat and you won\'t go wrong so or you could sayham', 'source_text' => 'sentiasa basah dengan selawat dan kamu tidak akan tersalah. Jadi kamu boleh ucapkan "sallallahu alaihi wasallam",', 'order' => 37],
            ['start_time' => 311.0, 'end_time' => 322.999, 'target_text' => 'either way or you could sayham', 'source_text' => 'atau kamu boleh ucapkan...', 'order' => 38],
            ['start_time' => 323.0, 'end_time' => 330.999, 'target_text' => 'or many other wordings ings of the salawat. All of them are acceptable uh for as long as you keep your tongue', 'source_text' => 'atau pelbagai lafaz selawat yang lain. Semuanya diterima selagi kamu memastikan lidah kamu', 'order' => 39],
            ['start_time' => 331.0, 'end_time' => 339.999, 'target_text' => 'moistened with salawat especially on a Friday. Another very important thing to do on a Friday is to recite surahul kah', 'source_text' => 'sentiasa basah dengan selawat, terutamanya pada hari Jumaat. Satu lagi perkara yang sangat penting untuk dilakukan pada hari Jumaat ialah membaca Surah Al-Kahf.', 'order' => 40],
            ['start_time' => 340.0, 'end_time' => 347.999, 'target_text' => 'according to some narrations the reward of it is humongous. So on a Friday to try our best to fulfill the recitation', 'source_text' => 'Menurut sebahagian riwayat, ganjarannya sungguh besar. Jadi pada hari Jumaat, cubalah sedaya upaya menunaikan bacaan', 'order' => 41],
            ['start_time' => 348.0, 'end_time' => 354.999, 'target_text' => 'of surah kah and you could start any time from Thursday night because the Friday in Islam according to the', 'source_text' => 'Surah Al-Kahf dan kamu boleh bermula bila-bila masa dari malam Khamis kerana hari Jumaat dalam Islam mengikut', 'order' => 42],
            ['start_time' => 355.0, 'end_time' => 363.999, 'target_text' => 'calendar we follow commences at what we would say Thursday night. So Thursday night when the adan or the time sets in', 'source_text' => 'kalendar yang kita ikuti bermula pada apa yang kita katakan sebagai malam Khamis. Jadi malam Khamis apabila azan atau masanya masuk,', 'order' => 43],
            ['start_time' => 364.0, 'end_time' => 370.999, 'target_text' => 'you already entered a Friday. So anytime from then right up to the mgh on the Friday which would then become the', 'source_text' => 'kamu sudah memasuki hari Jumaat. Jadi bila-bila masa dari itu sehingga Maghrib pada hari Jumaat, yang kemudiannya menjadi', 'order' => 44],
            ['start_time' => 371.0, 'end_time' => 378.999, 'target_text' => 'Saturday you should try to read and if you do so inshallah there is a great reward. Some people say well you', 'source_text' => 'Sabtu, kamu patut cuba membacanya dan jika kamu berbuat demikian insya-Allah terdapat ganjaran yang besar. Sebahagian orang berkata,', 'order' => 45],
            ['start_time' => 379.0, 'end_time' => 386.999, 'target_text' => 'know what I\'d like to fulfill the Quran the recitation from the beginning to the end so I leave a marker and I want to fulfill it. Yes that is very very', 'source_text' => 'saya mahu menunaikan bacaan Al-Quran dari awal hingga akhir, jadi saya letakkan penanda dan saya mahu melengkapkannya. Ya, itu sangat', 'order' => 46],
            ['start_time' => 387.0, 'end_time' => 395.999, 'target_text' => 'important. If you have a moment to do the surah kah then inshallah it would be a bonus and an added reward by the will of Allah because you are fulfilling', 'source_text' => 'penting. Jika kamu mempunyai kesempatan untuk membaca Surah Al-Kahf, maka insya-Allah ia akan menjadi bonus dan ganjaran tambahan dengan kehendak Allah kerana kamu menunaikan', 'order' => 47],
            ['start_time' => 396.0, 'end_time' => 403.999, 'target_text' => 'something that is mentioned in some of these narrations. I think I\'ve covered a lot of what should be done on a Friday and some of the virtues of this', 'source_text' => 'sesuatu yang disebut dalam sebahagian riwayat ini. Saya rasa saya telah merangkumi banyak perkara yang patut dilakukan pada hari Jumaat dan sebahagian kelebihan hari', 'order' => 48],
            ['start_time' => 404.0, 'end_time' => 412.999, 'target_text' => 'beautiful day. One last thing perhaps that I could mention is the prophet sallallahu alaihi wasallam says it is the best day that the sun has risen upon', 'source_text' => 'yang indah ini. Satu perkara terakhir yang mungkin boleh saya sebut ialah Nabi SAW bersabda bahawa ia adalah hari terbaik di mana matahari terbit,', 'order' => 49],
            ['start_time' => 413.0, 'end_time' => 421.999, 'target_text' => 'a Friday because on that day Adam was created on that day he was granted entry into Jenna and that would be the day', 'source_text' => 'hari Jumaat, kerana pada hari itu Nabi Adam diciptakan, pada hari itu beliau dibenarkan masuk ke dalam Jannah, dan pada hari itu jugalah', 'order' => 50],
            ['start_time' => 422.0, 'end_time' => 425.999, 'target_text' => 'that resurrection would take place. So Allah has given blessings to the Friday.', 'source_text' => 'kebangkitan akan berlaku. Jadi Allah telah memberi keberkatan kepada hari Jumaat.', 'order' => 51],
            ['start_time' => 426.0, 'end_time' => 433.999, 'target_text' => 'May Allah Almighty make us from those who actually are conscious of a Friday when it arrives and make the most of the', 'source_text' => 'Semoga Allah Yang Maha Berkuasa menjadikan kita antara mereka yang benar-benar peka terhadap hari Jumaat apabila ia tiba dan memanfaatkan sepenuhnya', 'order' => 52],
            ['start_time' => 434.0, 'end_time' => 442.999, 'target_text' => 'day when we have it because one day we would be returning to Allah and we don\'t want to have regrets. May Allah forgive us and grant us all.', 'source_text' => 'hari yang kita miliki kerana suatu hari kita akan kembali kepada Allah dan kita tidak mahu mempunyai penyesalan. Semoga Allah mengampuni kita dan mengurniakan kita semua.', 'order' => 53],
            ['start_time' => 443.0, 'end_time' => 444.0, 'target_text' => 'Amen.', 'source_text' => 'Aamiin.', 'order' => 54],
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
