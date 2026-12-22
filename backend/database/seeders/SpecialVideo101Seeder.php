<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo101Seeder extends Seeder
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

        // Special Bilingual Religious Video #101: Power of the Qu'ran | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => '5dEsX3DmXlQ'],
            [
                'language_id'   => $english->id,
                'title'         => 'Power of the Qu\'ran | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/5dEsX3DmXlQ/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 101,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 1.0, 'end_time' => 9.999, 'target_text' => 'assalamu alaikum my brothers and sisters in Ramadan we must try to complete the entire Quran the messages of the Quran', 'source_text' => 'Assalamu alaikum, saudara-saudara sekalian. Dalam bulan Ramadan kita mesti berusaha untuk menamatkan seluruh Al-Quran. Mesej-mesej Al-Quran,', 'order' => 1],
            ['start_time' => 10.0, 'end_time' => 18.999, 'target_text' => 'the surahs that are being read through the days through the nights the messages within them are so impactful so powerful', 'source_text' => 'surah-surah yang dibaca sepanjang hari dan malam, mesej-mesej di dalamnya sangat berkesan, sangat kuat,', 'order' => 2],
            ['start_time' => 19.0, 'end_time' => 26.999, 'target_text' => 'so serious you take a look at Surat al-baqarah it\'s named after the cow but Allah Almighty says Those Who recite', 'source_text' => 'sangat serius. Lihatlah Surah Al-Baqarah, ia dinamakan sempena lembu, tetapi Allah Yang Maha Tinggi berfirman bahawa mereka yang membaca', 'order' => 3],
            ['start_time' => 27.0, 'end_time' => 33.999, 'target_text' => 'this Surah in their houses shaytan is unable to penetrate that home', 'source_text' => 'surah ini di dalam rumah mereka, syaitan tidak mampu menembusi rumah itu,', 'order' => 4],
            ['start_time' => 34.0, 'end_time' => 40.999, 'target_text' => 'which means shaytan or the Jinn kind the negative forces will not enter that home in terms', 'source_text' => 'yang bermakna syaitan atau golongan jin, kuasa-kuasa negatif tidak akan memasuki rumah itu dari segi', 'order' => 5],
            ['start_time' => 41.0, 'end_time' => 49.999, 'target_text' => 'of Jin kind and shayapin so it\'s important for us to recite just by reciting it it Wards off shayapin and', 'source_text' => 'golongan jin dan syaitan. Jadi penting bagi kita untuk membacanya, dengan hanya membacanya ia menangkis syaitan dan', 'order' => 6],
            ['start_time' => 50.0, 'end_time' => 58.999, 'target_text' => 'the devils and the Jinn kind imagine if you knew the meaning and you actually read it with the meaning in mind how', 'source_text' => 'iblis serta golongan jin. Bayangkan jika kamu mengetahui maksudnya dan kamu benar-benar membacanya dengan maksud itu dalam fikiran, betapa', 'order' => 7],
            ['start_time' => 59.0, 'end_time' => 66.999, 'target_text' => 'powerful it is imagine if you are to read one verse from that entire Surah known as Ayatul', 'source_text' => 'kuatnya ia. Bayangkan jika kamu membaca satu ayat daripada keseluruhan surah itu yang dikenali sebagai Ayatul', 'order' => 8],
            ['start_time' => 67.0, 'end_time' => 75.999, 'target_text' => 'Kursi and you read it three times in the morning three times in the evening that alone creates a barrier of protection', 'source_text' => 'Kursi dan kamu membacanya tiga kali pada waktu pagi dan tiga kali pada waktu petang, itu sahaja sudah mencipta satu benteng perlindungan', 'order' => 9],
            ['start_time' => 76.0, 'end_time' => 83.999, 'target_text' => 'around you from a lot of harm amazing amazing and the last few verses of the', 'source_text' => 'di sekeliling kamu daripada banyak keburukan. Menakjubkan, menakjubkan. Dan beberapa ayat terakhir daripada', 'order' => 10],
            ['start_time' => 84.0, 'end_time' => 92.999, 'target_text' => 'same Surah Surat al-baqarah when read once in the morning once in the evening they also have a powerful', 'source_text' => 'surah yang sama, Surah Al-Baqarah, apabila dibaca sekali pada waktu pagi dan sekali pada waktu petang, ia juga mempunyai kesan yang kuat.', 'order' => 11],
            ['start_time' => 93.0, 'end_time' => 101.999, 'target_text' => 'impact this is the word of Allah my brothers and sisters do not underestimate the power of the words of', 'source_text' => 'Ini adalah kalam Allah, saudara-saudara sekalian, jangan memandang rendah kekuatan kalimah-kalimah', 'order' => 12],
            ['start_time' => 102.0, 'end_time' => 109.999, 'target_text' => 'the Quran this is why when people tell me I can\'t read the Arabic I don\'t know how to read the Arabic I\'m struggling to', 'source_text' => 'Al-Quran. Inilah sebabnya apabila orang berkata kepada saya, saya tidak boleh membaca bahasa Arab, saya tidak tahu membaca bahasa Arab, saya bersusah payah untuk', 'order' => 13],
            ['start_time' => 110.0, 'end_time' => 116.999, 'target_text' => 'read the Arabic is it better to read the Arabic or the English can I read in a language I know can I just read it in', 'source_text' => 'membaca bahasa Arab, adakah lebih baik membaca bahasa Arab atau bahasa Inggeris? Bolehkah saya membaca dalam bahasa yang saya tahu? Bolehkah saya membacanya dalam', 'order' => 14],
            ['start_time' => 117.0, 'end_time' => 124.999, 'target_text' => 'English let me explain even if you don\'t know how to read Arabic the power of reciting those words', 'source_text' => 'bahasa Inggeris? Biar saya jelaskan. Walaupun kamu tidak tahu membaca bahasa Arab, kekuatan membaca kalimah-kalimah itu,', 'order' => 15],
            ['start_time' => 125.0, 'end_time' => 132.999, 'target_text' => 'without knowing how to read Arabic it could have been transliterated or it can be just because you heard something and', 'source_text' => 'tanpa mengetahui cara membaca bahasa Arab, sama ada ia ditransliterasi atau hanya kerana kamu mendengar sesuatu dan', 'order' => 16],
            ['start_time' => 133.0, 'end_time' => 141.999, 'target_text' => 'repeated it without knowing how to read it all of that is still extremely powerful it has 10 rewards for every', 'source_text' => 'mengulanginya tanpa tahu membacanya, semua itu masih sangat berkuasa. Ia mempunyai 10 pahala bagi setiap', 'order' => 17],
            ['start_time' => 142.0, 'end_time' => 150.999, 'target_text' => 'letter that you\'re going to read and on top of that it has a powerful impact on the entire environment around you and', 'source_text' => 'huruf yang kamu baca, dan di atas itu ia mempunyai kesan yang kuat terhadap keseluruhan persekitaran di sekeliling kamu dan', 'order' => 18],
            ['start_time' => 151.0, 'end_time' => 158.999, 'target_text' => 'your home and your entire surroundings impacted by that so do not replace it', 'source_text' => 'rumah kamu dan seluruh persekitaran kamu terkesan olehnya. Jadi jangan menggantikannya', 'order' => 19],
            ['start_time' => 159.0, 'end_time' => 165.999, 'target_text' => 'with the English translation alone or something of that that does not mean it\'s not important to go through the', 'source_text' => 'dengan terjemahan bahasa Inggeris semata-mata atau sesuatu yang seumpamanya. Itu tidak bermakna tidak penting untuk meneliti', 'order' => 20],
            ['start_time' => 166.0, 'end_time' => 173.999, 'target_text' => 'translation nor does it mean you should not do the translation and only do the Arabic because that\'s another problem', 'source_text' => 'terjemahan, dan juga tidak bermakna kamu tidak perlu membaca terjemahan dan hanya membaca bahasa Arab, kerana itu adalah masalah yang lain.', 'order' => 21],
            ['start_time' => 174.0, 'end_time' => 180.999, 'target_text' => 'here we\'re talking about the importance of that power that lies within the word', 'source_text' => 'Di sini kita berbicara tentang kepentingan kekuatan yang terkandung dalam kalimah', 'order' => 22],
            ['start_time' => 181.0, 'end_time' => 187.999, 'target_text' => 'of Allah in terms of protection it\'s something amazing so even if you', 'source_text' => 'Allah dari segi perlindungan, ia adalah sesuatu yang menakjubkan. Jadi walaupun kamu', 'order' => 23],
            ['start_time' => 188.0, 'end_time' => 197.999, 'target_text' => 'can\'t read Arabic please make an effort to learn to learn some of what you need to know you have to make an effort read', 'source_text' => 'tidak boleh membaca bahasa Arab, sila berusaha untuk belajar, belajar sebahagian daripada apa yang perlu kamu ketahui. Kamu perlu berusaha, bacalah', 'order' => 24],
            ['start_time' => 198.0, 'end_time' => 205.999, 'target_text' => 'it recite it in Arabic without knowing how to read the Arabic language maybe or without understanding the Arabic language all of that is', 'source_text' => 'dan bacalah ia dalam bahasa Arab walaupun mungkin tidak tahu membaca bahasa Arab atau tidak memahami bahasa Arab, semua itu', 'order' => 25],
            ['start_time' => 206.0, 'end_time' => 214.999, 'target_text' => 'it\'s a point we\'re going to get to that just now but to get that impact you\'re going to need this you\'re going to need it so make an', 'source_text' => 'adalah perkara yang akan kita bincangkan sebentar lagi, tetapi untuk mendapatkan kesan itu kamu memerlukan ini, kamu memerlukannya, jadi buatlah', 'order' => 26],
            ['start_time' => 215.0, 'end_time' => 222.999, 'target_text' => 'effort don\'t be lazy and don\'t come and say oh it\'s very difficult if I were to tell you that there\'s something important where you\'re going to earn 500 000 dollars by the end of the night', 'source_text' => 'usaha, jangan malas dan jangan berkata, oh ia sangat sukar. Jika saya memberitahu kamu ada sesuatu yang penting di mana kamu akan memperoleh 500,000 dolar pada penghujung malam,', 'order' => 27],
            ['start_time' => 223.0, 'end_time' => 231.999, 'target_text' => 'you\'ll spend all night learning that subhanallah this is far more valuable than that now the importance of reading the English', 'source_text' => 'kamu akan menghabiskan sepanjang malam mempelajarinya, subhanallah, ini jauh lebih berharga daripada itu. Sekarang, kepentingan membaca bahasa Inggeris', 'order' => 28],
            ['start_time' => 232.0, 'end_time' => 241.999, 'target_text' => 'language or a language you know that is equally important in terms of understanding in terms of connection in', 'source_text' => 'atau bahasa yang kamu tahu, itu sama pentingnya dari segi kefahaman, dari segi hubungan, dari', 'order' => 29],
            ['start_time' => 242.0, 'end_time' => 249.999, 'target_text' => 'terms of uh you know the rights of the Quran and so on yes so you would be wrong not to make an effort to', 'source_text' => 'segi, anda tahu, hak-hak Al-Quran dan sebagainya, ya. Jadi kamu akan bersalah jika tidak berusaha untuk', 'order' => 30],
            ['start_time' => 250.0, 'end_time' => 257.999, 'target_text' => 'understand the Quran just like you would be wrong not to make an effort to recite the Quran you would be wrong to to read', 'source_text' => 'memahami Al-Quran, sama seperti kamu akan bersalah jika tidak berusaha untuk membaca Al-Quran, kamu akan bersalah jika membaca', 'order' => 31],
            ['start_time' => 258.0, 'end_time' => 264.999, 'target_text' => 'the Arabic without attempting to read or the meanings of what you\'re you\'ve', 'source_text' => 'bahasa Arab tanpa cuba memahami atau mengetahui maksud apa yang telah kamu', 'order' => 32],
            ['start_time' => 265.0, 'end_time' => 270.999, 'target_text' => 'recited if you know what I mean so both of these things are very very very important I wouldn\'t put one above the', 'source_text' => 'baca, jika kamu faham maksud saya. Jadi kedua-dua perkara ini sangat-sangat penting. Saya tidak akan meletakkan satu melebihi', 'order' => 33],
            ['start_time' => 271.0, 'end_time' => 279.999, 'target_text' => 'other but what I would say is the reward the the the the impact upon your entire surroundings', 'source_text' => 'yang lain, tetapi apa yang saya katakan ialah ganjaran, kesan terhadap keseluruhan persekitaran kamu,', 'order' => 34],
            ['start_time' => 280.0, 'end_time' => 286.999, 'target_text' => 'happens with one more than the other and then the impact upon your entire life', 'source_text' => 'berlaku lebih besar dengan salah satunya berbanding yang lain, dan kemudian kesan terhadap keseluruhan hidup kamu', 'order' => 35],
            ['start_time' => 287.0, 'end_time' => 294.999, 'target_text' => 'would happen with both together because you\'re going to need this and that and in fact to understand it', 'source_text' => 'akan berlaku apabila kedua-duanya digabungkan, kerana kamu memerlukan ini dan itu. Malah, untuk memahaminya', 'order' => 36],
            ['start_time' => 295.0, 'end_time' => 300.999, 'target_text' => 'According to some Scholars is more important because the entire reason why', 'source_text' => 'menurut sesetengah ulama adalah lebih penting, kerana seluruh sebab mengapa', 'order' => 37],
            ['start_time' => 301.0, 'end_time' => 307.999, 'target_text' => 'this Quran was revealed was because of Allah wanting you to', 'source_text' => 'Al-Quran ini diturunkan adalah kerana Allah mahu kamu', 'order' => 38],
            ['start_time' => 308.0, 'end_time' => 315.999, 'target_text' => 'was because of Allah wanting you to ponder over its verses may Allah Almighty forgive us all may', 'source_text' => 'adalah kerana Allah mahu kamu merenung ayat-ayatnya. Semoga Allah Yang Maha Tinggi mengampuni kita semua, semoga', 'order' => 39],
            ['start_time' => 316.0, 'end_time' => 324.999, 'target_text' => 'Allah grant us strength may we be from among those who ponder over the verses leave you with a verse Allah Almighty', 'source_text' => 'Allah mengurniakan kita kekuatan, semoga kita termasuk dalam kalangan mereka yang merenung ayat-ayat-Nya. Saya tinggalkan kamu dengan satu ayat. Allah Yang Maha Tinggi', 'order' => 40],
            ['start_time' => 325.0, 'end_time' => 333.999, 'target_text' => 'says a book that we have sent to you it\'s a', 'source_text' => 'berfirman, sebuah kitab yang Kami turunkan kepadamu, ia adalah', 'order' => 41],
            ['start_time' => 334.0, 'end_time' => 343.999, 'target_text' => 'book of Allah the Quran in this book that Allah has sent to us is blessed and Allah says', 'source_text' => 'kitab Allah, Al-Quran, dalam kitab yang Allah turunkan kepada kita ini terdapat keberkatan, dan Allah berfirman,', 'order' => 42],
            ['start_time' => 344.0, 'end_time' => 352.999, 'target_text' => 'we have sent it to you mubarakun at the Blessed book in order that they may Ponder deeply', 'source_text' => 'Kami telah menurunkannya kepadamu, kitab yang diberkati, supaya mereka merenung dengan mendalam', 'order' => 43],
            ['start_time' => 353.0, 'end_time' => 358.999, 'target_text' => 'over its verses and for those who have sound intellect', 'source_text' => 'akan ayat-ayatnya, dan bagi mereka yang mempunyai akal yang sempurna', 'order' => 44],
            ['start_time' => 359.0, 'end_time' => 366.999, 'target_text' => 'to take heed they ponder over them that\'s the purpose of Revelation so that you may Ponder deeply over the verses of', 'source_text' => 'untuk mengambil iktibar, mereka merenungnya. Itulah tujuan wahyu, supaya kamu merenung dengan mendalam akan ayat-ayat', 'order' => 45],
            ['start_time' => 367.0, 'end_time' => 374.999, 'target_text' => 'the Quran and another quick Point there\'s no contradiction in the Quran I\'ve seen a few video clips of some people who don\'t even know Arabic some', 'source_text' => 'Al-Quran. Dan satu lagi perkara ringkas, tiada percanggahan dalam Al-Quran. Saya melihat beberapa klip video beberapa orang yang tidak tahu bahasa Arab,', 'order' => 46],
            ['start_time' => 375.0, 'end_time' => 382.999, 'target_text' => 'people who haven\'t even read the Quran who are trying to try to prove oh there\'s a contradiction here oh this means this this means that trust me it\'s', 'source_text' => 'orang yang belum pernah membaca Al-Quran, yang cuba membuktikan, oh ada percanggahan di sini, oh ini bermaksud ini, itu bermaksud itu. Percayalah, ia', 'order' => 47],
            ['start_time' => 383.0, 'end_time' => 390.999, 'target_text' => 'laughable it really is laughable you just have to know Arabic language thoroughly and you have to have studied', 'source_text' => 'menggelikan, ia benar-benar menggelikan. Kamu hanya perlu menguasai bahasa Arab dengan mendalam dan kamu perlu mempelajari', 'order' => 48],
            ['start_time' => 391.0, 'end_time' => 397.999, 'target_text' => 'the disciplines of the Quran and you will immediately know what they are saying is just their whims and fancies they\'re making', 'source_text' => 'disiplin-disiplin ilmu Al-Quran, dan kamu akan segera tahu apa yang mereka katakan hanyalah kehendak hati dan khayalan mereka, mereka membuat', 'order' => 49],
            ['start_time' => 398.0, 'end_time' => 406.999, 'target_text' => 'themselves feel good by saying that there\'s a contradiction there no contradictions trust me one of the brothers said something uh', 'source_text' => 'diri mereka berasa puas dengan berkata ada percanggahan di situ. Tidak, tiada percanggahan, percayalah. Salah seorang saudara berkata sesuatu,', 'order' => 50],
            ['start_time' => 407.0, 'end_time' => 413.999, 'target_text' => 'and I was just thinking to myself meaning he was not a Muslim I\'m calling him a brother in terms of humanity and I was thinking to myself oh brother', 'source_text' => 'dan saya berfikir sendiri, maksudnya dia bukan seorang Muslim, saya memanggilnya saudara dari segi kemanusiaan, dan saya berfikir sendiri, oh saudara,', 'order' => 51],
            ['start_time' => 414.0, 'end_time' => 421.999, 'target_text' => 'you discovered this after uh 1400 years right and for 1400 years people didn\'t think of this thing right doesn\'t it', 'source_text' => 'kamu menemui perkara ini selepas 1400 tahun, kan? Dan selama 1400 tahun orang tidak pernah memikirkan perkara ini, kan? Tidakkah itu', 'order' => 52],
            ['start_time' => 422.0, 'end_time' => 428.999, 'target_text' => 'show you that you\'re totally wrong man may Allah protect us and that\'s the value of this beautiful powerful book', 'source_text' => 'menunjukkan bahawa kamu benar-benar salah? Semoga Allah melindungi kita. Dan itulah nilai kitab yang indah dan berkuasa ini,', 'order' => 53],
            ['start_time' => 429.0, 'end_time' => 433.0, 'target_text' => 'when you read it you are protected', 'source_text' => 'apabila kamu membacanya, kamu dilindungi.', 'order' => 54],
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
