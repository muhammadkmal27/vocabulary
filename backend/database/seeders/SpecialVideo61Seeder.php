<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo61Seeder extends Seeder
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

        // Special Bilingual Religious Video #61: Watch Your Temper in Ramadan | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => '5r44MKbHyAU'],
            [
                'language_id'   => $english->id,
                'title'         => 'Watch Your Temper in Ramadan | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/5r44MKbHyAU/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 61,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 8.999, 'target_text' => 'assalamu alaykum the anger the road rage tempers the abusive language the yelling', 'source_text' => 'Assalamu\'alaikum. Kemarahan, sakit hati di jalan raya, cepat marah, bahasa kesat, jeritan,', 'order' => 1],
            ['start_time' => 9.0, 'end_time' => 15.999, 'target_text' => 'the screaming during Ramadan is also true and real many people lose their cool in the month of Ramadan the', 'source_text' => 'pekikan ketika Ramadan juga nyata dan benar. Ramai orang hilang sabar dalam bulan Ramadan.', 'order' => 2],
            ['start_time' => 16.0, 'end_time' => 24.999, 'target_text' => 'argument is well the shtin are supposed to be tied up well there is a lot of sin that happens in Ramadan people do wrong', 'source_text' => 'Perdebatannya ialah, kononnya syaitan-syaitan dirantai, tetapi masih banyak dosa berlaku dalam Ramadan, orang melakukan perkara', 'order' => 3],
            ['start_time' => 25.0, 'end_time' => 32.999, 'target_text' => 'things many people forget their Duty unto Allah that while they are fasting they\'re not supposed to be getting so', 'source_text' => 'yang salah. Ramai orang lupa tanggungjawab mereka kepada Allah bahawa ketika berpuasa mereka tidak sepatutnya menjadi begitu', 'order' => 4],
            ['start_time' => 33.0, 'end_time' => 39.999, 'target_text' => 'angry and upset and so on so how is that happening when the shtin are all tied up', 'source_text' => 'marah dan tidak puas hati dan sebagainya. Jadi bagaimana itu berlaku sedangkan syaitan-syaitan semuanya dirantai?', 'order' => 5],
            ['start_time' => 40.0, 'end_time' => 46.999, 'target_text' => 'well not all the shtin are tied up that\'s one thing another thing is sometimes within us we have such bad', 'source_text' => 'Baik, bukan semua syaitan dirantai, itu satu perkara. Perkara lain ialah kadangkala dalam diri kita ada sifat-sifat', 'order' => 6],
            ['start_time' => 47.0, 'end_time' => 54.999, 'target_text' => 'characteristics that even if there are no shtin around we would be within ourselves evil or bad that we have to', 'source_text' => 'buruk sedemikian sehingga walaupun tiada syaitan di sekeliling, kita sendiri akan melakukan kejahatan atau keburukan yang perlu', 'order' => 7],
            ['start_time' => 55.0, 'end_time' => 62.999, 'target_text' => 'work on ourselves so therefore be conscious of your character in this month of Ramadan when you want to get', 'source_text' => 'kita perbaiki dalam diri kita. Maka sebab itu berhati-hatilah dengan akhlak kamu dalam bulan Ramadan ini. Apabila kamu hendak', 'order' => 8],
            ['start_time' => 63.0, 'end_time' => 70.999, 'target_text' => 'angry just calm down relax say a good thing break into laughter or a smile it\'s fine but don\'t allow yourself to', 'source_text' => 'marah, tenangkan diri, bersantai, ucapkan sesuatu yang baik, tersenyum atau ketawa, tidak mengapa, tetapi jangan biarkan diri kamu', 'order' => 9],
            ['start_time' => 71.0, 'end_time' => 78.999, 'target_text' => 'vent that frustration don\'t get angry and you know people on the roads become so angry and upset they want to cut', 'source_text' => 'meluahkan kekecewaan itu. Jangan marah. Dan kamu tahu, orang di jalan raya menjadi begitu marah dan tidak puas hati, mereka mahu memotong', 'order' => 10],
            ['start_time' => 79.0, 'end_time' => 87.999, 'target_text' => 'others up they want to you know swear at them they want to misbehave on the roads it\'s dangerous it\'s not safe number two', 'source_text' => 'jalan orang lain, mereka mahu memaki mereka, mereka mahu berkelakuan buruk di jalan raya. Itu berbahaya, tidak selamat. Kedua,', 'order' => 11],
            ['start_time' => 88.0, 'end_time' => 95.999, 'target_text' => 'is it\'s not the quality of a believer believer calm down take things easy it\'s okay people do make mistakes not everyone who\'s done something has done', 'source_text' => 'ia bukan sifat seorang mukmin. Seorang mukmin bertenang, ambil mudah, tidak mengapa. Orang memang melakukan kesilapan, bukan semua yang melakukan sesuatu melakukannya', 'order' => 12],
            ['start_time' => 96.0, 'end_time' => 104.999, 'target_text' => 'it purposely or intentionally if they did it purposely which is very rare it would be in order to see you react the', 'source_text' => 'secara sengaja atau dengan niat. Jika mereka melakukannya dengan sengaja, yang sangat jarang berlaku, ia adalah untuk melihat kamu bertindak balas dengan', 'order' => 13],
            ['start_time' => 105.0, 'end_time' => 113.999, 'target_text' => 'typical way so don\'t react typically and if it was not intentional then it\'s a mistake you\'re not supposed to react in any negative way anyway because it was a', 'source_text' => 'cara yang biasa. Jadi jangan bertindak balas secara biasa. Dan jika ia bukan disengajakan, maka ia satu kesilapan yang kamu tidak sepatutnya bertindak balas secara negatif juga kerana ia adalah', 'order' => 14],
            ['start_time' => 114.0, 'end_time' => 122.999, 'target_text' => 'blunder so either way calm down don\'t fall into the Trap of people similarly at home many people become very angry in Ramadan', 'source_text' => 'kealpaan. Jadi sama ada begitu atau tidak, bertenang, jangan terjebak dalam perangkap orang lain. Begitu juga di rumah, ramai orang menjadi sangat marah dalam Ramadan,', 'order' => 15],
            ['start_time' => 123.0, 'end_time' => 130.999, 'target_text' => 'and especially in the afternoons you\'re hungry slightly the food is delayed a little bit more maybe something might not taste the way it you supposed to for', 'source_text' => 'terutamanya pada waktu petang. Kamu lapar, makanan sedikit tergendala, mungkin ada sesuatu yang tidak seperti sepatutnya,', 'order' => 16],
            ['start_time' => 131.0, 'end_time' => 138.999, 'target_text' => 'example and we get angry you\'re defeating the purpose of Ramadan Ramadan is a month of discipline', 'source_text' => 'contohnya, dan kita menjadi marah. Kamu merosakkan tujuan Ramadan. Ramadan adalah bulan disiplin.', 'order' => 17],
            ['start_time' => 139.0, 'end_time' => 145.999, 'target_text' => 'uh calm down cool off work on your characteristics on your bad habits and inshallah you will be you will be', 'source_text' => 'Tenangkan diri, sejukkan hati, perbaiki akhlak dan tabiat burukmu, dan insya-Allah kamu akan berjaya', 'order' => 18],
            ['start_time' => 146.0, 'end_time' => 154.999, 'target_text' => 'successful in this world and the next because you will earn the benefit of the month of Ramadan you\'re supposed to calm down listen outside the month of Ramadan', 'source_text' => 'di dunia dan akhirat kerana kamu akan memperoleh manfaat bulan Ramadan. Kamu sepatutnya bertenang. Dengar, di luar bulan Ramadan,', 'order' => 19],
            ['start_time' => 155.0, 'end_time' => 163.999, 'target_text' => 'throughout the year the prophet peace be upon Him expects us and told us that Allah expects us to calm down to control', 'source_text' => 'sepanjang tahun, Nabi SAW mengharapkan kita dan memberitahu kita bahawa Allah mengharapkan kita bertenang, mengawal', 'order' => 20],
            ['start_time' => 164.0, 'end_time' => 172.999, 'target_text' => 'our anger to control the tempers he says don\'t get angry don\'t get angry don\'t get angry he repeated it', 'source_text' => 'kemarahan kita, mengawal emosi kita. Baginda bersabda, jangan marah, jangan marah, jangan marah. Baginda mengulanginya', 'order' => 21],
            ['start_time' => 173.0, 'end_time' => 180.999, 'target_text' => 'so many times if that is the case outside of Ramadan surely you need to work even harder during the month of Ramadan and make sure that when you exit', 'source_text' => 'begitu banyak kali. Jika begitu keadaannya di luar Ramadan, sudah tentu kamu perlu berusaha lebih keras lagi dalam bulan Ramadan dan memastikan apabila kamu keluar', 'order' => 22],
            ['start_time' => 181.0, 'end_time' => 188.999, 'target_text' => 'Ramadan you\'re a calm person that\'s what the month is all about so for those of you who get angry', 'source_text' => 'daripada Ramadan kamu adalah seorang yang tenang. Itulah tujuan bulan ini. Jadi bagi kamu yang cepat marah,', 'order' => 23],
            ['start_time' => 189.0, 'end_time' => 196.999, 'target_text' => 'this is the time that you\'ve been called out and inshallah you calm down take things easy and inshallah we hope that', 'source_text' => 'inilah masanya kamu diseru, dan insya-Allah kamu bertenang, ambil mudah, dan insya-Allah kita harap', 'order' => 24],
            ['start_time' => 197.0, 'end_time' => 205.999, 'target_text' => 'you can control The Temper of yours secondly for those of you who are abusive and begin to Hur hurtful words', 'source_text' => 'kamu dapat mengawal emosi kamu. Kedua, bagi kamu yang suka mencaci dan mengeluarkan kata-kata menyakitkan,', 'order' => 25],
            ['start_time' => 206.0, 'end_time' => 215.999, 'target_text' => 'this is the time to become conscious of it don\'t say those words replace them with something good say a nice thing or keep', 'source_text' => 'inilah masanya untuk menjadi peka terhadapnya. Jangan ucapkan kata-kata itu, gantikannya dengan sesuatu yang baik, ucapkan perkara yang baik atau diam.', 'order' => 26],
            ['start_time' => 216.0, 'end_time' => 224.999, 'target_text' => 'quiet whoever believes in Allah in the last day should say that which is beneficial or remain silent which one would you like to do remain silent or', 'source_text' => '"Sesiapa yang beriman kepada Allah dan Hari Akhirat hendaklah berkata sesuatu yang bermanfaat atau hendaklah diam." Yang mana satu kamu mahu lakukan — diam atau', 'order' => 27],
            ['start_time' => 225.0, 'end_time' => 231.999, 'target_text' => 'say something beneficial you don\'t have a third option my brothers and sisters this is the month of discipline', 'source_text' => 'berkata sesuatu yang bermanfaat? Kamu tiada pilihan ketiga. Saudara-saudaraku sekalian, inilah bulan disiplin.', 'order' => 28],
            ['start_time' => 232.0, 'end_time' => 239.999, 'target_text' => 'discipline yourselves this afternoon I witnessed someone get really enraged and this is why I decided you', 'source_text' => 'Disiplinkan diri kamu. Petang ini saya menyaksikan seseorang menjadi sangat marah, dan sebab itulah saya memutuskan,', 'order' => 29],
            ['start_time' => 240.0, 'end_time' => 247.999, 'target_text' => 'know what let\'s remind people to calm down and the argument like I said people say well there\'s supposed to be no Shan', 'source_text' => 'tahukah kamu, mari kita ingatkan orang ramai supaya bertenang. Dan perdebatan tadi, seperti yang saya katakan, orang berkata kononnya tiada syaitan...', 'order' => 30],
            ['start_time' => 248.0, 'end_time' => 257.999, 'target_text' => 'you know that sin is happening in Ramadan and the narration of no Shan or shantin being tied up speaking', 'source_text' => 'Kamu tahu bahawa dosa masih berlaku dalam Ramadan dan riwayat tentang tiada syaitan atau syaitan-syaitan dirantai merujuk', 'order' => 31],
            ['start_time' => 258.0, 'end_time' => 264.999, 'target_text' => 'of the heads of shtin as for the little ones they roaming around everywhere According to some of the narrations you', 'source_text' => 'kepada ketua-ketua syaitan. Adapun yang kecil-kecil, mereka berkeliaran di merata-rata. Menurut sebahagian riwayat, kamu', 'order' => 32],
            ['start_time' => 265.0, 'end_time' => 273.999, 'target_text' => 'know so may Allah subhanahu wa ta\'ala protect us it\'s a month filled with joy Mercy goodness and discipline above all', 'source_text' => 'tahu. Maka semoga Allah Subhanahu wa Ta\'ala melindungi kita. Ia adalah bulan yang penuh kegembiraan, rahmat, kebaikan dan disiplin, dan di atas segalanya', 'order' => 33],
            ['start_time' => 274.0, 'end_time' => 278.0, 'target_text' => 'consciousness of Allah Allah bless you allam alaykum', 'source_text' => 'kesedaran terhadap Allah. Semoga Allah memberkati kamu semua. Assalamu\'alaikum.', 'order' => 34],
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
